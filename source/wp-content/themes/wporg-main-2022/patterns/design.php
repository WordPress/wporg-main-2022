<?php
/**
 * Title: Design
 * Slug: wporg-main-2022/design
 * Description: The tokens, components, and patterns behind the WordPress admin. Build interfaces that match WordPress, adapt to any theme, and stay accessible by default.
 * Inserter: no
 *
 * Generated from the page editor on wordpress.org. The content sync overwrites changes made here.
 * Edit the page instead: https://wordpress.org/wp-admin/post.php?post=54045&action=edit
 */

?>
<!-- wp:group {"metadata":{"name":"Page"},"align":"full","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:group {"metadata":{"name":"Hero"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|edge-space","bottom":"var:preset|spacing|60","left":"var:preset|spacing|edge-space"}},"border":{"bottom":{"color":"#ffffff1a","style":"solid","width":"1px"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"charcoal-1","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="border-bottom-color:#ffffff1a;border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"680px","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:680px"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'WordPress Design System', 'wporg' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The tokens, components, and patterns behind the WordPress admin. Build interfaces that match WordPress, adapt to any theme, and stay accessible by default.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-on-dark"} -->
<div class="wp-block-button is-style-outline-on-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://wordpress.github.io/gutenberg/?path=/docs/design-system-introduction--docs', 'wporg' ) ); ?>"><?php esc_html_e( 'Open the Storybook', 'wporg' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-on-dark"} -->
<div class="wp-block-button is-style-outline-on-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://developer.wordpress.org/block-editor/', 'wporg' ) ); ?>"><?php esc_html_e( 'Read the documentation', 'wporg' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Foundations"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|edge-space","bottom":"var:preset|spacing|60","left":"var:preset|spacing|edge-space"}},"border":{"bottom":{"color":"#ffffff1a","style":"solid","width":"1px"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"charcoal-1","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="border-bottom-color:#ffffff1a;border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'Foundations', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"metadata":{"name":"Color"},"style":{"spacing":{"blockGap":{"top":"20px","left":"40px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"120px"} -->
<div class="wp-block-column" style="flex-basis:120px"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:700"><?php esc_html_e( 'Color', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"notranslate","style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-column notranslate"><!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80"><code>--wpds-color-</code></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":{"top":"20px","left":"2px"}}},"layout":{"type":"grid","columnCount":6,"minimumColumnWidth":"8rem"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#f4f4f4"},"border":{"radius":"2px","width":"1px","color":"#ffffff1a"}}} -->
<div class="wp-block-group has-border-color has-background" style="border-color:#ffffff1a;border-width:1px;border-radius:2px;background-color:#f4f4f4;min-height:60px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80">background/<br>surface/<br>neutral-weak</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#dbdbdb"},"border":{"radius":"2px","width":"1px","color":"#ffffff1a"}}} -->
<div class="wp-block-group has-border-color has-background" style="border-color:#ffffff1a;border-width:1px;border-radius:2px;background-color:#dbdbdb;min-height:60px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80">stroke/<br>surface/<br>neutral</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#8d8d8d"},"border":{"radius":"2px","width":"1px","color":"#ffffff1a"}}} -->
<div class="wp-block-group has-border-color has-background" style="border-color:#ffffff1a;border-width:1px;border-radius:2px;background-color:#8d8d8d;min-height:60px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80">stroke/<br>surface/<br>neutral-strong</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px","width":"1px","color":"#ffffff1a"}}} -->
<div class="wp-block-group has-border-color has-background" style="border-color:#ffffff1a;border-width:1px;border-radius:2px;background-color:#707070;min-height:60px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80">foreground/<br>content/<br>neutral-weak</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#1e1e1e"},"border":{"radius":"2px","width":"1px","color":"#ffffff1a"}}} -->
<div class="wp-block-group has-border-color has-background" style="border-color:#ffffff1a;border-width:1px;border-radius:2px;background-color:#1e1e1e;min-height:60px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80">foreground/<br>content/<br>neutral</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#2d59f2"},"border":{"radius":"2px","width":"1px","color":"#ffffff1a"}}} -->
<div class="wp-block-group has-border-color has-background" style="border-color:#ffffff1a;border-width:1px;border-radius:2px;background-color:#2d59f2;min-height:60px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80">background/<br>interactive/<br>brand-strong</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"metadata":{"name":"Typography"},"style":{"spacing":{"blockGap":{"top":"20px","left":"40px"},"padding":{"top":"40px"}},"border":{"top":{"color":"#ffffff1a","style":"solid","width":"1px"}}}} -->
<div class="wp-block-columns" style="border-top-color:#ffffff1a;border-top-style:solid;border-top-width:1px;padding-top:40px"><!-- wp:column {"width":"120px"} -->
<div class="wp-block-column" style="flex-basis:120px"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:700"><?php esc_html_e( 'Typography', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"notranslate","style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-column notranslate"><!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80"><code>--wpds-typography-font-size-</code></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":{"top":"20px","left":"60px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"32px","lineHeight":"1"}}} -->
<p style="font-size:32px;line-height:1">Aa</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700","lineHeight":"1"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700;line-height:1">2xl</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","lineHeight":"1"}}} -->
<p style="font-size:20px;line-height:1">Aa</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700","lineHeight":"1"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700;line-height:1">xl</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"15px","lineHeight":"1"}}} -->
<p style="font-size:15px;line-height:1">Aa</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700","lineHeight":"1"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700;line-height:1">lg</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","lineHeight":"1"}}} -->
<p style="font-size:13px;line-height:1">Aa</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700","lineHeight":"1"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700;line-height:1">md</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","lineHeight":"1"}}} -->
<p style="font-size:12px;line-height:1">Aa</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700","lineHeight":"1"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700;line-height:1">sm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","lineHeight":"1","fontWeight":"600","textTransform":"uppercase"}}} -->
<p style="font-size:11px;font-weight:600;line-height:1;text-transform:uppercase">Aa</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700","lineHeight":"1"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700;line-height:1">xs</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"metadata":{"name":"Spacing"},"style":{"spacing":{"blockGap":{"top":"20px","left":"40px"},"padding":{"top":"40px"}},"border":{"top":{"color":"#ffffff1a","style":"solid","width":"1px"}}}} -->
<div class="wp-block-columns" style="border-top-color:#ffffff1a;border-top-style:solid;border-top-width:1px;padding-top:40px"><!-- wp:column {"width":"120px"} -->
<div class="wp-block-column" style="flex-basis:120px"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:700"><?php esc_html_e( 'Spacing', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"notranslate","style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-column notranslate"><!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80"><code>--wpds-dimension-gap-</code></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":{"top":"20px","left":"60px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px"},"spacing":{"padding":{"left":"4px"}}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#707070;min-height:60px;padding-left:4px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700">xs</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px"},"spacing":{"padding":{"left":"8px"}}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#707070;min-height:60px;padding-left:8px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700">sm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px"},"spacing":{"padding":{"left":"12px"}}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#707070;min-height:60px;padding-left:12px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700">md</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px"},"spacing":{"padding":{"left":"16px"}}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#707070;min-height:60px;padding-left:16px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700">lg</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px"},"spacing":{"padding":{"left":"24px"}}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#707070;min-height:60px;padding-left:24px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700">xl</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px"},"spacing":{"padding":{"left":"32px"}}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#707070;min-height:60px;padding-left:32px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700">2xl</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"60px"},"color":{"background":"#707070"},"border":{"radius":"2px"},"spacing":{"padding":{"left":"40px"}}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#707070;min-height:60px;padding-left:40px"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff80"},"typography":{"fontWeight":"700"}},"fontSize":"small","fontFamily":"monospace"} -->
<p class="has-text-color has-monospace-font-family has-small-font-size" style="color:#ffffff80;font-weight:700">3xl</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Packages"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|edge-space","bottom":"var:preset|spacing|60","left":"var:preset|spacing|edge-space"}},"border":{"bottom":{"color":"#ffffff1a","style":"solid","width":"1px"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"charcoal-1","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="border-bottom-color:#ffffff1a;border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'Packages', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Package grid"},"style":{"spacing":{"blockGap":"1px","padding":{"top":"1px","right":"1px","bottom":"1px","left":"1px"}},"color":{"background":"#ffffff33"}}} -->
<div class="wp-block-group has-background" style="background-color:#ffffff33;padding-top:1px;padding-right:1px;padding-bottom:1px;padding-left:1px"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"1px","left":"1px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"},"blockGap":"20px"}},"backgroundColor":"charcoal-1"} -->
<div class="wp-block-column has-charcoal-1-background-color has-background" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"dimensions":{"minHeight":"100px"},"color":{"background":"#cafcd6"},"border":{"radius":"2px"},"layout":{"selfStretch":"fill"}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#cafcd6;min-height:100px"></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"dimensions":{"minHeight":"100px"},"color":{"background":"#8df8b0"},"border":{"radius":"2px"},"layout":{"selfStretch":"fill"}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#8df8b0;min-height:100px"></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"dimensions":{"minHeight":"100px"},"color":{"background":"#65eb94"},"border":{"radius":"2px"},"layout":{"selfStretch":"fill"}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#65eb94;min-height:100px"></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"dimensions":{"minHeight":"100px"},"color":{"background":"#00c464"},"border":{"radius":"2px"},"layout":{"selfStretch":"fill"}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#00c464;min-height:100px"></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"dimensions":{"minHeight":"100px"},"color":{"background":"#00a243"},"border":{"radius":"2px"},"layout":{"selfStretch":"fill"}}} -->
<div class="wp-block-group has-background" style="border-radius:2px;background-color:#00a243;min-height:100px"></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<strong>Theming</strong><br>@wordpress/theme', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Design tokens for colors, spacing, typography and more, plus a ThemeProvider that generates accessible color ramps from seed values.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<a href="https://www.npmjs.com/package/@wordpress/theme">Read more ↗</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"},"blockGap":"40px"}},"backgroundColor":"charcoal-1"} -->
<div class="wp-block-column has-charcoal-1-background-color has-background" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"id":54309,"width":"218px","height":"100px","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large is-resized"><img alt="" class="wp-image-54309" src="https://wordpress.org/files/2026/11/components-1024x470.png" style="object-fit:cover;width:218px;height:100px"></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<strong>Components</strong><br>@wordpress/ui', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Themeable, accessible React components with consistent patterns, styled entirely with design tokens.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<a href="https://www.npmjs.com/package/@wordpress/ui">Read more ↗</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"},"blockGap":"40px"}},"backgroundColor":"charcoal-1"} -->
<div class="wp-block-column has-charcoal-1-background-color has-background" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"@mobile":{"layout":{"orientation":"horizontal"}},"dimensions":{"minHeight":"100px"}},"layout":{"type":"grid","columnCount":5}} -->
<div class="wp-block-group" style="min-height:100px"><!-- wp:icon {"icon":"core/asterisk","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/audio","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/styles","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/language","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/file","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/cart","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/paragraph","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/star-empty","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/published","style":{"dimensions":{"width":"32px"}}} /-->

<!-- wp:icon {"icon":"core/pencil","style":{"dimensions":{"width":"32px"}}} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<strong>Icons</strong><br>@wordpress/icons', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'A curated library of SVG icons covering common editor and admin actions, drawn in one shared visual language.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<a href="https://www.npmjs.com/package/@wordpress/icons">Read more ↗</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"1px","left":"1px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"},"blockGap":"20px"}},"backgroundColor":"charcoal-1"} -->
<div class="wp-block-column has-charcoal-1-background-color has-background" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<strong>DataViews</strong><br>@wordpress/dataviews', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Display, filter and edit lists of data as a table, grid or list, with DataForm for editing individual records.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<a href="https://www.npmjs.com/package/@wordpress/dataviews">Read more ↗</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"},"blockGap":"20px"}},"backgroundColor":"charcoal-1"} -->
<div class="wp-block-column has-charcoal-1-background-color has-background" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<strong>Admin UI</strong><br>@wordpress/admin-ui', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Building blocks for consistent admin page layouts: pages, headers, sidebars and navigation.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<a href="https://www.npmjs.com/package/@wordpress/admin-ui">Read more ↗</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Build with AI"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|edge-space","bottom":"var:preset|spacing|60","left":"var:preset|spacing|edge-space"}},"border":{"bottom":{"color":"#ffffff1a","style":"solid","width":"1px"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"charcoal-1","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="border-bottom-color:#ffffff1a;border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"80px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'Build with AI', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'An MCP server gives your AI tools the components, tokens, and guidance, so generated admin interfaces follow the system instead of improvising.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-on-dark"} -->
<div class="wp-block-button is-style-outline-on-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://www.npmjs.com/package/@wordpress/design-system-mcp', 'wporg' ) ); ?>"><?php esc_html_e( 'Install the MCP server', 'wporg' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"40px"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:code {"style":{"border":{"width":"1px","color":"#ffffff33","radius":"2px"},"spacing":{"padding":{"top":"20px","right":"20px","bottom":"20px","left":"20px"}}},"backgroundColor":"charcoal-1","textColor":"white","fontSize":"small"} -->
<pre class="wp-block-code has-border-color has-white-color has-charcoal-1-background-color has-text-color has-background has-small-font-size" style="border-color:#ffffff33;border-width:1px;border-radius:2px;padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px"><code><mark class="has-inline-color has-acid-green-1-color">claude</mark> mcp add wordpress-design-system -- npx -y --ignore-scripts --min-release-age=2 @wordpress/design-system-mcp@latest</code></pre>
<!-- /wp:code -->

<!-- wp:code {"style":{"border":{"width":"1px","color":"#ffffff33","radius":"2px"},"spacing":{"padding":{"top":"20px","right":"20px","bottom":"20px","left":"20px"}}},"backgroundColor":"charcoal-1","textColor":"white","fontSize":"small"} -->
<pre class="wp-block-code has-border-color has-white-color has-charcoal-1-background-color has-text-color has-background has-small-font-size" style="border-color:#ffffff33;border-width:1px;border-radius:2px;padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px"><code><mark class="has-inline-color has-acid-green-1-color">codex</mark> mcp add wordpress-design-system -- npx -y --ignore-scripts --min-release-age=2 @wordpress/design-system-mcp@latest</code></pre>
<!-- /wp:code --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Design in Figma"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|edge-space","bottom":"var:preset|spacing|60","left":"var:preset|spacing|edge-space"}},"border":{"bottom":{"color":"#ffffff1a","style":"solid","width":"1px"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"charcoal-1","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="border-bottom-color:#ffffff1a;border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'Design in Figma', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Every component and icon exists as a Figma library, kept in sync with the implementation.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-on-dark"} -->
<div class="wp-block-button is-style-outline-on-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://www.figma.com/@wordpressds', 'wporg' ) ); ?>"><?php esc_html_e( 'Browse figma.com/@wordpressds', 'wporg' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Contribute"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|edge-space","bottom":"var:preset|spacing|60","left":"var:preset|spacing|edge-space"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"charcoal-1","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'Contribute', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Maintained by contributors across the WordPress ecosystem.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://github.com/WordPress/gutenberg/issues?q=is%3Aopen+label%3A%22Design+System%22', 'wporg' ) ); ?>"><?php esc_html_e( 'Contribute to the WordPress Design System', 'wporg' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
