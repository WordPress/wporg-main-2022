<?php
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped

namespace WordPress_org\Main_2022\ExportToPatterns;

use Exception;
use function WordPressdotorg\Theme\Main_2022\add_page_title;
use function WordPressdotorg\Theme\Main_2022\has_h1;

require_once __DIR__ . '/parser.php';

// The theme adds the title to unsynced pages by the same rule, so both must share it.
require_once get_theme_root() . '/wporg-main-2022/inc/page-title.php';

/**
 * Filter CURL requests to bypass sandboxes and always hit a production server.
 * Docker doesn't use the proxy, so those requests will fail when wordpress.org is sandboxed.
 */
function filter_curl_options( $ch ) {
	curl_setopt( $ch, CURLOPT_CONNECT_TO, array( 'wordpress.org::w.org:' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.curl_curl_setopt -- Runs inside the http_api_curl hook.
}
add_action( 'http_api_curl', __NAMESPACE__ . '\filter_curl_options' );

/**
 * Generate the pattern content from a URL.
 *
 * @throws Exception If the request fails, the generated code is unexpected, or writing the file fails.
 *
 * @param string    $url The REST API endpoint URL for the post.
 * @param string    $output_path The local file path to write the pattern to.
 * @param bool|null $add_title Whether to add the page title above the content, as page.html does. Null adds it when the content has no H1.
 * @param string    $slug The slug the page's template includes the pattern by.
 * @return object The page, as the REST API returned it.
 */
function generate_pattern( $url, $output_path, $add_title = null, $slug = '' ) {
	$response = wp_remote_get( $url );

	$status_code = wp_remote_retrieve_response_code( $response );

	if ( is_wp_error( $response ) ) {
		throw new Exception( esc_html( $response->get_error_message() ) );
	} elseif ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		throw new Exception( esc_html( "HTTP Error $status_code \n" ) );
	}

	$data = wp_remote_retrieve_body( $response );

	if ( ! $data ) {
		throw new Exception( esc_html( "Unable to fetch {$url}\n" ) );
	}

	$posts = json_decode( $data );
	$post  = $posts[0] ?? null;
	if ( ! isset( $post->content_raw ) ) {
		throw new Exception( esc_html( "No content_raw available at {$url}\n" ) );
	}

	// Patterns are public and render without the password prompt. Refuses the page if the response doesn't say.
	if ( ! isset( $post->content->protected ) || $post->content->protected ) {
		throw new Exception( esc_html( "The page at {$url} is password-protected, or the response doesn't say.\n" ) );
	}

	// The pattern's Slug header comes from the page; a renamed page would no longer match its template.
	if ( $slug && $slug !== $post->slug ) {
		throw new Exception( esc_html( "The page's slug changed from {$slug} to {$post->slug}. Update its manifest entry and template.\n" ) );
	}

	// WordPress won't register a pattern with an empty Title header, which leaves the page blank.
	if ( '' === trim( $post->title->rendered ) ) {
		throw new Exception( esc_html( "The page at {$url} has no title. Set one in the editor.\n" ) );
	}

	validate_page_content( $post->content_raw );

	// Pattern files are PHP, so `<?` in content becomes the comment browsers parse it as (e.g. XML prologs).
	$content = str_replace( '<?', '&lt;?', preg_replace( '/<\?([^<>]*)>/', '<!--?$1-->', $post->content_raw ) );
	if ( $add_title ?? ! has_h1( $content ) ) {
		$content = add_page_title( $content, $post->title->rendered );
	}

	$code = get_pattern_header( $post->title->rendered, $post->slug, (int) $post->id, $post->meta->advanced_seo_description ?? '' ) . replace_with_i18n( $content ) . "\n";
	validate_pattern_code( $code );

	$bytes = file_put_contents( $output_path, $code );

	if ( false === $bytes ) {
		throw new Exception( esc_html( 'Unable to write to ' . $output_path ) );
	} else {
		echo 'Wrote ' . size_format( $bytes ) . ' to ' . $output_path . "\n";
	}

	return $post;
}

/**
 * Make sure page content can be published in a pattern.
 *
 * @throws Exception If wordpress.org withheld the content, or a contact form sets where its responses go.
 *
 * @param string $content Raw block content of the page.
 */
function validate_page_content( string $content ): void {
	// wordpress.org sends this notice instead of the content when the page uses a block its export doesn't allow.
	if ( preg_match( '#^<p>Post contains a disallowed block ([^<]+)</p>$#', trim( $content ), $matches ) ) {
		throw new Exception( esc_html( "The page uses the {$matches[1]} block, which wordpress.org doesn’t export.\n" ) );
	}

	$setting = find_form_destination( parse_blocks( $content ) );
	if ( $setting ) {
		throw new Exception( esc_html( "The page’s contact form sets {$setting}, which the public pattern would include. Remove it in the form’s settings: responses then go to the page author.\n" ) );
	}
}

/**
 * Find a contact form setting that says where responses go, such as recipient addresses or webhooks.
 *
 * @param array $blocks Parsed blocks.
 * @return string The first such setting, or an empty string.
 */
function find_form_destination( array $blocks ): string {
	foreach ( $blocks as $block ) {
		if ( 'jetpack/contact-form' === $block['blockName'] ) {
			foreach ( array( 'to', 'notificationRecipients', 'webhooks', 'salesforceData', 'mailpoet', 'hostingerReach' ) as $name ) {
				// Unset values are stored as empty strings, nulls, or objects of them.
				$values = (array) ( $block['attrs'][ $name ] ?? array() );
				$is_set = false;
				array_walk_recursive(
					$values,
					static function ( $value ) use ( &$is_set ): void {
						$is_set = $is_set || ( null !== $value && '' !== $value );
					}
				);
				if ( $is_set ) {
					return $name;
				}
			}
		}

		$setting = find_form_destination( $block['innerBlocks'] );
		if ( $setting ) {
			return $setting;
		}
	}

	return '';
}

/**
 * Build the docblock header of a pattern file.
 *
 * @param string $title       Pattern title.
 * @param string $slug        Page slug.
 * @param int    $page_id     ID of the page on wordpress.org, which the notice links to.
 * @param string $description Optional. The page's meta description, which the theme uses translated.
 * @return string PHP header.
 */
function get_pattern_header( string $title, string $slug, int $page_id, string $description = '' ): string {
	// One line inside the docblock; unlike removing `*/`, splitting it can't form a new one.
	$title = str_replace( array( '*/', "\r", "\n" ), array( '* /', ' ', ' ' ), $title );

	// Whitespace collapsed as in the translation strings the i18n workflow extracts, so the theme finds the translation.
	$description = str_replace( '*/', '* /', trim( preg_replace( '/\s+/', ' ', $description ) ) );
	$description = '' === $description ? '' : "\n * Description: {$description}";

	return <<<EOF
<?php
/**
 * Title: {$title}
 * Slug: wporg-main-2022/{$slug}{$description}
 * Inserter: no
 *
 * Generated from the page editor on wordpress.org. The content sync overwrites changes made here.
 * Edit the page instead: https://wordpress.org/wp-admin/post.php?post={$page_id}&action=edit
 */

?>

EOF;
}

/**
 * Make sure generated pattern code only contains the PHP the export writes: string literals passed to translation functions, and translator comments.
 *
 * @throws Exception If the code contains any other PHP.
 *
 * @param string $code Pattern file contents.
 */
function validate_pattern_code( string $code ): void {
	$functions = array( '__', '_e', 'esc_attr_e', 'esc_html_e', 'esc_url' );
	$tokens    = array( T_OPEN_TAG, T_CLOSE_TAG, T_INLINE_HTML, T_WHITESPACE, T_COMMENT, T_DOC_COMMENT, T_ECHO, T_CONSTANT_ENCAPSED_STRING );

	$previous = null;
	foreach ( token_get_all( $code ) as $token ) {
		$significant = ! is_array( $token ) || ! in_array( $token[0], array( T_WHITESPACE, T_COMMENT, T_DOC_COMMENT ), true );

		// A function name must be called, or PHP reads it as an undefined constant.
		if ( $significant && is_array( $previous ) && T_STRING === $previous[0] && '(' !== $token ) {
			throw new Exception( esc_html( "Unexpected PHP in the generated pattern: {$previous[1]}\n" ) );
		}

		if ( is_array( $token ) ) {
			$allowed = T_STRING === $token[0] ? in_array( $token[1], $functions, true ) : in_array( $token[0], $tokens, true );
			$text    = $token[1];

			// `<?` is HTML to the tokenizer with short_open_tag off, but code on a server with it on.
			if ( ( T_INLINE_HTML === $token[0] && str_contains( $text, '<?' ) ) || ( T_OPEN_TAG === $token[0] && '<?php' !== rtrim( $text ) ) ) {
				$allowed = false;
			}
		} else {
			// Only the allowed functions are called, not strings or return values: `'system'( 'id' )`, `__( 'x' )( 'y' )`.
			$allowed = in_array( $token, array( ')', ',', ';' ), true ) || ( '(' === $token && is_array( $previous ) && T_STRING === $previous[0] );
			$text    = $token;
		}

		if ( ! $allowed ) {
			throw new Exception( esc_html( "Unexpected PHP in the generated pattern: {$text}\n" ) );
		}

		if ( $significant ) {
			$previous = $token;
		}
	}

	if ( is_array( $previous ) && T_STRING === $previous[0] ) {
		throw new Exception( esc_html( "Unexpected PHP in the generated pattern: {$previous[1]}\n" ) );
	}
}

/**
 * Set the global header and footer in template markup to the style picked in the editor.
 *
 * @param string $template Template markup.
 * @param string $style    Picked style. Others leave the markup unchanged.
 * @return string Template markup.
 */
function set_header_footer_style( string $template, string $style ): string {
	if ( ! in_array( $style, array( 'white-on-black', 'black-on-white' ), true ) ) {
		return $template;
	}

	foreach ( array( 'header', 'footer' ) as $part ) {
		$template = preg_replace( "#<!-- wp:wporg/global-{$part}\b.*?/-->#s", "<!-- wp:wporg/global-{$part} {\"style\":\"{$style}\"} /-->", $template, 1 );
	}

	return $template;
}

/**
 * Create a page template to use this pattern, or update its header and footer style.
 *
 * @throws Exception If writing the file fails.
 *
 * @param string $slug The slug of the pattern to include.
 * @param string $output_path The local file path to write the template to.
 * @param string $style Optional. The header and footer style picked for the page in the editor.
 */
function generate_template( $slug, $output_path, $style = '' ) {
	$template = <<<EOF
<!-- wp:wporg/global-header /-->

<!-- wp:group {"tagName":"main","layout":{"inherit":true},"className":"entry-content","style":{"spacing":{"blockGap":"0px"}}} -->
<main class="wp-block-group entry-content">
	<!-- wp:pattern {"slug":"wporg-main-2022/{$slug}"} /-->
</main>
<!-- /wp:group -->

<!-- wp:wporg/global-footer /-->

EOF;

	// Existing templates may be customized by hand, so only the picked style changes them.
	if ( file_exists( $output_path ) ) {
		if ( ! $style ) {
			echo "Skipping $output_path\n";
			return;
		}

		$template = (string) file_get_contents( $output_path );
	}

	if ( $style ) {
		$template = set_header_footer_style( $template, $style );
	}

	$bytes = file_put_contents( $output_path, $template );
	if ( false === $bytes ) {
		throw new Exception( esc_html( 'Unable to write to ' . $output_path ) );
	}

	echo 'Wrote ' . size_format( $bytes ) . ' to ' . $output_path . "\n";
}
