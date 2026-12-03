# WordPress.org Block Theme

A block-based child theme for WordPress.org, plus local environment.

Once set up, this environment will contain some shared plugins (Jetpack, Gutenberg, etc), some `mu-plugins` ([wporg-mu-plugins](https://github.com/WordPress/wporg-mu-plugins/), [mu-plugins/pub](https://meta.trac.wordpress.org/browser/sites/trunk/wordpress.org/public_html/wp-content/mu-plugins/pub)), and both sets of parent and child themes. The current site uses `wporg` parent and `wporg-main` child; while the new design will be done with [`wporg-parent-2021`](https://github.com/WordPress/wporg-parent-2021) and `wporg-main-2022` (this repo).

The "theme-switcher" in `mu-plugins` here should control which theme is used, based on the requested page. It defaults to this theme, so it only needs to be used so that old pages use the old theme.

## Development

### Prerequisites

* Docker
* Node/npm
* Composer
* SVN

### Setup

1. Set up repo dependencies.

    ```bash
    npm install
    composer install
    npm run setup:tools
    ```

1. Start the local environment.

    ```bash
    npx wp-env start
    ```

1. Run the setup script.

    ```bash
    npm run setup:wp
    ```

1. Build the theme.

    ```bash
    npm run build --workspaces --if-present
    ```

1. (Optional) There may be times when you want to make changes to the Parent theme and test them with the Main them. To do that:
    1. Clone the Parent repo and follow the setup instructions in its `readme.md` file.
    1. Create a `.wp-env.override.json` file in this repo
    1. Copy the `themes` section from `.wp-env.json` and paste it into the override file. You must copy the entire section for it to work, because it won't be merged with `.wp-env.json`.
    1. Update the path to the Parent theme to the Parent theme folder inside the Parent repository you cloned above.

    ```json
    {
	    "themes": [
		    "./source/wp-content/themes/wporg",
		    "./source/wp-content/themes/wporg-main",
		    "./source/wp-content/themes/wporg-main-2022",
		    "../wporg-parent-2021/source/wp-content/themes/wporg-parent-2021"
	    ]
    }
    ```

1. Visit site at [localhost:8888](http://localhost:8888).

1. Log in with username `admin` and password `password`.

### WordPress Playground

To run the environment without Docker, use WordPress Playground:

```bash
npm install
composer install
npm run setup:tools
npm run build:theme
npm run playground
```

Run the dependency setup first so Composer-installed plugins, parent themes, and theme build files are available. The Playground setup mounts the same WordPress.org sandbox bootstrap used by `wp-env`, activates the local plugins and theme, and creates the starter pages. If those dependencies are missing, `npm run playground` will stop before booting WordPress instead of falling back to a bundled default theme.

To run another Playground CLI command with the same mounts, pass it first, for example `npm run playground -- server --port=8899`. `npm run build:patterns` uses this to run the pattern export without Docker.

### Environment management

These must be run in the project's root folder, _not_ in theme/plugin subfolders.

* Stop the environment.

    ```bash
    npx wp-env stop
    ```

* Restart the environment.

    ```bash
    npx wp-env start
    ```

* Build the theme's JavaScript

    ```bash
    npm run build --workspace=wporg-main-2022-theme
    ```

    or, automatically build on changes:

    ```bash
    npm run start --workspace=wporg-main-2022-theme
    ```


* Refresh local WordPress content with a current copy from the staging site.

    ```bash
    npm run setup:refresh
    ```

* Reset WordPress to a clean install, and reconfigure. This will nuke all local WordPress content!

    ```bash
    npx wp-env clean all
    npm run setup:wp
    ```

* SSH into docker container.

    ```bash
    npx wp-env run wordpress bash
    ```

* Run wp-cli commands. Keep the wp-cli command in quotes so that the flags are passed correctly.

    ```bash
    npx wp-env run cli "post list --post_status=publish"
    ```

* Update composer dependencies and sync any `repo-tools` changes.

    ```bash
    npm run update:tools
    ```

* Run a lighthouse test.

    ```bash
    npm run lighthouse
    ```

* Check visual diffs.

Backstopjs can be manually run to create reference snapshots and then check for visual differences.

    ```bash
    npm run backstop:reference
    # change something in the code or content
    npm run backstop:test
    ```

## Working on non-English sites

If you want to test how the site looks with non-English content, you can do that by manually loading the translation file. This does not fully mimic a "Rosetta" site, but it works for checking the styles.

1. Create a folder `source/wp-content/languages`, with a `themes` folder inside.
1. Go to https://translate.wordpress.org/projects/meta/wordpress-org/
1. Select the language you want to apply to your local environment.
1. Scroll to the bottom of the page and export the translation file as a `.mo` file.
1. Rename the downloaded file to `wporg-{locale}.mo`
1. Move the file into the `source/wp-content/languages/themes` folder.
1. Create or open the file `.wp-env.override.json`
1. Update the `mappings` to include the new languages folder:
	```json
	{
	    "mappings": {
	        "wp-content/languages": "./source/wp-content/languages"
	    }
	}
	```
1. Restart the environment `npx wp-env start --update`
1. Go to your site settings to update the language, if it's not set already http://localhost:8888/wp-admin/options-general.php
1. View the frontend, it should now use the locale you've selected.

## Publishing content on WordPress.org

The pages on the WordPress.org main site use patterns to render the page content, so that any changes are tracked [in version control](https://github.com/WordPress/wporg-main-2022/commits/trunk/source/wp-content/themes/wporg-main-2022/patterns). Each pattern is built from page content, so that authors can use the editor.

To add or update a page using the new redesign, you need someone with at least “editor” or “designer” access to the site, and someone from the meta team with commit access to dotorg. They don’t need to be the same person, one person can update the content, then the second can sync & deploy the change.

### Adding a new page

1. Write and publish the content

Ask someone with at least "editor" access to create a new page. Write your content, you can upload media and use blocks like any other site. Use the “Preview in new tab” to see your changes. Make sure the page has a title, then publish it.

Fill in the page's SEO description in the Jetpack sidebar. The sync writes it into the page's pattern, and search results and link previews show it, translated, on every locale site. Without one, they show the start of the page's English text.

2. Review the pull request

The [Sync page content](https://github.com/WordPress/wporg-main-2022/actions/workflows/content-update.yml) action runs hourly, and picks up every published page that isn't in `./env/page-manifest.json` yet, including pages still hidden behind the `page-in-progress` template (pages the theme switcher keeps on the old theme are skipped). It adds the page to the manifest, generates its pattern and page template, and opens (or updates) the "Content updates from Page Editor" pull request with a screenshot of the page. To get it sooner, run the action manually from `trunk`.

The page looks the same before and after the sync: if the content has no H1 of its own, the sync adds the page title and padding to the pattern, like the default page template shows them. Designed pages that shouldn't show a title (like the release microsites) opt out with `"title": false` in their manifest entry. Content that embeds synced patterns doesn't get a title automatically, since the pattern may hold the H1; add `"title": true` if it needs one.

The action rebuilds that pull request from `trunk` on every run, so don't commit to it. Changes like a different header or footer style for the page's template, or `"title": false` in its manifest entry, go to `trunk` in a separate pull request after the content one is merged. You can pass custom header and footer styles like

`<!-- wp:wporg/global-header {"style":{"border":{"bottom":{"color":"var:preset|color|light-grey-1","style":"solid","width":"1px"},"top":{},"right":{},"left":{}}},"backgroundColor":"white","textColor":"charcoal-2"} /-->`

Or preset style variations:

- White on black (default): `<!-- wp:wporg/global-header /-->`
- Black on white: `<!-- wp:wporg/global-header {"style":"black-on-white"} /-->`
- White on blue: `<!-- wp:wporg/global-footer {"style":"white-on-blue"} /-->`

<details>
<summary>Doing it locally instead</summary>

With the environment set up and running (see above), run `npm run add:page -- [slug]` (or `npm run add:page -- --new` for every new page). It adds the page to `./env/page-manifest.json`, naming the pattern after the page and its parents (for example, `about-privacy-cookies.php`).

Run `npm run build:patterns` to sync the pattern content from wordpress.org and create the page template that references it. In environments without Docker, the command is `wp eval-file env/export-content/index.php env/page-manifest.json`, run from the `public_html` directory.

Create the page in your local environment, view it, and commit the changes.
</details>

3. Deploy

Merge the pull request and wait for the actions to finish. Merging doesn't deploy anything: use the sync script `bin/sync/main.sh` on your sandbox to sync the changes, and deploy wporg.

The new page should be live 🎉

### Launching a release page

Each major release gets its own page under `/download/releases/` (for example, `/download/releases/7-1/`). It stays hidden until the release is announced: its pattern and template are deployed ahead of time, and the launch is a template switch in the editor.

1. Build the page and publish it hidden

Create the page as a child of the “Release Archive” page (`/download/releases/`), with the version as its slug (`7-2`). Give the design its own H1, so the page title isn't added above it, and fill in the SEO description.

In the Template panel, choose `page-in-progress`, then publish. Visitors see a placeholder that points to the News blog, the Developer Blog, and upcoming events, and search engines and link previews don't get the page. Logged-in editors can still see the real content with “Preview in new tab”.

2. Deploy it before release day

The Sync page content action adds the hidden page to the “Content updates from Page Editor” pull request, with its pattern and its release template, `page-7-2.html`. Merge and deploy it like any new page. The page keeps showing the placeholder until its template is switched.

At launch, the page shows its deployed pattern, not what's in the editor. Content changes made after the deploy need another merge and deploy before release day. Custom CSS for the page goes out the same way, in a regular pull request to `trunk`.

3. Launch it with the release announcement

Once the release packages are out, open the page in the editor, change its template from `page-in-progress` to the release template, `page-7-2`, and update the page. It's live on wordpress.org right away. Then the release post can go out, since it links to the page.

4. Sync it to the locale sites

Locale sites copy the page, including its template, only when the Rosetta sync runs. Until a deployer runs it on their sandbox, they show the placeholder:

`php bin/sync-static-wporg-pages-to-rosetta.php /download/releases/7-2`

Running it earlier, while the page is still in progress, is safe: the locale sites get the placeholder too.

### Updating an existing page

1. Make the change in the editor

Edit the page content, using the editor as on any other site.

You can use the “Preview in new tab” to see your changes. Update the page to save your change. **It will not be visible on the front end yet.**

2. Deploy the change to the site

If you don't already have it, check out this repo. Follow the instructions above to set everything up.

Run `npm run build:patterns`. This updates the pattern code with the latest page content. View the new page, it should use the new content.

Verify that the changes look correct, and commit the changes to github. Wait for the actions to finish.

Use the sync script `bin/sync/main.sh` on your sandbox to sync the changes, and deploy wporg.

The changes should be live 🎉
