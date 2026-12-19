# AGENTS.md

This file provides guidance to coding agents when working with code in this repository.

## What this is

`wporg-main-2022` is the block-based **child theme** for the main WordPress.org site, plus the local dev environment that runs it. Its parent is `wporg-parent-2021` (installed via Composer from GitHub). This repo replaces the older `wporg` (parent) / `wporg-main` (child) theme pair, which are still checked out alongside for the pages not yet migrated.

The theme lives at `source/wp-content/themes/wporg-main-2022/` and is the single npm workspace (`wporg-main-2022-theme`).

## Environment setup

Requires Docker, Node (see `.nvmrc`), Composer, and SVN. Composer pulls parent/old themes and several plugins from GitHub + `meta.svn.wordpress.org`, so those must resolve.

```bash
npm install && composer install && npm run setup:tools   # dependencies + config generation
npx wp-env start                                         # Docker environment
npm run setup:wp                                         # provision WP, create starter pages
npm run build:theme                                      # build the theme's JS/CSS
```

Site runs at http://localhost:8888 (admin / password). To run without Docker, use `npm run playground` (WordPress Playground) — run the dependency + `npm run build:theme` steps first or it will refuse to boot.

## Common commands

Run all of these from the repo root, not from theme/plugin subfolders.

- Build theme assets: `npm run build:theme` — watch mode: `npm run start:theme`
- Lint PHP: `npm run lint:php` (phpcs) — autofix: `composer run format` in root
- Lint front-end: `npm run lint:frontend` (stylelint + eslint via `@wordpress/scripts`)
- PHP tests: `npm run test:php` (PHPUnit, runs in a separate test environment on port 8889: start it with `npx wp-env --config=.wp-env.test.json start`)
- Run one test: `npm run test:php -- --filter <TestName>`
- WP-CLI: `npx wp-env run cli wp post list --post_status=publish`
- Sync pattern content from page editor: `npm run build:patterns` (runs in WordPress Playground, so it doesn't need Docker)
- Refresh local content from staging: `npm run setup:refresh` · reset clean: `npx wp-env clean all && npm run setup:wp`
- Visual regression: `npm run backstop:reference` then `npm run backstop:test` · Lighthouse: `npm run lighthouse`

## Architecture

### Theme switching (`source/wp-content/mu-plugins/theme-switcher.php`)
The site is mid-migration. This mu-plugin decides per-request whether to serve the new block theme or fall back to the old `wporg`/`wporg-main` themes. New theme is the **default**; it downgrades for a hardcoded `$old_theme_pages` list and for non-front-page (Rosetta) sites. Note the different theme paths for `local` vs sandbox/production. When a page is migrated, remove it from that list.

### Pages are rendered from patterns, not stored content
Front-end pages on wordpress.org render through PHP **patterns** in the theme's `patterns/` directory, so page content is tracked in version control.

**Page content changes start in the editor on wordpress.org, never in a pull request.** Every pattern listed in `env/page-manifest.json` is generated from its page, and its header links that page's editor. Don't hand-edit those files: the next content sync reverts the change, and the "Synced patterns" check (`synced-patterns.yml`) fails a pull request whose synced pattern doesn't match its page. Saving in the editor is safe: visitors keep seeing the deployed pattern until the synced one is merged and deployed. A pull request carries only what the editor can't: CSS in `src/style/style.scss`, templates, blocks, the manifest, or the export code.

The authoring flow:

1. An editor writes/edits the page in the WP admin (draft, then published).
2. `env/page-manifest.json` maps each page: `slug` → `template` (`page-<slug>.html` in `templates/`) → `pattern` (`.php` in `patterns/`).
3. `npm run build:patterns` (`env/build-patterns.sh` → `env/export-content/index.php`) pulls the live page content from wordpress.org and regenerates the pattern file + page template.
4. Commit the regenerated files; a meta-team member deploys via `bin/sync/main.sh` (lives in the meta sandbox environment, not this repo).

Adding a new page = publish it in the editor; the content-update workflow's `npm run add:page -- --new` step adds every published page that the new theme renders but the manifest lacks, and `build:patterns` generates its pattern + template. On every sync, content without an H1 gets the page title + padding folded into its pattern (`add_page_title()`). Until then, the page renders and previews through `page.html`, which adds them at render time by the same `has_h1()` rule, so it looks the same before and after; both live in the theme's hook-free `inc/page-title.php`, which the export loads. Designed pages opt out with `"title": false` in the manifest, and `"title": true` forces it where the H1 can't be detected (synced pattern references). The header and footer style editors pick in the page sidebar (dark or light, saved as page meta) shows in previews and on unsynced pages at render time, and the sync writes it into `page-<slug>.html`; templates without a pick are left as they are (`inc/page-settings.php`, `set_header_footer_style()` in the export). Manifest entries carry the page `id`, since slugs aren't unique across parent pages (`education`). Locally: `npm run add:page -- <slug>` + `npm run build:patterns`. See `readme.md` for the full publishing runbook, including header/footer style overrides (`wp:wporg/global-header` / `global-footer`).

#### Gotchas

- **Pattern strings are GlotPress translation sources.** The export wraps them in `esc_html_e()`/`_e()`, so any change to a string's wording or punctuation creates a new msgid and existing translations are lost until re-translated.
- **The data flow is one-way: page content in the wordpress.org DB → pattern file.** The pattern file is what visitors see; the DB page is only the authoring source. A synced pattern changes only through the export, after the page changed in the editor. Writing the change into the pattern first and "syncing the editor later" doesn't work: until the page matches, each sync reverts it.
- **A content change that needs CSS goes in two pull requests, deployed together.** Make the content change in the editor and let the sync open its content PR. Put the CSS in a separate PR to trunk. Merge both, then deploy once, so the new markup and its CSS go live together.
- **The "Sync page content" GitHub Action (`content-update.yml`, hourly + `workflow_dispatch`) runs the same export as `npm run build:patterns` in CI** and maintains a PR on the `automated/content-update` branch. Its `sync` job is read-only and saves caches only before any page content is processed (the setup action saves right after installing); the `publish` job, which has write access, just commits the artifact and runs no repo code — keep it that way. For content updates it's usually easier than exporting locally. Local `build:patterns` also pulls content from the *live* wordpress.org REST API, not the local DB.
- **Never commit to the `automated/content-update` branch.** The sync rebuilds it from trunk every hour; template or manifest tweaks for a synced page go to trunk in a separate PR.
- **Merging to trunk deploys nothing.** `build.yml` pushes the compiled theme to the `build` branch; a meta-team member must then run `bin/sync/main.sh` on their sandbox (SVN commit + deploy) before wordpress.org serves the change. If the live site doesn't reflect merged trunk, the deploy is the missing step — check the `build` branch content first to rule out CI.
- **Templates reference patterns by the `Slug:` header in the pattern's file docblock** (e.g. `wporg-main-2022/campus-connect`), which often drops the parent-page prefix from the filename (`education-campus-connect.php`). Grep for the slug, not the filename, when tracing template → pattern links.
- **The export only gets blocks wordpress.org allows.** For a page with any other block, the REST API returns a "Post contains a disallowed block" notice instead of the content, and the export fails the page. A new page that fails stays out of the manifest and keeps rendering through `page.html`. The allowlist lives in wporg-mu-plugins (`Export_Context`); the theme adds blocks with the `allow_raw_block_export` filter.
- **Jetpack contact forms sync like other content** (`inc/contact-forms.php`). The theme adds the form blocks to the export allowlist, but only for a post whose forms don't set recipients, webhooks or other integrations: the export endpoint is public, while Jetpack shows those settings only encrypted on the page. A page whose form sets them fails the sync with the "doesn't export" error until they're removed in the form's settings. Jetpack would credit a form rendered from a template's pattern to the template, sending responses to the site admin, so the theme credits it to the page: responses go to the page author, as they do in the editor.
- **Corrupted page content can be rebuilt from the pattern.** If a page's `post_content` gets mangled (e.g. a failed editor save writes wpautop'd rendered template output into it — symptom: block comments wrapped in `<p>` tags, orphan `<!-- /wp:post-content -->`), render the trunk pattern back to plain block markup in wp-env (`include` the pattern file with output buffering via `wp eval-file`), validate with `parse_blocks()`/`serialize_blocks()` round-trip, and paste it into the page's code editor.

### The content parser (`env/export-content/`)
The block/HTML parser that `build:patterns` uses to convert page content into pattern markup. Parsers live in `includes/parsers/`. **This is most of the code covered by the PHPUnit suite** (`env/export-content/tests/`, wired up in `source/wp-content/tests/phpunit/phpunit.xml`); theme tests live in `source/wp-content/tests/phpunit/tests/`.

### Custom blocks (`source/wp-content/themes/wporg-main-2022/src/`)
Each subdirectory is a block (`download-counter`, `release-tables`, `remembers-list`, `privacy-request-form`, `google-search-embed`, `random-heading`, plus `rosetta` and shared `style`). A block has `block.json`, `index.js` (editor), optional `view.js` (front-end), `style.scss`, and `index.php` (PHP `render_callback` / registration). Each block's `index.php` is `require`d from the theme's `functions.php`, which is also where theme-wide hooks and `inc/*.php` helpers are loaded. `wp-scripts` builds `src/` into `build/`.

## Coding standards

WordPress.org Meta Coding Standards, imported via `wporg-repo-tools` (`phpcs.xml` extends the generated `phpcs.xml.dist`). Notable local exemptions in `phpcs.xml`: files under `patterns/` skip output-escaping, embedded-PHP, and indentation rules; forked parser files under `env/export-content/includes/` skip comment-style rules. Do not "fix" those to satisfy phpcs.

Theme PHP is namespaced under `WordPressdotorg\Theme\Main_2022` (the mu-plugin uses `WordPressdotorg\MU_Plugins\...`); hooks are registered with `__NAMESPACE__ . '\callback'`. Composer targets **PHP 8.4** (`platform` in `composer.json`).
