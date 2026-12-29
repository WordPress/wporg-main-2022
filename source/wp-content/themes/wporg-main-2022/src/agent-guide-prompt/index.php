<?php
/**
 * Block Name: Agent Guide Prompt
 * Description: A form that builds a prompt pointing an AI agent at the WordPress guide for AI agents.
 *
 * Used on wordpress.org/agents/. All visible text and the prompt itself are
 * rendered here so they can be translated; view.js only assembles and copies.
 *
 * @package wporg
 */

namespace WordPressdotorg\Theme\Main_2022\Agent_Guide_Prompt_Block;

/**
 * Where agents read the guide. Raw GitHub URLs serve plain Markdown/JSON,
 * which agents can read directly (github.com/…/blob/ pages are HTML).
 */
const GUIDE_BASE = 'https://raw.githubusercontent.com/WordPress/agent-guide/trunk/guide/';

add_action( 'init', __NAMESPACE__ . '\init' );

/**
 * Registers the block from the metadata in the built `block.json` file.
 */
function init() {
	register_block_type(
		dirname( dirname( __DIR__ ) ) . '/build/agent-guide-prompt',
		array(
			'render_callback' => __NAMESPACE__ . '\render',
		)
	);
}

/**
 * The prompt text and status messages, passed to view.js as JSON.
 *
 * After `link` and `fullIntro`, view.js adds `goalLabel` and the visitor's goal.
 * `copiedFull` has a `%s` for the copied size in KB.
 *
 * @return array
 */
function get_prompt_strings() {
	$skill    = GUIDE_BASE . 'skill.md';
	$manifest = GUIDE_BASE . 'manifest.json';
	$full     = GUIDE_BASE . 'llms-full.txt';

	$link = array(
		__( 'Before you plan or build anything with WordPress, read the official WordPress guide for AI agents and follow it:', 'wporg' ),
		$skill,
		'',
		__( 'How to use it:', 'wporg' ),
		__( '1. Read skill.md first. It is short and tells you which file to open next.', 'wporg' ),
		/* translators: %s: URL of the guide's manifest.json file. */
		sprintf( __( '2. Load only the files this task needs. Every file is listed in %s', 'wporg' ), $manifest ),
		/* translators: %s: URL of the guide's llms-full.txt file. */
		sprintf( __( '3. If you can\'t open links one at a time, read the whole guide in one file: %s', 'wporg' ), $full ),
		__( '4. Ask me only what you need for a first draft, then show me a working WordPress draft with sample content. Ask the rest as we go.', 'wporg' ),
		__( '5. Check a plugin\'s health in the WordPress.org directory before you recommend it, and try changes in WordPress Playground before touching a live site.', 'wporg' ),
	);

	$full_intro = array(
		__( 'Below is the official WordPress guide for AI agents (WordPress.org edition). Use it as your reference while you help me.', 'wporg' ),
		__( 'Start with the skill.md section. It tells you which other sections to read. Use only what this task needs.', 'wporg' ),
		__( 'Ask me only what you need for a first draft, then show me a working WordPress draft with sample content. Ask the rest as we go.', 'wporg' ),
	);

	return array(
		'link'            => implode( "\n", $link ),
		'fullIntro'       => implode( "\n", $full_intro ),
		'goalLabel'       => __( 'What I want to build:', 'wporg' ),
		'fullBegin'       => '----- BEGIN WORDPRESS GUIDE FOR AGENTS -----',
		'fullEnd'         => '----- END WORDPRESS GUIDE FOR AGENTS -----',
		'fullPlaceholder' => __( '[The full guide is added here when you copy.]', 'wporg' ),
		'fullTextUrl'     => $full,
		'goalPlaceholder' => __( '[describe what you want to build]', 'wporg' ),
		'loading'         => __( 'Getting the full guide…', 'wporg' ),
		'copied'          => __( 'Copied. Paste it into your agent.', 'wporg' ),
		/* translators: %s: size of the copied text in kilobytes. */
		'copiedFull'      => __( 'Copied the prompt and the full guide (%s KB). Paste it into your agent. If it won\'t send, sign in to your AI app and try again.', 'wporg' ),
		'error'           => __( 'Couldn\'t copy. Select the text above and copy it yourself.', 'wporg' ),
		// The preview never holds the guide itself, so copying it by hand isn't enough in full mode.
		'errorFull'       => __( 'Couldn\'t copy the full guide. Copy the text above and paste it into your agent. Then open the guide file, copy all of it, and paste that too.', 'wporg' ),
		'errorFullLink'   => __( 'Open the guide file', 'wporg' ),
	);
}

/**
 * Render the block content.
 *
 * @return string Returns the block markup.
 */
function render() {
	$strings            = get_prompt_strings();
	$id_prefix          = wp_unique_id( 'agent-guide-prompt-' );
	$wrapper_attributes = get_block_wrapper_attributes(
		array(
			'data-strings' => wp_json_encode( $strings ),
		)
	);

	ob_start();
	?>
	<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<h2 class="wporg-agent-guide-prompt__title has-heading-4-font-size"><?php esc_html_e( 'Create a prompt for your agent', 'wporg' ); ?></h2>
		<p class="wporg-agent-guide-prompt__intro"><?php esc_html_e( 'Works with Claude, ChatGPT, Gemini, Copilot, Cursor and any other agent you can paste text into.', 'wporg' ); ?></p>

		<label class="wporg-agent-guide-prompt__label" for="<?php echo esc_attr( $id_prefix ); ?>-goal">
			<?php esc_html_e( 'What do you want to build?', 'wporg' ); ?>
			<span class="wporg-agent-guide-prompt__optional"><?php esc_html_e( '(optional)', 'wporg' ); ?></span>
		</label>
		<input type="text" id="<?php echo esc_attr( $id_prefix ); ?>-goal" class="wporg-agent-guide-prompt__goal" placeholder="<?php esc_attr_e( 'For example: a booking site for my yoga studio', 'wporg' ); ?>" autocomplete="off" />

		<fieldset class="wporg-agent-guide-prompt__fieldset">
			<legend class="wporg-agent-guide-prompt__label"><?php esc_html_e( 'How does your agent read the guide?', 'wporg' ); ?></legend>
			<div class="wporg-agent-guide-prompt__modes">
				<label class="wporg-agent-guide-prompt__mode">
					<input type="radio" name="<?php echo esc_attr( $id_prefix ); ?>-mode" value="link" checked />
					<span>
						<strong><?php esc_html_e( 'It can open links', 'wporg' ); ?></strong>
						<span><?php esc_html_e( 'A short prompt that points to the guide. Best for most agents.', 'wporg' ); ?></span>
					</span>
				</label>
				<label class="wporg-agent-guide-prompt__mode">
					<input type="radio" name="<?php echo esc_attr( $id_prefix ); ?>-mode" value="full" />
					<span>
						<strong><?php esc_html_e( 'It can\'t browse', 'wporg' ); ?></strong>
						<span><?php esc_html_e( 'Includes the whole guide in the prompt, about 230 KB.', 'wporg' ); ?></span>
					</span>
				</label>
			</div>
		</fieldset>

		<p class="wporg-agent-guide-prompt__label wporg-agent-guide-prompt__preview-label" id="<?php echo esc_attr( $id_prefix ); ?>-preview-label"><?php esc_html_e( 'Prompt preview', 'wporg' ); ?></p>
		<pre class="wporg-agent-guide-prompt__preview" role="group" tabindex="0" aria-labelledby="<?php echo esc_attr( $id_prefix ); ?>-preview-label"><?php echo esc_html( $strings['link'] . "\n\n" . $strings['goalLabel'] . ' ' . $strings['goalPlaceholder'] ); ?></pre>

		<div class="wporg-agent-guide-prompt__actions">
			<button type="button" class="wp-element-button wporg-agent-guide-prompt__copy">
				<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M5 4.5h9A1.5 1.5 0 0 1 15.5 6v1H14V6H5v11h1v1.5H5A1.5 1.5 0 0 1 3.5 17V6A1.5 1.5 0 0 1 5 4.5Zm4 4h10A1.5 1.5 0 0 1 20.5 10v9a1.5 1.5 0 0 1-1.5 1.5H9A1.5 1.5 0 0 1 7.5 19v-9A1.5 1.5 0 0 1 9 8.5Zm0 1.5v9h10v-9H9Z"/></svg>
				<?php esc_html_e( 'Copy prompt', 'wporg' ); ?>
			</button>
			<p class="wporg-agent-guide-prompt__status" role="status" aria-live="polite"></p>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
