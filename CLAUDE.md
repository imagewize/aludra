# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Aludra is a shared custom block library for Imagewize block themes (Elayne, Aviendha). The plugin ships blocks under the `aludra/` namespace:

- **carousel** / **slide** — carousel with slide children; `engine: "rail"`, a zero-JS CSS scroll-snap track, or `engine: "slick"`. New carousels start on rail through a default inserter variation (`src/index.js`); the attribute default in `block.json` stays `slick`, because carousels saved before rail existed carry no `engine` attribute and must keep parsing — and enqueuing assets — as Slick. Never flip that default. Its frontend script is **not** a `viewScript` and lives in `blocks/carousel/js/view.js`, not `src/` — core enqueues a `viewScript` whenever the block is on the page regardless of engine, which put jQuery back on rail-only pages. It is enqueued from a `render_block` filter in `aludra.php`, together with the Slick vendor assets, when a Slick-engine carousel renders — not by scanning `post_content`, which misses blocks that arrive through patterns, templates or template parts. Any future per-engine or per-attribute asset gating has to follow this shape.
- **mega-menu** — Interactivity API mega menu backed by template parts
- **faq-tabs** / **faq-tab-answer** — tabbed FAQ with answer children
- **search-overlay-trigger** — search icon that opens a full-screen search overlay
- **testimonial-grid** — testimonial cards that conditionally initialize a Slick carousel based on card count (view.js)
- **free-shipping-bar** / **sticky-add-to-cart** — WooCommerce store blocks (progress toward free shipping; sticky product bar). Registered only when WooCommerce is active (`aludra_woocommerce_blocks()` in `includes/woocommerce.php`); their `view.js` files are ordinary `viewScript`s. Built for the Winespring theme, which cannot register blocks itself under Theme Check — and, under WordPress.org theme review, cannot place them in its templates either, so `includes/block-hooks.php` inserts them with the Block Hooks API (announcement-bar part, single-product template; on by default per theme via `aludra_store_block_hooks_themes`, overridable per theme on the Settings → Aludra → Store tab, stored in the `aludra_store_hooks` option)
- **feature-cards**, **icon-grid**, **trust-bar**, **pricing-tiers**, **cta-columns**, **feature-list-grid** — static content/marketing blocks

Blocks can be individually enabled/disabled via an admin settings page (Settings → Aludra), stored in the `aludra_enabled` option. See `blocks/` for the current, authoritative list.

**Requirements:**
- WordPress 7.0+
- PHP 7.4+

## Build Commands

The repo is an npm workspace (`"workspaces": ["blocks/*"]` in the root `package.json`): one `npm install` at the root puts a single shared `node_modules` in the root, and a block directory has none of its own. The root `package-lock.json` is committed — use `npm ci` for a reproducible install.

```bash
# Install once, from the repo root
npm ci

# Build one block
npm run build --workspace=blocks/carousel

# Build every block
npm run build --workspaces --if-present

# Development mode (watch for changes)
npm start --workspace=blocks/[block-name]
```

`cd blocks/<block> && npm run build` also works. The block-level scripts below can be run the same way, or with `--workspace`:

```bash
# Per-block JS/CSS tooling (add --workspace=blocks/<block>, or run inside a block dir)
npm run lint:js    # JavaScript linting (wp-scripts)
npm run lint:css   # CSS linting (wp-scripts)
npm run format     # Format code (wp-scripts)
```

**Important:** The mega-menu block uses `--experimental-modules` in its `build`/`start` scripts.

### PHP tooling (Composer, from repo root)

```bash
composer install
composer run lint       # php-parallel-lint syntax check
composer run wpcs:scan  # PHPCS against phpcs.xml.dist (WordPress + PHPCompatibility)
composer run wpcs:fix   # PHPCBF auto-fix
composer run test       # PHPUnit (unit tests in tests/php/, config in phpunit.xml)
```

`composer run test` is a plain PHPUnit suite — no WordPress bootstrap. `tests/php/stubs.php`
defines the handful of WP functions the settings code touches, so the tests stay on pure-PHP
logic: the block enumerations (a new block must appear in `blocks/`, `aludra_get_default_settings()`
and `aludra_get_available_blocks()` alike, and the suite fails if they drift), settings
sanitization, and the parent/child dependency rules. Anything needing a database or the block
registry would need a real integration suite, which this repo does not have.

### Translations (`languages/`)

The `.mo` and JSON files in `languages/` load without any code: since WordPress 6.7, core registers
each active plugin's `Domain Path` header (`/languages`) as the fallback location, used for PHP,
block.json and script strings alike whenever no translate.wordpress.org language pack is installed.
A language pack, when installed, wins. Do not add `load_plugin_textdomain()` — Plugin Check flags it
(`PluginCheck.CodeAnalysis.DiscouragedFunctions`) and it is not needed — and keep the `Domain Path`
header in `aludra.php`. `aludra-nl_NL.po` is the Dutch translation
(informal "je") and is kept complete. Before each release:

```bash
composer run i18n:update   # regenerate aludra.pot, merge it into aludra-nl_NL.po
# translate new and fuzzy entries in aludra-nl_NL.po
composer run i18n:compile  # aludra-nl_NL.mo + one JSON per built script
```

`i18n:compile` deletes the JSON files `wp i18n make-json` writes for `blocks/*/src/` references:
WordPress only ever loads the `build/` scripts, so only their JSON (named by an md5 of that path)
is read. Rebuild the blocks before compiling, since a changed `build/index.js` keeps its path but
may carry new strings.

### End-to-end / diagnostics

`tests/*.js` are Playwright scripts (root `package.json` provides `@playwright/test`), used mostly for mega-menu positioning/visual diagnostics against a running site. There is no unified `npm test` at the root — run individual scripts with `node` / Playwright as needed.

### Local WordPress environment

Manual/visual testing happens against a local **Trellis** (Roots) VM running **Bedrock** sites, checked out as a sibling repo at `~/code/imagewize.com`. This is the Imagewize maintainer's own setup — other contributors test against whatever local WordPress/Bedrock install they have Aludra installed on; adjust paths and site names accordingly.

- Trellis root: `~/code/imagewize.com/trellis`. The VM is **Lima-based** (not Vagrant) — use `trellis vm shell`, which shells out to `limactl`.
- **`demo.imagewize.com`** (host `demo.imagewize.test`, Bedrock root `~/code/imagewize.com/demo`) is where **Aludra is installed and tested** — a multisite with subsites at `/`, `/spa/`, `/legal/`, `/kafe/`, `/plumbing/`, `/nail-salon/`, `/store/` (all on the **Elayne** theme), plus **`/aviendha/`**, running Aludra's primary target theme **[Aviendha](https://github.com/imagewize/aviendha)** (`imagewize/aviendha` on Packagist; local checkout `~/code/aviendha`). Both Aludra and Aviendha are regular pinned Composer dependencies there (`imagewize/aludra`, `imagewize/aviendha`) installed from Packagist, not symlinked to these working copies. **Do not cut a release to test local changes — sync instead**, using `rsync-package-to-site` from [wp-ops](https://github.com/imagewize/wp-ops), via the `wp-ops` CLI (run `~/code/wp-ops/install.sh` once if `wp-ops` isn't on your PATH yet):

```bash
export SITE_ROOT=~/code/imagewize.com/demo/web/app
wp-ops rsync-package-to-site plugin aludra   ~/code/aludra
wp-ops rsync-package-to-site theme  aviendha ~/code/aviendha
```

It rsyncs a dist-faithful tree (`--delete --delete-excluded`, honouring `.distignore`), so what you test is what ships. A `composer update` on the demo site restores the released code. **Sync before every `npm run validate` run** — the pattern validator reads patterns from the *installed* plugin, not from this repo.

The script lives in wp-ops rather than in each package: its paths are personal configuration, not package code, and a `.sh` file committed to a theme fails WordPress Theme Check outright. Elayne and Nynaeve keep their copies untracked for the same reason; `bin/sync-demo.sh` is gitignored here if you want a local shortcut.
- **`imagewize.com`** (host `imagewize.test`, Bedrock root `~/code/imagewize.com/site`) is the **production content clone** running the Nynaeve theme's blocks (`imagewize/*`/`nynaeve/*`) — Aludra's blocks (and the homepage page pattern) are ported/cloned from this site's Nynaeve-based content. Use it as the layout/content reference when porting real imagewize.com sections into Aludra, not for plugin testing.
- Run one-off commands non-interactively: `trellis vm shell --workdir /srv/www/<site-key>/current -- <command>` (site key from `wordpress_sites.yml`, e.g. `demo.imagewize.com` or `imagewize.com`; VM path is always `/srv/www/<site-key>/current`). Example: `wp post get 6765 --field=post_content`. **`trellis vm shell` does not run the `<command>` string through a shell** — `&&`, `||`, pipes and redirects are passed through literally and fail (e.g. `"echo one && echo two"` errors with `command not found` on the whole literal string). For anything needing real shell chaining, call `limactl shell` directly instead — it accepts the same `--workdir` flag and does honour `bash -c '...'`: `limactl shell --workdir /srv/www/<site-key>/current <instance-name> -- <command>` (instance name from `limactl list`, usually matching the Trellis project's domain, e.g. `imagewize.com`). Flag order is also more forgiving through `limactl shell` directly (`--url=` can come before or after the subcommand); through the `trellis vm shell` wrapper keep `--url=` last, as flags before the subcommand can get swallowed.
- The `wp-2fa` plugin guards wp-admin on these sites and can lock out local logins (stale TOTP secret, clock skew). Safe to `wp plugin deactivate wp-2fa` via the VM shell for local dev; keep it active on staging/production.
- **Syncing plugin/theme files is not enough to test a pattern change.** `wp-ops rsync-package-to-site` updates the files WordPress reads a *pattern* from, but any page already created from that pattern keeps its own copy of the markup in `post_content` — it never re-reads the pattern after insertion. If a demo page predates the pattern edit you're testing (compare `post_modified` to the commit date), the fix's CSS selector may target a class or attribute the live page's stored markup simply doesn't have yet, and the bug will look unfixed even though the code is correct. Check first with `wp post get <id> --field=post_content --url=...`; if it's stale, rebuild it from the current pattern rather than hand-editing markup — `~/code/imagewize.com/demo/scripts/rebuild-demo-subsite.php` (a `wp eval-file` script, maintained in the `imagewize.com` repo, not here) does this for the subsites it already maps and is the fast, repeatable way to do it for one more page: pass the pattern's registered slug to `WP_Block_Patterns_Registry::get_instance()->get_registered( $slug )` and feed `$pattern['content']` straight into `wp_update_post()` for that post ID.

## Architecture

### Block Discovery & Registration

The plugin uses **dynamic block discovery** (aludra.php `init` callback). At runtime:
1. Scans `/blocks` directory during `init` action
2. Looks for `build/block.json` in each subdirectory
3. Skips any block disabled in the `aludra_enabled` option (managed by the admin settings page)
4. Auto-registers each remaining block via `register_block_type()`

Registration is automatic — no `register_block_type()` call per block — but the settings system enumerates every block in four places, and a new block must be added to all of them (see [Adding a New Block](#adding-a-new-block)). Carousel's Slick assets are also skipped when carousel is disabled in settings.

### Block Structure

Each block follows this structure:

```
blocks/[block-name]/
├── src/
│   ├── block.json       # Block metadata (single source of truth)
│   ├── index.js         # Registration entry point
│   ├── edit.js          # React editor component
│   ├── save.jsx/.js     # Frontend output markup
│   ├── view.js          # Frontend interactivity (optional)
│   ├── render.php       # Server-side rendering (optional)
│   ├── editor.scss      # Editor-only styles
│   └── style.scss       # Frontend + editor styles
├── build/               # wp-scripts output (committed for Packagist)
└── package.json         # deps install into the root node_modules (npm workspace)
```

### Parent-Child Block Relationships

**Carousel → Slide Hierarchy:**
- Carousel (aludra/carousel) only allows Slide (aludra/slide) children
- Slide can only exist inside Carousel (enforced via `parent` constraint in block.json)
- Slide uses InnerBlocks to accept any block content

**Carousel Advanced Features:**
- **Toolbar Controls:** Quick-access buttons for Center Mode, Thumbnail Navigation, and Variable Width
- **Thumbnail Navigation:** Synced secondary carousel with image thumbnails (supports 4 positions: below/above/left/right)
- **Center Mode:** Active slide centered with partial view of adjacent slides (peek effect)
- **Variable Width:** Slides can have different widths based on content
- **Lazy Loading:** On-demand or progressive image loading for performance
- **Adaptive Height:** Auto-adjusts carousel height to match active slide
- **Organized Sidebar:** Settings grouped into Layout, Behavior, Navigation, Responsive, Colors, and Advanced panels

**FAQ Tabs → FAQ Tab Answer Hierarchy:**
- `aludra/faq-tab-answer` is constrained to `aludra/faq-tabs` via the `parent` field in block.json
- FAQ Tabs renders vertical tab navigation; each answer child holds a `question` (tab label) and `title` plus content
- Frontend interactivity via `viewScript` (`view.js`)

**Search Overlay Trigger:**
- Standalone `aludra/search-overlay-trigger` block: a search icon that opens a full-screen overlay
- Configurable icon size and overlay/search-bar/close-button colors; frontend behavior via `view.js`

**Mega Menu:**
- Can only be placed inside a `core/navigation` block
- **Template Part-Based Content System:**
  - Uses WordPress Template Parts for mega menu content (no InnerBlocks)
  - Template parts stored in `/parts` directory and registered via `get_block_templates` filter
  - Content edited naturally in Site Editor via template part selection
  - Includes 6 ready-to-use template parts (simple-list, three-column, icon-grid, featured-content, image-links, footer-style)
  - **Requires theme integration:** The Aludra theme must register the 'menu' template part area via `default_wp_template_part_areas` filter for sidebar navigation to appear
- **Layout Modes:**
  - **Dropdown:** Traditional dropdown menu beneath navigation item
  - **Overlay:** Full-screen overlay covering the entire page
- Uses WordPress Interactivity API for frontend state management
- Renders via PHP template (render.php) for dynamic content

### Conditional Asset Loading

Slick Carousel assets are loaded conditionally in the `wp_enqueue_scripts` callback in `aludra.php` (only when carousel is enabled in settings *and* an `aludra/carousel` block is present):
```php
if ( has_block( 'aludra/carousel' ) ) {
  // Only enqueue when carousel block is present on page
}
```

## WordPress Interactivity API (Mega Menu)

The mega-menu block uses the Interactivity API for frontend reactivity. Implementation is based on [Human Made's HM Mega Menu Block](https://github.com/humanmade/hm-mega-menu-block).

**Content System (Theme-Based Template Parts):**
- **Theme-scoped template parts** - Users create template parts in the Site Editor (Appearance → Editor → Patterns → Template Parts)
- Template parts are stored in the database under the active theme's namespace
- The plugin provides **patterns** (not file-based template parts) that users can insert into new template parts
- Users select template parts by slug in the mega menu block settings
- Content is fully editable in the Site Editor's standard template part workflow
- **No plugin-provided template part files** - all content lives in the database

**Required Theme Integration:**
The active theme MUST register the 'menu' template part area via the `default_wp_template_part_areas` filter. The Aludra theme includes this by default. Other themes need to add:

```php
add_filter( 'default_wp_template_part_areas', function( $areas ) {
    $areas[] = array(
        'area'        => 'menu',
        'label'       => __( 'Menus', 'your-theme' ),
        'description' => __( 'Template parts for navigation and mega menu content', 'your-theme' ),
        'icon'        => 'menu',
        'area_tag'    => 'nav',
    );
    return $areas;
} );
```

**Workflow:**
1. User creates a new template part in Site Editor with area "Menus"
2. User inserts a mega menu pattern (from `patterns/mega-menu-*.php`) or builds custom content
3. User saves the template part (e.g., slug: `mega-menu-shop`)
4. User adds Mega Menu block to navigation and selects the template part slug
5. Template part is rendered via `block_template_part( $menuSlug )` with theme scope

**Layout Modes:**
- **Dropdown:** Traditional dropdown positioned beneath navigation item
- **Overlay:** Full-screen overlay covering entire viewport

**Interactivity Structure:**
- `src/view.js` - Defines state, actions, and callbacks via `store()`
- `src/render.php` - Server-side template with data attributes:
  - `data-wp-interactive` - Namespace
  - `data-wp-context` - State management
  - `data-wp-on--click` - Event handlers
  - `data-wp-bind--*` - Attribute bindings

**Features:**
- Click/keyboard navigation
- Outside-click dismissal
- Focus management
- Seamless template part integration

## Block Registration Pattern

All blocks follow this pattern in `src/index.js`:

```javascript
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import Save from './save';

registerBlockType(metadata.name, {
  ...metadata,
  edit: Edit,
  save: Save,
});
```

Metadata from block.json is the single source of truth, with Edit/Save implementations added at registration time.

## Adding a New Block

1. Create `/blocks/newblock/` directory
2. Add standard file structure (see Block Structure above)
3. Create `src/block.json` with block metadata — `"version": "1.0.0"` and a `category` registered in `aludra.php` (`aludra-hero`, `aludra-proof`, `aludra-features`, `aludra-layout`, `aludra-convert` or `aludra-navigation`)
4. Implement `src/index.js`, `src/edit.js`, `src/save.jsx`
5. Add `package.json` with build scripts (copy from existing blocks)
6. Run `npm install` from the repo root (the new block joins the workspace via `blocks/*`), then `npm run build --workspace=blocks/newblock`, and commit the generated `build/` — discovery only registers a block that has `build/block.json`
7. Add the block's slug to the settings enumerations:
   - `aludra_get_default_settings()` in `includes/admin/settings-page.php`
   - `aludra_get_available_blocks()` in the same file — `label`, `description`, `category`, and `parent` for a child block
   - Both `get_option( 'aludra_enabled', array( … ) )` fallback lists in `aludra.php` — the `init` registration callback and the `wp_enqueue_scripts` Slick callback
   - `aludra_get_block_glyph()` in `includes/admin/settings-page.php` — the settings-screen icon (without one the block shows a generic square)
8. Run `composer run test` — `SettingsTest` fails if a discovered block is missing from the defaults, or the available blocks and defaults disagree. It does not check the `aludra.php` fallback lists or the glyph, so check those by hand

For a child block, also set `parent` in `block.json`. The settings dependency comes from `parent` in `aludra_get_available_blocks()`; keep the two in step. The full review checklist for blocks is in `.agents/code-review.md`.

## Theme Integration Requirements

### Mega Menu Template Parts

**CRITICAL:** The mega menu block requires the active theme to register the 'menu' template part area. The Aludra theme includes this by default. Other themes must add it via `functions.php`:

```php
add_filter( 'default_wp_template_part_areas', function( $areas ) {
    $areas[] = array(
        'area'        => 'menu',
        'area_tag'    => 'div',
        'label'       => __( 'Menu', 'your-theme' ),
        'description' => __( 'Template part area for mega menus', 'your-theme' ),
        'icon'        => 'navigation',
    );
    return $areas;
});
```

**Without theme registration:**
- Template parts won't appear in the Site Editor's Patterns → Template Parts section
- Users cannot create or edit mega menu template parts
- The mega menu block will have no template parts to select

**The Aludra theme implementation:** See `~/code/imagewize.com/demo/web/app/themes/aludra` - includes menu and sidebar template part areas.

## Key Files

- `aludra.php` - Main plugin file: block discovery/gating, conditional Slick assets, `menu` template-part area registration, mega-menu + carousel pattern registration, SVG/WebP upload support
- `includes/admin/settings-page.php` - Admin settings page (Settings → Aludra) that writes the `aludra_enabled` option
- `patterns/mega-menu-*.php` - Mega menu patterns (registered as patterns for `core/template-part/menu`, used to create template parts)
- `blocks/*/src/block.json` - Block metadata and configuration (single source of truth)
- `blocks/*/src/edit.js` - Block editor interface
- `blocks/*/src/save.jsx` - Block frontend output
- `blocks/*/src/view.js` - Frontend interactivity (mega-menu, faq-tabs, search-overlay-trigger)
- `blocks/carousel/slick/` - Third-party Slick Carousel library (vendored)
- `blocks/mega-menu/README.md` - Mega menu usage and integration guide
- `composer.json` / `phpcs.xml.dist` - PHP lint/test tooling and coding standards config
- `AGENTS.md` - Contributor-facing repo guidelines (build/lint/PR conventions)

## Where docs and design mockups live

**`docs/` here is public reference only** — what ships, written for GitHub readers: `blocks.md`,
`patterns.md`, `themes.md`, `credits.md`, linked from a deliberately short `README.md`. Update it
with the change that makes it stale. It is excluded from the release zip (`.distignore`) and from
Composer archives (`.gitattributes` `export-ignore`); WordPress.org users get `readme.txt`.

**Planning is not in this repo.** Planning documents, roadmaps, block/palette/font contracts and HTML
design mockups belong in the `imagewize/imagewize.com` repo, under `docs/aludra/` and
`designs/aludra/` — the same per-project layout Aviendha, Elayne and Nynaeve use. Never add a
`designs/` directory here, and never put unshipped plans in `docs/`.

**That repo is private, and access is limited to the Imagewize team.** Contributors outside the
team cannot read it, so nothing here — no code comment, no README, no issue reply — should treat a
document there as something a reader can go and open. Anything an outside contributor genuinely
needs must live in this repo, in `readme.txt`, `CHANGELOG.md` or a code comment. Team members
clone `imagewize.com` alongside this repo and read the documents locally; the paths above are
relative to that clone.

Two reasons, beyond consistency: this repo is public and distributable, so mockups carrying client
names and roadmaps of unshipped work do not belong in it; and a second copy of a design file drifts
from the first (every file in the old `designs/aviendha/` was already duplicated in both repos
before this rule).

Durable rationale for a change belongs in the commit message and in code comments, not in a
document — that is what makes the split cost nothing. `.distignore` and `.gitattributes` carry a
`designs/` entry as a guard, so a stray file never reaches a release zip.

## Pattern Development Guidelines

### The three kinds of pattern file

`patterns/` holds three families, all registered by `aludra.php` from their own
file headers — `Title`, `Slug`, `Categories`, `Description`, and optionally
`Block Types`. A new file needs no change to `aludra.php` to land in the right
place; get the header right and the loader does the rest.

- **`section-*.php`** — one page band each (hero, stat rail, pricing, FAQ …),
  pre-filled with plausible copy and the right style variation. `Categories` is
  one of `aludra-hero`, `aludra-proof`, `aludra-features`, `aludra-layout`,
  `aludra-convert`, mirroring the block categories. **Never give a section
  pattern a `Block Types` header** — `core/post-content` would put it in the
  Site Editor's "choose a pattern" picker for a new page, which is reserved for
  whole-page layouts.
- **`page-*.php`** — a complete page. `Categories: aludra-pages` plus
  `Block Types: core/post-content`.
- **`mega-menu-*.php`** — menu template-part content, registered by a separate
  loader against `core/template-part/menu`.

`patterns-dev/` is a fourth folder, not shipped: one example per block and per
style variation that no `patterns/` file shows, registered under `aludra-dev`
only when `aludra_dev_patterns_enabled()` says so (a Git checkout on a `local` or
`development` site, or `ALUDRA_DEV_PATTERNS` true). When a block or variation
gets its first real pattern in `patterns/`, delete its `patterns-dev/` example.
Validate the folder with `npm run validate:dev`.

### Block catalog

`docs/catalog.md` and `docs/catalog.json` are generated by `npm run catalog`
(`bin/build-catalog.mjs`) from the blocks and both pattern folders. Regenerate
them in the same commit as any change to a block's `block.json`, styles or
template, or to a pattern; `npm run catalog:check` exits 1 when they are stale.
Never edit them by hand.

New section patterns are cheapest to author by extracting a top-level block
from an existing page pattern verbatim — that markup has already passed the
validator, so it round-trips unchanged.

### Validate Patterns Before Opening a PR (Required)

**Any PR that touches `patterns/` must pass the pattern validator.** It round-trips
each pattern through the real block editor on the demo subsite and diffs what went
in against what the editor serialized back, which is the only reliable way to catch
block-validation mismatches — they do not show up in a frontend screenshot, only in
the editor console, so a pattern can look perfect and still be broken for editors.

```bash
npm run validate              # all patterns in patterns/
npm run validate:file patterns/page-homepage.php   # one pattern
```

Each pattern takes ~60s (real editor, real login), so a full run is a few minutes.

**Login rejected ("The password you entered for the username admin is incorrect").**
Sentinel logs in as `admin` with the `admin_password` from the Trellis vault. When the
demo database has been pulled from production, `admin` has production's password and
the vault no longer matches. Don't change `admin`'s password and don't touch the vault.
Use a temporary administrator for the run and delete it afterwards (the usernames
allow only lowercase letters and digits; pass each `wp` argument separately to
`trellis vm shell`, not as one quoted string):

```bash
cd ~/code/imagewize.com/trellis
trellis vm shell --workdir /srv/www/demo.imagewize.com/current -- wp user create sentineltmp sentineltmp@example.com --role=administrator --user_pass=<random> --url=demo.imagewize.test/aviendha/
trellis vm shell --workdir /srv/www/demo.imagewize.com/current -- wp super-admin add sentineltmp
cd ~/code/aludra
npm run validate -- --user=sentineltmp --pass=<random>
cd ~/code/imagewize.com/trellis
trellis vm shell --workdir /srv/www/demo.imagewize.com/current -- wp user delete sentineltmp --network --yes
```

Make the temporary user a super admin (`wp super-admin add`). Sentinel saves the post, and
on multisite only super admins have `unfiltered_html`. For anyone else WordPress runs kses
over block attributes on save, so a pattern that keeps markup in an attribute (such as
`aludra/svg`'s `svg`) fails with that attribute emptied, a false failure. Deleting the user
also removes the grant.

**Two kinds of failure, and only one of them takes the `savedContent` fix.**
Read the log's error entries before reaching for it:

- **A content mismatch** (no `block_validation` errors) — what went in and what
  came back differ, but every block parsed cleanly. Take `savedContent`.
- **A `block_validation` error** — the editor could not match the markup to the
  block's `save()` output. **`savedContent` is useless here, and actively
  dangerous.** WordPress preserves an invalid block's original HTML verbatim, so
  `savedContent` hands back the *same broken markup* you fed it. Applying it
  produces a pattern that round-trips green on the next run while still being
  broken for every editor that opens it — the exact failure the validator exists
  to catch. Fix these against the block's real `save()` output instead: the error
  message spells out the expected value, in the form `Expected attribute
  <name> of value <expected>, saw <actual>` (the log renders these as `%s`
  placeholders followed by the three values). Correct the markup to match, then
  re-validate.

**Fixing a content mismatch:** don't hand-edit markup to chase the diff — the
editor's own serialization is authoritative. Each run writes
`sentinel-<timestamp>.log.json` containing `results[].savedContent`, which is
exactly what the editor produced, already formatted the way WordPress formats
patterns. Replace the pattern body (everything after the closing `?>`) with it:

```python
import json, glob
d = json.load(open(sorted(glob.glob('sentinel-*.log.json'))[-1]))
saved = d['results'][0]['savedContent']          # index of the failing pattern
p = 'patterns/page-homepage.php'
header = '\n'.join(open(p).read().split('\n')[:13])   # through the closing ?>
open(p, 'w').write(header + '\n' + saved.rstrip('\n') + '\n')
```

Check `savedContent` for baked-in absolute URLs or attachment IDs before using it —
it comes from a live site. Then re-run the validator to confirm.

Common causes of a *mismatch*, all of which this fixes at once:

- **Attributes with `"source": "html"`** (typical for `RichText`) must **not** also
  appear in the block comment — they're parsed back out of the markup, so the editor
  strips them from the comment and the round-trip differs.
- **Attributes equal to their `block.json` default** are omitted by the editor.
- **Class order** is normalized (e.g. `alignfull is-style-night`, not the reverse).
- **Deprecated attribute forms** get migrated (e.g. a paragraph's `"align":"center"`
  becomes `"style":{"typography":{"textAlign":"center"}}`; `"width":26` becomes
  `"width":"26px"`).

Common causes of a *`block_validation` error*, which the above will not fix:

- **A missing `wp-block-<namespace>-<block>` wrapper class.** `useBlockProps.save()`
  adds it automatically from the block name, so markup that was hand-authored (or
  copied from a page whose content was inserted programmatically rather than
  through the editor) will be missing it while the block's own `save()` emits it.
  The class sits *before* any `className` the save function passes, e.g.
  `class="wp-block-aludra-comparison-cell comparison-cell"`.
- **A missing support-generated class**, most often `has-custom-font-size` on a
  `core/button` whose `style.typography.fontSize` is set (as opposed to a preset
  `fontSize` slug).

**Extracting markup from a live page is not proof it is valid.** Content that was
inserted with `wp post create`, WP-CLI, or an import has never been through the
editor's `save()`, so it can be invalid from the day it was written and stay that
way — the frontend renders an invalid block's stored HTML unchanged, so nothing
looks wrong until someone opens the page in the editor. Run any extracted markup
through the validator before assuming it is a safe starting point.

### Direct-File-Access Guard

**Required:** Every pattern PHP file in `patterns/` must start with a direct-access guard, immediately after the header doc-block and before the closing `?>`:

```php
<?php
/**
 * Title: ...
 * Slug: ...
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!-- wp:... pattern markup ... -->
```

Pattern files ship in the distribution (they are `include`d at runtime to capture their markup — see `aludra.php`), so Plugin Check scans them and flags any without this guard (`missing_direct_file_access_protection`). They cannot be excluded via `.distignore` because the plugin needs them at runtime. The guard is a no-op on the normal `include` path (ABSPATH is always defined) and does not affect `get_file_data()` header parsing. Apply this to page patterns too, not just mega-menu patterns.

### Separator Blocks in Patterns

**Important:** When adding separator blocks to patterns, use the WordPress 6.7+ compatible format to avoid block validation errors:

✅ **Correct format:**
```html
<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->
```

❌ **Avoid (causes validation errors):**
```html
<!-- wp:separator {"className":"is-style-wide","style":{"color":{"background":"var:preset|color|secondary"}}} -->
<hr class="wp-block-separator has-background is-style-wide" style="background-color:var(--wp--preset--color--secondary);opacity:0.2"/>
<!-- /wp:separator -->
```

The older format with inline `opacity` styles and custom background colors is incompatible with WordPress 6.7+ and will cause block validation errors. Use the simplified format which inherits theme colors automatically.

## Development Notes

- Blocks share one root `node_modules` (npm workspaces). Keep `@wordpress/*` version ranges identical across blocks — a block that pins a different major gets its own nested copy and loses the saving. `overrides` only take effect in the root `package.json`, so put them there, never in a block's
- Block names use namespace/blockname format (aludra/carousel, aludra/mega-menu)
- Attributes in block.json define all user-customizable data
- InnerBlocks pattern used for nested content (carousel/slide relationship)
- wp-scripts handles Webpack, Babel, and all build tooling
- **Important:** `build/` directories are committed to Git for Packagist distribution so users get working blocks without needing to run build commands

## Git Commit Guidelines

**IMPORTANT:** Never mention AI tools (Claude, ChatGPT, etc.) in commit messages. Commit messages should be professional and focus on the changes made, not the tools used to make them.

**Never add authorship or attribution trailers/footers referencing Claude or any AI tool.** Specifically, commits (and PR bodies) must NOT contain:
- `Co-Authored-By: Claude ...` (or any AI co-author trailer)
- "Generated with Claude Code" / "Made with Claude" / "🤖 Generated with ..." footers
- Any similar line crediting an AI assistant

This overrides any default footer/trailer behavior — omit these lines entirely.

**Keep commit messages concise:**
- Use short, descriptive titles (50 characters or less when possible)
- Add details in the body only when necessary
- Avoid overly verbose explanations

**Good commit messages:**
- "Fix carousel block initialization on frontend"
- "Add ABSPATH security check to mega-menu render.php"
- "Update text domain consistency across all blocks"
- "Add carousel block patterns"
- "Update carousel CSS for new features"

**Bad commit messages:**
- "Fix authentication bug (with help from Claude)" ❌
- "Claude helped me refactor the carousel code" ❌
- "Co-Authored-By: Claude Sonnet 4.5" ❌
- Overly long messages with unnecessary details ❌

### Tagging and the GitHub release

Once the version bump is on `main`, tag it and release from the tag. **The release title is the tag**
(`v2.46.0`), never "Release 2.46.0" or "Aludra 2.46.0":

```bash
git switch main && git pull --ff-only
git tag vX.Y.Z && git push origin vX.Y.Z
gh release create vX.Y.Z --verify-tag --title vX.Y.Z --generate-notes
```

`--generate-notes` fills the release page with the merged pull requests since the last tag, so give every PR a clear title. Publishing runs `create-release.yml`, which attaches `aludra.zip`. Never move or delete a published tag.

## Releasing to WordPress.org

WordPress.org releases are committed to SVN from your machine with
[svn-wporg-deploy](https://github.com/imagewize/svn-wporg-deploy) (`~/code/svn-wporg-deploy`), which
replaced `bin/prepare-svn.sh`. After the version bump is merged and `v<version>` is tagged (the GitHub
release attaches `aludra.zip` via `create-release.yml`):

```bash
cd ~/code/aludra && git fetch --tags
~/code/svn-wporg-deploy/bin/svn-wporg-deploy --dry-run   # stage and review in ~/code/aludra-svn
~/code/svn-wporg-deploy/bin/svn-wporg-deploy             # same, then confirm the "Release <version>" commit
```

It builds `trunk/` from the tag with the same `zip -x@.distignore` filter as the release zip, syncs
`.wordpress-org/` to SVN `assets/`, copies `trunk/` to `tags/<version>/`, and refuses to run if the
`Version:` header, `ALUDRA_VERSION` and `Stable tag:` disagree or the version is already in SVN. There
is no CI deploy, so no SVN credentials are stored on GitHub. WordPress.org can take a while to list a
new version.

## Version Management

When updating the plugin version, you must update **three files** in sync:

1. **[CHANGELOG.md](CHANGELOG.md)** - Add new version section with changes
2. **[readme.txt](readme.txt)** - Update `Stable tag` header and add changelog entry
3. **[aludra.php](aludra.php)** - Update `Version` in plugin header and `ALUDRA_VERSION` constant

**Example workflow for version 2.2.3:**

```markdown
# CHANGELOG.md
## [2.2.3] - 2026-01-16
### Fixed
- Description of fix
```

```
# readme.txt (line 7)
Stable tag: 2.2.3

# readme.txt (changelog section)
= 2.2.3 =
* Description of fix
```

```php
// aludra.php (line 6)
* Version: 2.2.3

// aludra.php (line 26)
define( 'ALUDRA_VERSION', '2.2.3' );
```

**All three files must be updated together** to maintain version consistency across the plugin.

### Bump the block's own version too

Every block carries its own `version` in `block.json`, independent of the plugin version. **When
you change a block's markup, styles, or attributes, bump that block's `version` as well** — patch
for a style or rendering fix, minor for a new attribute or style variation.

It has to be bumped in **both** copies, or the two disagree:

```
blocks/<block>/src/block.json     # source of truth — edit this
blocks/<block>/build/block.json   # committed build output — regenerated by npm run build
```

`npm run build` copies `src/block.json` to `build/`, so building after the edit keeps them in
step; if you hand-edit, edit both. `register_block_type()` reads the **build** copy, and WordPress
uses that `version` to cache-bust the block's enqueued script and style — a style fix shipped
without the bump can keep serving the old CSS from a browser or CDN cache.
