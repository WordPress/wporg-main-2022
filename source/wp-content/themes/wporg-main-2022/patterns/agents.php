<?php
/**
 * Title: WordPress guide for AI agents
 * Slug: wporg-main-2022/agents
 * Description: The official WordPress guide for AI agents. Copy one prompt into the AI agent you already use, and it learns to build your site the WordPress way.
 * Inserter: no
 *
 * Generated from the page editor on wordpress.org. The content sync overwrites changes made here.
 * Edit the page instead: https://wordpress.org/wp-admin/post.php?post=70333&action=edit
 */

?>
<!-- wp:wporg/local-navigation-bar {"backgroundColor":"charcoal-2","style":{"position":{"type":"sticky"}},"textColor":"light-grey-1","fontSize":"small"} -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"wp-block-site-title","fontSize":"small"} -->
<p class="wp-block-site-title has-small-font-size"><?php esc_html_e( 'AI agents', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:navigation {"textColor":"light-grey-1","icon":"menu","customOverlayBackgroundColor":"var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dcharcoal-2)","layout":{"type":"flex","orientation":"horizontal"},"fontSize":"small","openSubmenusOnClick":true} -->
<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Copy the prompt', 'wporg' ); ?>","url":"#prompt","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'How it works', 'wporg' ); ?>","url":"#how-it-works","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'What’s inside', 'wporg' ); ?>","url":"#inside","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Contribute', 'wporg' ); ?>","url":"#contribute","kind":"custom"} /-->
<!-- /wp:navigation -->
<!-- /wp:wporg/local-navigation-bar -->

<!-- wp:group {"metadata":{"name":"Hero and prompt"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|blueberry-2"}}}},"layout":{"type":"constrained"},"textColor":"white","backgroundColor":"charcoal-2"} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-2-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:paragraph {"textColor":"light-grey-1","fontSize":"small"} -->
<p class="has-light-grey-1-color has-text-color has-small-font-size"><?php esc_html_e( 'WordPress.org edition', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0"}}},"fontSize":"heading-1"} -->
<h1 class="wp-block-heading has-heading-1-font-size" style="margin-top:0"><?php esc_html_e( 'The WordPress guide for AI agents', 'wporg' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'When you ask your AI agent for a website, a store, or an app, your agent should know how to do it the WordPress way. This guide teaches it: when WordPress fits, how it works, how to build on it safely, and what each kind of site needs.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Copy one prompt, paste it into the agent you already use, and it reads the guide before it builds anything.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-on-dark"} -->
<div class="wp-block-button is-style-outline-on-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://github.com/WordPress/agent-guide/blob/trunk/guide/skill.md', 'wporg' ) ); ?>"><?php esc_html_e( 'Read the guide', 'wporg' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group" id="prompt"><!-- wp:wporg/agent-guide-prompt /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"What it does"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|blueberry-2"}}}},"layout":{"type":"constrained"},"textColor":"white","backgroundColor":"charcoal-1"} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" id="what" style="margin-top:0"><?php esc_html_e( 'What the guide does', 'wporg' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph -->
<p><?php esc_html_e( 'AI agents now build a lot of first websites. Many of them learned WordPress from old blog posts: they recommend abandoned plugins, edit core files, or skip the questions that make a site fit its owner.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"light-grey-1"} -->
<p class="has-light-grey-1-color has-text-color"><?php esc_html_e( "The guide is a set of short Markdown files written for agents to read, maintained by WordPress contributors and checked against each release. It tells your agent to use what WordPress already has, to ask you questions before building, to check a plugin's health before recommending it, and to try changes in WordPress Playground first.", 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"light-grey-1"} -->
<p class="has-light-grey-1-color has-text-color"><?php esc_html_e( 'The guide is neutral about plugins. It describes the job a plugin needs to do and how to judge one, instead of naming commercial products. The only plugins it names are WordPress community projects such as bbPress, BuddyPress, Plugin Check, Performance Lab and Two Factor.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"border":{"left":{"color":"var:preset|color|blueberry-2","width":"2px"}},"spacing":{"padding":{"left":"20px"}}},"fontSize":"extra-large","fontFamily":"eb-garamond"} -->
<p class="has-eb-garamond-font-family has-extra-large-font-size" style="border-left-color:var(--wp--preset--color--blueberry-2);border-left-width:2px;padding-left:20px"><?php esc_html_e( 'Agents follow the guide as written, so every change reaches every site they build.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"How it works"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"},"backgroundColor":"blueberry-4"} -->
<div class="wp-block-group alignfull has-blueberry-4-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading has-text-align-center" id="how-it-works" style="margin-top:0"><?php esc_html_e( 'How it works', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"charcoal-3","fontSize":"large"} -->
<p class="has-text-align-center has-charcoal-3-color has-text-color has-large-font-size"><?php _e( 'The guide starts with one small entry file, <code>skill.md</code>. It sends your agent to the right file for the job, so your agent reads a few pages instead of the whole guide. This saves tokens and leaves more room for your project.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"charcoal-3","fontSize":"small"} -->
<p class="has-text-align-center has-charcoal-3-color has-text-color has-small-font-size"><?php _e( 'Every file is under 16 KB, starts with the answer, and links to the <a href="https://developer.wordpress.org/">developer handbooks</a> for depth.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:separator {"align":"wide","backgroundColor":"blueberry-3","className":"is-style-wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
<hr class="wp-block-separator alignwide has-text-color has-blueberry-3-color has-alpha-channel-opacity has-blueberry-3-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)">
<!-- /wp:separator -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"blueberry-1","fontSize":"heading-4","fontFamily":"eb-garamond"} -->
<p class="has-blueberry-1-color has-text-color has-eb-garamond-font-family has-heading-4-font-size" style="margin-bottom:0">1</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"fontSize":"normal","fontFamily":"inter"} -->
<h3 class="wp-block-heading has-inter-font-family has-normal-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10);font-style:normal;font-weight:600"><?php esc_html_e( 'Ask who will run the site.', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php esc_html_e( "Your agent starts by asking who will update and maintain the site, how they'll do it, and whether there's an existing site to bring into WordPress. If another tool might suit you better, your agent will tell you why, and the choice is yours.", 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"blueberry-1","fontSize":"heading-4","fontFamily":"eb-garamond"} -->
<p class="has-blueberry-1-color has-text-color has-eb-garamond-font-family has-heading-4-font-size" style="margin-bottom:0">2</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"fontSize":"normal","fontFamily":"inter"} -->
<h3 class="wp-block-heading has-inter-font-family has-normal-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10);font-style:normal;font-weight:600"><?php esc_html_e( 'Find the goal.', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php _e( 'Your agent looks up what you want in <code>intents.md</code>: take payments, book appointments, start a newsletter, make an app. Each goal has a short answer and first steps.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"blueberry-1","fontSize":"heading-4","fontFamily":"eb-garamond"} -->
<p class="has-blueberry-1-color has-text-color has-eb-garamond-font-family has-heading-4-font-size" style="margin-bottom:0">3</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"fontSize":"normal","fontFamily":"inter"} -->
<h3 class="wp-block-heading has-inter-font-family has-normal-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10);font-style:normal;font-weight:600"><?php esc_html_e( 'Open the site profile.', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php esc_html_e( 'For a whole site, your agent opens the matching profile: the questions to ask you, the usual pages and features, a launch checklist and a starter Blueprint.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"blueberry-1","fontSize":"heading-4","fontFamily":"eb-garamond"} -->
<p class="has-blueberry-1-color has-text-color has-eb-garamond-font-family has-heading-4-font-size" style="margin-bottom:0">4</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"fontSize":"normal","fontFamily":"inter"} -->
<h3 class="wp-block-heading has-inter-font-family has-normal-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10);font-style:normal;font-weight:600"><?php esc_html_e( 'Read the core files it needs.', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php esc_html_e( 'Architecture, data, hooks, blocks, APIs, performance and more, only when the task calls for them.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"blueberry-1","fontSize":"heading-4","fontFamily":"eb-garamond"} -->
<p class="has-blueberry-1-color has-text-color has-eb-garamond-font-family has-heading-4-font-size" style="margin-bottom:0">5</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"fontSize":"normal","fontFamily":"inter"} -->
<h3 class="wp-block-heading has-inter-font-family has-normal-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10);font-style:normal;font-weight:600"><?php esc_html_e( 'Show a draft in Playground.', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php esc_html_e( 'Your agent can open a Blueprint in WordPress Playground, so you can see a working version of your project in a web browser before you need to set up hosting or pay for anything.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"blueberry-1","fontSize":"heading-4","fontFamily":"eb-garamond"} -->
<p class="has-blueberry-1-color has-text-color has-eb-garamond-font-family has-heading-4-font-size" style="margin-bottom:0">6</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"fontSize":"normal","fontFamily":"inter"} -->
<h3 class="wp-block-heading has-inter-font-family has-normal-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10);font-style:normal;font-weight:600"><?php esc_html_e( 'Ship safely.', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php esc_html_e( "Before anything goes live, your agent follows the security and shipping files: sanitize, escape, check permissions, and don't lose data.", 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"What’s inside"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" id="inside" style="margin-top:0"><?php esc_html_e( 'What’s inside', 'wporg' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The guide is free and open source under the GPL (General Public License). Your agent usually needs only three or four of its files.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|charcoal-1","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--charcoal-1);border-top-width:1px;padding-top:var(--wp--preset--spacing--20)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"textColor":"blueberry-1","fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-blueberry-1-color has-text-color has-heading-4-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php esc_html_e( 'Start here', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/skill.md"><code>skill.md</code></a> is the entry file and the rules every agent follows. <a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/intents.md"><code>intents.md</code></a> maps common goals to the WordPress way of doing them.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|charcoal-1","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--charcoal-1);border-top-width:1px;padding-top:var(--wp--preset--spacing--20)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"textColor":"blueberry-1","fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-blueberry-1-color has-text-color has-heading-4-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php esc_html_e( 'Core knowledge', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'When to choose WordPress, architecture, data model, hooks and plugins, blocks and themes, APIs (REST, Abilities, MCP, WP-CLI), security, coding standards, performance, testing, the plugin ecosystem and shipping.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|charcoal-1","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--charcoal-1);border-top-width:1px;padding-top:var(--wp--preset--spacing--20)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}},"textColor":"blueberry-1","fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-blueberry-1-color has-text-color has-heading-4-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php esc_html_e( 'Apps', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'WordPress as the backend for an app that installs on phone, tablet and desktop and can ship to the app stores. Covers sign-in, Progressive Web Apps, agent-ready apps and the bugs that fail without an error.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-heading-4-font-size"><?php esc_html_e( 'Site catalog', 'wporg' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Each site type has its own profile and a starter Blueprint.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"0","left":"var:preset|spacing|20"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"is-style-links-list","style":{"spacing":{"margin":{"top":"-1px"}}},"fontSize":"normal"} -->
<ul class="wp-block-list is-style-links-list has-normal-font-size" style="margin-top:-1px"><!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/appointments.md">Appointment-based business</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/author.md">Author</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/blog.md">Blog</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/events.md">Events or conference</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/faith-community.md">Faith community</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/family-history.md">Family history</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/hotel.md">Hotel, B&B or rental</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/local-government.md">Local government</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/local-services.md">Local services</a>', 'wporg' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"is-style-links-list","style":{"spacing":{"margin":{"top":"-1px"}}},"fontSize":"normal"} -->
<ul class="wp-block-list is-style-links-list has-normal-font-size" style="margin-top:-1px"><!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/membership-community.md">Membership community</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/musician.md">Musician or band</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/news-magazine.md">News site or magazine</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/newsletter.md">Newsletter</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/nonprofit.md">Nonprofit or charity</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/online-courses.md">Online courses</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/online-store.md">Online store</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/personal-site.md">Personal site</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/podcast.md">Podcast</a>', 'wporg' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"is-style-links-list","style":{"spacing":{"margin":{"top":"-1px"}}},"fontSize":"normal"} -->
<ul class="wp-block-list is-style-links-list has-normal-font-size" style="margin-top:-1px"><!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/portfolio.md">Portfolio</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/professional-services.md">Professional services</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/real-estate.md">Real estate</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/recipes.md">Recipes</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/reference.md">Reference or knowledge base</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/restaurant.md">Restaurant</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/school.md">School</a>', 'wporg' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php _e( '<a href="https://github.com/WordPress/agent-guide/blob/trunk/guide/sites/software-product.md">Software product site</a>', 'wporg' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Machine-readable files"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|blueberry-2"}}}},"layout":{"type":"constrained"},"textColor":"white","backgroundColor":"charcoal-1"} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-1-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" id="files" style="margin-top:0"><?php esc_html_e( 'Machine-readable files', 'wporg' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph {"textColor":"light-grey-1"} -->
<p class="has-light-grey-1-color has-text-color"><?php esc_html_e( 'These are plain files made for software to read, without menus or page design. They help your agent find the right information quickly. You can open them too, to see exactly what your agent sees.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:column {"style":{"border":{"width":"1px","radius":"2px"},"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"borderColor":"white"} -->
<div class="wp-block-column has-border-color has-white-border-color" style="border-width:1px;border-radius:2px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"textColor":"white"} -->
<p class="has-white-color has-text-color has-link-color" style="font-style:normal;font-weight:600"><?php _e( '<a href="https://raw.githubusercontent.com/WordPress/agent-guide/trunk/guide/skill.md">skill.md</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"light-grey-1","fontSize":"small"} -->
<p class="has-light-grey-1-color has-text-color has-small-font-size"><?php esc_html_e( 'Entry point. Agents read this first. It also works as an Agent Skill file.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"width":"1px","radius":"2px"},"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"borderColor":"white"} -->
<div class="wp-block-column has-border-color has-white-border-color" style="border-width:1px;border-radius:2px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"textColor":"white"} -->
<p class="has-white-color has-text-color has-link-color" style="font-style:normal;font-weight:600"><?php _e( '<a href="https://raw.githubusercontent.com/WordPress/agent-guide/trunk/guide/llms-full.txt">llms-full.txt</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"light-grey-1","fontSize":"small"} -->
<p class="has-light-grey-1-color has-text-color has-small-font-size"><?php esc_html_e( "The whole guide in one file, for agents that can't follow links.", 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"width":"1px","radius":"2px"},"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"borderColor":"white"} -->
<div class="wp-block-column has-border-color has-white-border-color" style="border-width:1px;border-radius:2px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"textColor":"white"} -->
<p class="has-white-color has-text-color has-link-color" style="font-style:normal;font-weight:600"><?php _e( '<a href="https://raw.githubusercontent.com/WordPress/agent-guide/trunk/guide/manifest.json">manifest.json</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"light-grey-1","fontSize":"small"} -->
<p class="has-light-grey-1-color has-text-color has-small-font-size"><?php esc_html_e( 'Index of every file with its description, topics, size and the WordPress version it was checked against.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"width":"1px","radius":"2px"},"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"borderColor":"white"} -->
<div class="wp-block-column has-border-color has-white-border-color" style="border-width:1px;border-radius:2px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"textColor":"white"} -->
<p class="has-white-color has-text-color has-link-color" style="font-style:normal;font-weight:600"><?php _e( '<a href="https://raw.githubusercontent.com/WordPress/agent-guide/trunk/guide/facts.json">facts.json</a>', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"light-grey-1","fontSize":"small"} -->
<p class="has-light-grey-1-color has-text-color has-small-font-size"><?php esc_html_e( 'Current WordPress, PHP and MySQL versions, refreshed from api.wordpress.org.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Coding skills"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|blueberry-2"}}}},"layout":{"type":"constrained"},"textColor":"white","backgroundColor":"charcoal-2"} -->
<div class="wp-block-group alignfull has-white-color has-charcoal-2-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}},"fontSize":"heading-3"} -->
<h2 class="wp-block-heading has-heading-3-font-size" style="margin-top:0"><?php esc_html_e( 'Pair it with the coding skills', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php _e( 'The guide helps your agent decide what to build. When it writes the code, it can install the matching skills from <a href="https://github.com/WordPress/agent-skills">WordPress/agent-skills</a>, which is also open source under the GPL and maintained by contributors.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:code {"style":{"spacing":{"padding":{"top":"20px","right":"20px","bottom":"20px","left":"20px"}}},"backgroundColor":"charcoal-3","textColor":"white","fontSize":"small"} -->
<pre class="wp-block-code has-white-color has-charcoal-3-background-color has-text-color has-background has-small-font-size" style="padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px"><code>npx skills add WordPress/agent-skills --list
npx skills add WordPress/agent-skills --skill wp-plugin-development wp-rest-api</code></pre>
<!-- /wp:code --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Built with this guide tag"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}},"fontSize":"heading-3"} -->
<h2 class="wp-block-heading has-heading-3-font-size" id="blueprint-file" style="margin-top:0"><?php esc_html_e( 'The optional “built with this guide” tag', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( "If you agree, your agent can add a small tag to your site's source code that says it was built with this guide. Visitors won't see it on your pages, but anyone who views the source code can. It looks like this:", 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:code {"style":{"spacing":{"padding":{"top":"20px","right":"20px","bottom":"20px","left":"20px"}}},"backgroundColor":"charcoal-1","textColor":"white","fontSize":"small"} -->
<pre class="wp-block-code has-white-color has-charcoal-1-background-color has-text-color has-background has-small-font-size" style="padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px"><code>&lt;meta name="generator" content="WordPress agent guide; edition=wporg; version=2026-12; profile=restaurant"&gt;</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php _e( "The tag names the guide edition and version that built the site, and the site profile it started from (or <code>starter-app</code> for the starter app). It sends nothing and stores nothing. If the site hides WordPress's own generator tag, this tag is hidden too, so it won't appear in the page's source code.", 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"charcoal-3"} -->
<p class="has-charcoal-3-color has-text-color"><?php _e( "We use the tag to count guide-built sites in public web crawls and to find profiles and Blueprints that need fixing. It comes from one small file, <code>wp-content/mu-plugins/agent-guide-blueprint.php</code>. You'll find it listed under Plugins → Must-Use, and you can delete it at any time.", 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Contribute"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"},"backgroundColor":"light-grey-2"} -->
<div class="wp-block-group alignfull has-light-grey-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" id="contribute" style="margin-top:0"><?php esc_html_e( 'Help improve the guide', 'wporg' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph -->
<p><?php esc_html_e( 'WordPress contributors maintain this guide and check it against each WordPress release. A person reviews every change before it goes live.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( "Found something wrong, missing or out of date? Anyone can suggest a change. Open an issue on GitHub, and tell us what you'd change and the problem you ran into. You'll need a free GitHub account.", 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://github.com/WordPress/agent-guide/issues/new', 'wporg' ) ); ?>"><?php esc_html_e( 'Suggest a change', 'wporg' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://github.com/WordPress/agent-guide', 'wporg' ) ); ?>"><?php esc_html_e( 'View on GitHub', 'wporg' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( 'Want to add a site type or a Blueprint? The instructions are in <a href="https://github.com/WordPress/agent-guide/blob/trunk/MAINTAINING.md">MAINTAINING.md on GitHub</a>.', 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Closing"},"align":"full","style":{"spacing":{"padding":{"right":"var:preset|spacing|edge-space","left":"var:preset|spacing|edge-space","top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"layout":{"type":"constrained"},"textColor":"white","backgroundColor":"blueberry-1"} -->
<div class="wp-block-group alignfull has-white-color has-blueberry-1-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--edge-space);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--edge-space)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'Give your agent the guide', 'wporg' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Copy the prompt into your agent, or point it straight at the entry file.', 'wporg' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php _e( "Prefer to look first? Open any site type's Blueprint in <a href=\"https://playground.wordpress.net/\">WordPress Playground</a>. It runs in your browser with nothing to install.", 'wporg' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-fill-on-dark"} -->
<div class="wp-block-button is-style-fill-on-dark"><a class="wp-block-button__link wp-element-button" href="#prompt"><?php esc_html_e( 'Copy the prompt', 'wporg' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-on-dark"} -->
<div class="wp-block-button is-style-outline-on-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( __( 'https://github.com/WordPress/agent-guide/blob/trunk/guide/skill.md', 'wporg' ) ); ?>"><?php esc_html_e( 'Read skill.md', 'wporg' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

