# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.49.0] - 2026-12-27

### Changed
- **Themes can restyle 17 blocks with fewer or no `!important`** (#103). The blocks are `about`, `cta-banner`, `faq-tabs`, `feature-cards`, `feature-list-grid`, `hero-banner`, `hero-photo`, `hero-split`, `icon-grid`, `photo-grid`, `pricing-tiers`, `review-profiles`, `service-blocks`, `service-intro`, `services-block`, `testimonial-grid` and `trust-bar`. A theme rule with higher specificity now wins.
  - Kept where it has to beat inline styles, preset classes or editor styles: the stacked hero search and the `cta-columns` sizes on phones, and the `hero-banner` and `hero-photo` image rules in the editor.
  - A colour, size or spacing picked in the editor on an inner block now applies where the block's `!important` used to override it.
  - A theme that already overrides these blocks with `!important` keeps working.
  - `carousel` and `mega-menu` are unchanged.

## [2.48.3] - 2026-12-26

### Fixed
- **Five more blocks did not look the same in the editor as on the site.** The site itself does not change.
  - `about`: extra space above the first paragraph and the list, 27px in total. This was also the 27px in `spine-section` when it holds an About block.
  - `contact-section`: two columns on phones and tablets instead of one, and white text where the site uses the muted and accent colours. Its editor stylesheet repeated the front-end rules without the responsive ones, so it is removed.
  - `cta-columns`: up to 64px too tall, with extra space at the sides. Its editor stylesheet is removed too.
  - `feature-list-grid`: the cards ignored the maximum width, and were too narrow on phones.
  - `hero-banner`: the button arrow, the background glow and the lead's colour were missing, and the buttons did not stack on phones.
- Block versions: about 1.0.2, contact-section 1.1.2, cta-columns 1.1.1, feature-list-grid 1.0.2, hero-banner 1.0.4.

## [2.48.2] - 2026-12-26

### Fixed
- **Six more blocks did not show the layout of the front end in the editor**, for the same reason as in 2.48.1: the two wrapper divs of `<InnerBlocks>`. `aludra/comparison-row` stacked its four cells in the first column, `aludra/testimonial-grid` stacked its cards, and `aludra/hero-split` put the media under the text. In `aludra/spine-section`, `aludra/icon-grid` and `aludra/service-blocks` the `parent > child` rules did not match, which changed widths and spacing. All six now use `useInnerBlocksProps`. The saved markup does not change.
- `aludra/hero-split` and `aludra/service-blocks`: the editor stylesheet no longer sets its own padding, which differed from the front end (for Service Blocks, on phones).
- **Eight blocks had their own padding in the editor**, mostly the phone values, so they were shorter than on the site or indented on phones: `about`, `contact-section`, `cta-banner`, `hero-banner`, `photo-grid`, `review-profiles`, `services-block` and `stat-rail`. The front-end stylesheet already loads in the editor, so that padding is gone. Six of them no longer have an editor stylesheet. `cta-banner` and `photo-grid` also use `useInnerBlocksProps` now, because the wrapper divs added a gap above the title.
- Block versions: comparison-row 1.0.1, testimonial-grid 1.0.2, hero-split 1.3.1, spine-section 1.0.5, icon-grid 1.0.1, service-blocks 1.1.1, about 1.0.1, contact-section 1.1.1, cta-banner 1.1.2, hero-banner 1.0.3, photo-grid 1.0.1, review-profiles 1.0.2, services-block 1.0.2, stat-rail 1.1.1.

## [2.48.1] - 2026-12-26

### Fixed
- **`aludra/hero-photo` and `aludra/split-section`: the editor did not show the layout of the front end.** `<InnerBlocks>` puts two wrapper divs around its blocks in the editor. The hero's photo filled the inner wrapper, so it was small and behind the text, and the split section's grid held one child, so its panes were stacked. Both now use `useInnerBlocksProps`, which adds no wrappers. The saved markup and the front end do not change. Block versions 1.1.1 and 1.0.3.
- `aludra/hero-photo`: the photo keeps its `object-position` crop in the editor, which writes `height: auto` on the image.

## [2.48.0] - 2026-12-26

### Added
- **`aludra/hero-photo`: no overlay, for light photos.** The overlay option gains **None**: the photo stays as it is and the text and outline button take the theme's `contrast` colour. Until now even the light overlay darkened the photo, and the text was always light.
- **`aludra/hero-photo`: text below the photo on small screens.** A new **Text below the photo** switch (`stackOnMobile`, off by default) shows the whole photo first and the text under it on the page background, up to 1023px. Above that the text stays over the photo. It works with every overlay and style.
- **`aludra/hero-photo`: Middle left style**, with the text at mid-height in a narrower column beside the subject.
- Existing heroes keep their markup and their look. Dev example `patterns-dev/hero-photo-stacked.php`. Block version 1.1.0.

## [2.47.1] - 2026-12-24

### Fixed
- **`aludra/product-gallery`: the thumbnail row made the page scroll sideways on phones.** The thumbnails had a fixed 4.5rem width in a row that could not wrap, so five of them were wider than a 390px screen. They now shrink to 3.5rem to stay on one row and wrap when there are more. Wider screens look the same. Block version 1.0.1.

## [2.47.0] - 2026-12-24

### Added
- **Quick View** (WooCommerce): **Select options** on a product card opens a panel to choose a variation and add it to the cart without leaving the page. It shows color swatches from WooCommerce's attribute colors, follows the chosen variation's photo and price, strikes through sold-out combinations, and starts with the color picked on the card when a theme's swatches carry `data-attribute` and `value`. The button stays a link, so it opens the product page without JavaScript, on a modified click, or when the request fails. Filters: `aludra_quick_view_supports`, `aludra_quick_view_variation_limit`.
- **Live Search** (WooCommerce): a Search block that is limited to products and shows only a button now opens a panel with matching products while typing, and the main categories before that. Enter goes to the normal results page. Filter: `aludra_live_search_query`.
- **Cart Suggestions** (WooCommerce): the mini cart suggests products to add, from the cart's cross-sells, then the same categories and tags, then best sellers. Nothing is requested until the visitor reaches for the cart. Filters: `aludra_cart_suggestions`, `aludra_cart_suggestions_limit`.
- These are features, not blocks, so there is nothing to place. They are on by default for Winespring and its child themes, and can be switched per theme under **Settings → Aludra → Store**. Themes can round the panels with `--aludra-dialog-radius`.

## [2.46.0] - 2026-12-11

### Added
- **`aludra/product-gallery`** (WooCommerce): the product's featured and gallery images as a slider with Prev / Next text controls, a `1 / 3` counter and optional thumbnails, or as a two-column grid of every image (a `layout` attribute, plus `showThumbnails`). The slider is a scroll-snap track, so it swipes and scrolls from the keyboard without JavaScript; `view.js` only wires the buttons and keeps the counter and active thumbnail in step. A product with one image renders plain, with no controls; one with none shows WooCommerce's placeholder. Use it in place of `woocommerce/product-image-gallery` in a single-product template. Block version 1.0.0.

### Fixed
- **`aludra/sticky-add-to-cart` was missing on custom product templates.** The Block Hooks entry matched the template slug exactly (`single-product`), so a product assigned to any other template under Product → Template (Winespring's `single-product-wide-gallery`, for instance) lost the bar. A hooked `wp_template` now also matches its `single-product-*` variants, which covers theme-provided custom templates and WordPress's per-product `single-product-{post_name}` templates. Template parts still match exactly, so the free shipping bar is unchanged. The existing guards still apply: a template that already contains the block is skipped and the header copy is dropped, so each page gets one bar. New `aludra_store_block_hook_template_matches()`, with tests.
- **`aludra/sticky-add-to-cart`: the bar showed while the add to cart form was still on screen.** Two causes. WordPress 7 drops boolean values passed to `get_block_wrapper_attributes()`, so `'hidden' => true` never reached the markup and the bar rendered visible before any script ran; it is now `'hidden' => 'hidden'`. And `view.js` read only the first entry of each IntersectionObserver batch, but WooCommerce re-renders the form while hydrating and the batch can hold a stale entry for it, so the bar sometimes stayed visible until the form crossed the viewport edge; it now reads the last entry. Block version 1.0.1.

## [2.45.0] - 2026-12-04

### Added
- **`aludra/hero-photo`**: a full-bleed photo hero, a section type no block covered before (`hero-split` puts the image beside the text and `hero-banner` has none). The photo is the first inner block, a regular `core/image` with the `hero-photo__image` class, stretched behind the content with `object-fit: cover`, so alt text, `srcset` and the media library work as usual. The overlay is light, medium or strong (an `overlay` attribute, saved as a `hero-photo--overlay-*` class) and tinted with the theme's `main` colour. The default style sets the text bottom left over a gradient; the Centered style centres it over a flat tint. New section pattern **Section: Hero Photo** (`section-hero-photo.php`). Block version 1.0.0.
- **`aludra/svg`** (Inline SVG): prints an inline SVG illustration from a file in the active theme (`file`) or from pasted markup (`svg`). Since WordPress 7.1 a Custom HTML block in a pattern loses its content in the editor, so inline SVG had no block that survived a pattern (#87). The block is dynamic: `render.php` sanitises the markup on every render with an SVG-only `wp_kses` allowlist (`aludra_svg_allowed_html`, filterable), after removing `script`, `style` and `foreignObject` elements with their contents. A theme file must be a `.svg` path inside the child or parent theme. With a `label` the SVG gets `role="img"` and that accessible name; without one it is `aria-hidden`. Pasted markup is kept only for users with `unfiltered_html`: WordPress strips HTML from block attributes on save for everyone else, so themes and patterns should name a file. Dev example `patterns-dev/svg.php`. Block version 1.0.0.
- **Development reference patterns** in `patterns-dev/`: an example for every block and style variation no shipped pattern shows (`aludra/photo-grid`, `aludra/instagram-embed`, `aludra/free-shipping-bar`, `aludra/sticky-add-to-cart`, the Canvas style of `aludra/hero-banner` and the Light style of `aludra/cta-banner`, `aludra/stat-rail` and `aludra/contact-section`). The folder is left out of the release zip and Composer archives. In a Git checkout its patterns are registered under **Aludra: Dev Examples** on a `local` or `development` site, or when `ALUDRA_DEV_PATTERNS` is `true`. Validate them with `npm run validate:dev`.
- **Block catalog** (`docs/catalog.md`, `docs/catalog.json`), generated by `npm run catalog` from each block's `block.json`, source and styles and from both pattern folders: category, style variations, the background colour each block starts on, its BEM parts and inner blocks, the colour slugs it reads, and every pattern that shows it. `npm run catalog:check` fails when it is stale. Written for choosing a block per section of a design, by hand or by a coding agent.

## [2.44.0] - 2026-11-26

### Added
- **Abilities for coding agents.** Five Abilities API abilities (`aludra/list-patterns`, `aludra/get-pattern`, `aludra/list-blocks`, `aludra/compose-page`, `aludra/check-page`) let an agent such as Claude Code, Codex or Mistral Vibe build a page from Aludra patterns over the REST API with an application password. `compose-page` assembles the page from registered pattern markup and swaps only exact text runs, link targets, the style variation and the section colour scheme, so the result opens in the editor without block-validation errors. New pages are drafts by default. Layout attributes are never listed or replaced as text: colours, widths, alignment, units, positions, ratios, style and class names, icon and service names, and CSS lengths or hex values. Stat values such as `-71%` stay replaceable. See `docs/agents.md`. Disable with the `aludra_abilities_enabled` filter.

### Changed
- Confirmed compatibility with WordPress 7.2 (tested on 7.2 RC3). `Tested up to` is now 7.2.

### Fixed
- **`aludra/free-shipping-bar`**: the Inspector panel crashed in the block editor ("Element type is invalid") because the block imported `NumberControl` from `@wordpress/components`, which is not a stable export (only `__experimentalNumberControl` exists). The threshold override is now a number `TextControl`. Found while testing against WordPress 7.2 RC3. Block version 1.0.1.
- **`aludra/feature-cards`, `aludra/review-profiles`, `aludra/services-block`**: the default template images gave `width`/`height` as numbers (`28`, `95`, `26`). That saves, but core stores it as `"width":95` and renders `width:95px`, so the block failed validation the next time the editor opened it (13 invalid image blocks after save and reload). They are now CSS strings (`'28px'`). Block versions 1.0.1.

### Tests
- `tests/php/BlockSourceTest.php` reads the block sources and fails on the two patterns above: a template `core/image` with numeric `width`/`height`, and a bare import of a component that `@wordpress/components` exports only as `__experimental*`. Neither is caught by the build, lint or the pattern validator.

## [2.43.0] - 2026-11-13

### Added
- **Section colours.** A **Section colours** panel in the Styles tab of `core/group` and the section-level Aludra blocks (spine section, split section, about, services, feature cards and lists, icon grid, CTA columns, pricing, comparison table, FAQ, trust bar, reviews, testimonials, photo grid, Instagram embed) sets one of four schemes: **Page** (none), **Tint** (page and tint colours swap places), **Invert** (the page's `main` colour as ground, its `base` as text) and **Brand** (`primary` as ground). A scheme is one `is-aludra-scheme-*` class in the block's `className`; `assets/css/section-schemes.css` redefines the palette's custom properties inside that element, so every nested block, core's `has-*-color` classes and the theme's button and link colours follow without per-block CSS. The page's own palette is copied to `--aludra-o-*` on `body` first, so schemes can nest and always derive from the page, which keeps them correct on dark style variations such as Aviendha's Twilight, and on themes whose colours come from `includes/palette.php`. Because it is a class rather than a block style, it combines with a block's own styles (Cards / Spec sheet …). Blocks with their own Dark/Light styles (stat rail, CTA banner, contact section, both heroes) are not offered a scheme and keep the page's palette inside one. No `save()` output changes, so existing content and patterns are unaffected.

- **Header and footer patterns.** Five template-part patterns, offered under **Replace** when a header or footer is selected in the Site Editor, in any block theme: *Header: Mega Menu* (navigation with a full-width mega menu item, CTA button hidden on phones), *Header: Search and Social* (dark, Invert scheme; social icons hidden on phones and tablets, Search Overlay Trigger kept), *Header: Store* (offer bar, account and mini cart; registered only with WooCommerce), *Footer: Link Columns* (dark, four headed link columns) and *Footer: Call to Action* (CTA Banner above a compact footer). Per-device hiding uses core's `metadata.blockVisibility.viewport`, so it adds no CSS or script of Aludra's own. `aludra.php` registers `patterns/header-*.php` and `patterns/footer-*.php`; `header-woo-*` files join the WooCommerce-gated patterns.

### Changed
- **Requires WordPress 7.0.** Per-device block visibility arrived in 7.0, and the header patterns rely on it: on 6.9 the setting is ignored and both the hidden and the shown variant render.

### Fixed
- **`aludra/cta-banner`**: the button could disappear into the band. It was `primary-alt` on a `primary` band, which only reads where `primary-alt` is a clearly different shade; on Elayne's Store variation it is `#0A0A0A` on `#1A1A1A` (1.1:1), and the `main` hover matched the band exactly. The button is now the band inverted (the band's text colour as fill, its colour as label), so it contrasts with the band as much as the band's own text does: 16.8:1 on Elayne Store and 7.5:1 on Aviendha in the Dark style, and higher in Light. A button colour picked in the editor is no longer overridden. On Aviendha the button changes from dark crimson to cream with crimson text. Block version 1.1.1.
- **`aludra/mega-menu`**: a dropdown panel had no height limit above the 768px mobile breakpoint, so a tall template part ran past the bottom of a tablet or short laptop screen — and a full-width panel is `position: fixed`, so that part could not be reached at all. The panel is now capped at the space below it and scrolls inside itself. A non-full-width panel that would run past a screen edge (a wide panel anchored left or right) is moved back inside with `translate`. Re-measured on resize. Block version 0.1.4.
- **`aludra/pricing-tiers`** (Spec sheet style): in a narrow column the featured tier's name broke mid-word ("Busin / ess") next to its "Most popular" flag, because the heading's flex row could not wrap and the name was the item that gave way. The row now wraps, so the flag drops below the name instead. Block version 1.0.2.

## [2.42.2] - 2026-11-12

### Fixed
- **GitHub release zip now has a top-level `aludra/` folder.** The release workflow zipped the repo root,
  so `aludra.zip` on GitHub was flat (files at the top level). WordPress 7.1.4 unpacks an uploaded zip
  into a working directory named `<zip name>-<16 random characters>`, and with a flat zip that directory
  becomes the plugin folder, so an upload under Plugins > Add New installed Aludra as `aludra-<random>`
  and offered no "Replace current with uploaded" for an existing `aludra` folder. `create-release.yml`
  now wraps the same file set (same `.distignore`) in `aludra/`. The WordPress.org package is built
  separately by svn-wporg-deploy and was not affected; no plugin code changes.

## [2.42.1] - 2026-11-11

The `v2.42.0` tag was published without the version bump, so its plugin header still reads 2.41.0. 2.42.1 is the same code with the version set; WordPress.org goes from 2.41.0 straight to 2.42.1.

### Added
- Aludra's blocks and patterns now follow the colours of themes that do not use Aviendha's palette. They name colours such as `primary`, `main`, `tertiary` and `border-light`; on a theme without them (Twenty Twenty-Five names its colours `base`, `contrast` and `accent-1` to `accent-6`), the block stylesheets fell back to hardcoded Aviendha colours and the pattern colour classes had no CSS at all. For each such colour the theme does not define, `includes/palette.php` now defines the variable and its `has-*-color`, `-background-color` and `-border-color` classes from the theme's own palette: the brand colour is the first saturated colour that the page background colour reads on as text (on Twenty Twenty-Five, the purple `accent-3`, skipping the yellow and pink accents; on its dark style variations, a light accent with dark text on it), and tints, borders and muted text are `color-mix()` blends of the theme's base and contrast colours. Colours a theme defines are never touched, and nothing is printed for themes that define them all, such as Aviendha. The `aludra_palette_fallbacks` filter changes or removes the map.
- Settings → Aludra → Start: a **Brand colour** section. On a theme without its own `primary` colour it lists the theme's palette, marks colours with low contrast against the background, and lets an administrator replace the automatic brand colour. The choice is a palette slug, saved per theme in the new `aludra_brand_color` option, so it follows the theme's style variations; a slug the palette no longer has falls back to automatic. On a theme that defines `primary`, the section says the theme's own colour is used.
- **`aludra/carousel`:** spacing support. Top and bottom margin, and **Block spacing** for the gap between slides, on both engines: the rail's grid gap, Slick's per-slide padding (half the gap each side) and the editor's slide row. Core writes `blockGap` only for blocks with layout support, so the carousel publishes the value as the `--aludra-carousel-gap` custom property itself (`src/gap.js`). Left and right margin are not offered, because the rail's negative inline margin is what lets it bleed to the edge. Carousels without a gap set save exactly as before, so no deprecation is needed. Block version 1.3.0.

### Changed
- The 16 buttons with a `primary` background in the homepage, landing, pricing and service page layouts and the pricing and split sections now use `base` text instead of `white`, the pairing `aludra/cta-banner` already used. On a light theme the two are near-identical; on a dark style variation, where `primary` turns light and `base` dark, white text on those buttons was unreadable.
- Settings → Aludra → Start: **Create page** puts the new page on the theme's title-less page template (`page-no-title` on Twenty Twenty-Five) when the theme's default page template prints the post title, so the title no longer sits above the layout's own hero. Themes whose default page template has no title keep it. The `aludra_layout_page_templates` filter adds other template slugs to try.

### Fixed
- **`aludra/load-waterfall`:** the bars' staggered animation was written as an inline `animation-delay`, which KSES strips when someone without the `unfiltered_html` capability saves the post: authors and contributors on a single site, and every role below super admin on a multisite. The block then failed validation the next time it was opened in the editor, and on the front end every bar grew at once. The stagger now lives in the block's stylesheet, keyed on row position; `left` and `width` stay inline, since KSES allows them. A deprecation re-saves content that still carries the inline delay, and content KSES already stripped matches the new markup as it is, so it validates again without any change. The four patterns that use the block drop the inline delay. Block version 1.1.1.

## [2.41.0] - 2026-11-11

### Added
- **Settings → Aludra → Start**, now the first tab: one card per page layout with a **Create page** button that creates a draft page from it and opens the editor, the section pattern categories with their counts, and checks for a block theme, WordPress 7.0+ (per-device visibility) and WooCommerce. The Plugins screen gains a **Get started** link to it; there is no redirect on activation.

### Changed
- New logo, plugin icon and WordPress.org banner: original artwork, a one-colour firework rocket: a block for a body, a separate cone and a curled fuse. Blue `#2D5BFF` on light backgrounds, white on the blue icon tile, a lighter blue on the dark banner; a single colour, so nothing depends on telling hues apart. `README.md` uses `assets/logos/aludra-mark.svg`; the banner sources are `assets/logos/wporg-banner.svg` and `wporg-banner-772.svg`. Replaces the Hugeicons fireworks icon, so the credits no longer list it.
- New tagline, "Everything a page builder gives you, inside the editor you already have.", in `README.md`, the banner, the plugin header, `composer.json` and the GitHub description; the `readme.txt` short description reads "Ready-made sections and full page layouts for the WordPress block editor. No second editor, no shortcodes, any block theme."
- `README.md` states the positioning briefly and links to `docs/` (blocks, patterns, themes, credits), which stays out of the release zip and Composer archives.
- Dutch translation updated for every new string (Start tab, carousel Engine panel, settings description).
- `readme.txt`: documents hiding a section per device with the block editor's own visibility controls (WordPress 7.0+), which every Aludra block supports, and per-device spacing, colour and typography (WordPress 7.1+); the carousel FAQ describes the rail and Slider engines; the build FAQ describes the npm workspace instead of per-block installs.
- **`aludra/carousel`:** new carousels start on the rail engine, a CSS scroll-snap track that loads no JavaScript, so inserting a carousel no longer puts jQuery and Slick on the page. The sidebar gains an **Engine** panel to switch between rail and the Slick slider, and hides the slider-only settings (toolbar buttons, arrows, dots, autoplay, responsive) while rail is selected. Existing carousels are unchanged: the `engine` attribute still defaults to Slick, and the rail default comes from an inserter variation that writes `"engine":"rail"` explicitly. Block version 1.2.0.
- `bin/prepare-svn.sh` is removed: WordPress.org releases are deployed with the standalone [svn-wporg-deploy](https://github.com/imagewize/svn-wporg-deploy) script, which also runs the SVN steps the old script only printed. See "Releasing to WordPress.org" in `CLAUDE.md`. Development tooling only; nothing in the plugin changes.

## [2.40.0] - 2026-11-04

### Added
- Free Shipping Progress and Sticky Add to Cart now insert themselves, through the Block Hooks API, into the Winespring theme: the free shipping bar as the last block of the `announcement-bar` template part's group, the sticky bar before the footer of the `single-product` template. WordPress.org themes may not ship plugin blocks in their templates, so the theme can no longer place them itself. They appear only while the block is registered (WooCommerce active, block enabled), can be removed in the Site Editor like any block, and are skipped where a saved template already contains them. Other themes are untouched unless added with the new `aludra_store_block_hooks_themes` filter (`includes/block-hooks.php`).
- A **Store** tab under Settings → Aludra shows these two hooks for the active theme, explains that they come from the Block Hooks API, and lets an admin switch each one on or off. Choices are stored per theme in the new `aludra_store_hooks` option and override the filter's default list in either direction. Each card shows whether the theme has the template the block is added to, and the toggle is disabled when WooCommerce is inactive, the block is off in the Blocks tab, or the template is missing. The option has its own settings group so saving one tab cannot reset the other.
- The Dutch translation is complete (all strings), and now ships compiled: `languages/aludra-nl_NL.mo` plus one JSON file per built block script. WordPress 6.7+ loads them through the `Domain Path` header whenever no translate.wordpress.org language pack is installed; a language pack still takes precedence. `composer run i18n:update` and `composer run i18n:compile` regenerate the template, `.mo` and JSON files.

### Changed
- Settings → Aludra: the block count and Enable all / Disable all buttons moved from the page header into the Blocks tab, since they only act on that tab. The settings stylesheet and script are versioned by file modification time, so a changed file is not served stale from the browser cache.

## [2.39.1] - 2026-10-21

### Changed
- The repo is now an npm workspace (`blocks/*`): one `npm ci` at the root replaces a separate install in each block directory, so the blocks share a single `node_modules` instead of ~34 copies. Build with `npm run build --workspace=blocks/<name>` or `npm run build --workspaces --if-present`.
- The root `package-lock.json` is now committed so installs are reproducible; it is excluded from the release zip by `.distignore`.
- `webpack-dev-server` is pinned through `overrides` in the root `package.json` only. npm ignores `overrides` in a workspace member, so the per-block copies are removed.
- `free-shipping-bar`, `instagram-embed` and `sticky-add-to-cart` move from `@wordpress/element` `^6.23.0` to `^8.2.0` to match every other block. Their built output is unchanged.
- `CLAUDE.md`, `AGENTS.md` and `CONTRIBUTING.md` describe the workspace commands.

No block markup, styles or PHP changed, so no block `version` is bumped and `build/` is untouched.

## [2.39.0] - 2026-10-17

### Added
- `aludra/free-shipping-bar`: shows how far the WooCommerce cart is from free shipping, with a progress bar. The threshold is the lowest minimum on an enabled free shipping method in the customer's shipping zone, overridable per block or with the `aludra_free_shipping_threshold` filter. Rendered on the server, then kept current from the Store API when items are added or removed.
- `aludra/sticky-add-to-cart`: a bar with product name, price and button that appears once the add to cart form leaves the viewport; the button scrolls back to the form so quantity and variation choices are never skipped. Place it in the single product template.
- `includes/woocommerce.php` with the free shipping threshold lookup. Both blocks are skipped at registration when WooCommerce is not active.
- Both blocks are in the Settings → Aludra list, under Convert.

## [2.38.3] - 2026-10-07

### Fixed
- `languages/.gitkeep` no longer ships: WordPress.org's automated scan rejects hidden files, and the folder already holds real translation files. `.distignore` now matches `.gitkeep` at any depth — a bare `.gitkeep` only matched the zip root.
- `languages/aludra.pot` was last generated at 2.5.8 and held 221 strings; it is regenerated and now covers all 580 translatable strings.
- `languages/aludra-nl_NL.po` had 12 duplicate entries and failed `msgfmt`. De-duplicated and merged with the new template; entries without a Dutch translation yet fall back to English.

## [2.38.2] - 2026-10-07

### Added
- `.wordpress-org/` with the WordPress.org directory assets: plugin icon (SVG, 128 and 256 PNG) and the two banner sizes. Excluded from the release zip through `.distignore`; the editable banner source is `assets/logos/wporg-banner.svg`. Five screenshots replace the old carousel and mega menu captions in `readme.txt`.

### Changed
- New logo and plugin icon: the Hugeicons fireworks icon via Blade UI Kit (MIT), a nod to the Illuminators' Nightflowers in *The Wheel of Time*. `README.md` now uses `assets/logos/h-fireworks.svg`; the earlier marks remain in `assets/logos/` as alternates.
- Credits in `README.md` and `readme.txt` now credit the fireworks icon in place of the Lucide flower and IconPark Block One.

## [2.38.1] - 2026-10-07

### Added
- readme `== External Services ==` section disclosing the Instagram Embed block's connection to instagram.com, as WordPress.org guideline 6 requires.

### Fixed
- Hero Carousel: the three `core/cover` slides stored the dim overlay `<span>` before the background `<img>`, the opposite of what core's cover block saves now, so the editor reported a deprecation migration on each slide. The image now comes first.
- Portfolio Showcase: the three resized images stored `style="width:Npx"` where core's image block saves `width:Npx;height:auto`, with the same migration warning.

### Removed
- The `upload_mimes` filter that enabled SVG and WebP uploads site-wide, with its admin style block. Core supports WebP since 5.8; unsanitized SVG uploads are an XSS risk and outside a block library's scope.

### Changed
- The five carousel patterns (hero, testimonial, product gallery, portfolio showcase, team members) moved out of `aludra.php` into `patterns/carousel-*.php`, registered through the same file loader as the section and page patterns. Slugs, titles and the "Aludra: Carousels" category are unchanged. As files they are now covered by `npm run validate`, which only reads `patterns/` and had never exercised them.
- Carousel, team and mega menu patterns use bundled SVG placeholders (`assets/placeholders/image.svg`, `avatar.svg`) instead of hot-linked Unsplash and placehold.co images, as WordPress.org requires bundled assets.
- Readme contributor slug lowercased to match the wp.org username.

## [2.38.0] - 2026-10-03

### Added
- **Store patterns, registered only when WooCommerce is active.** A new `aludra-store` pattern
  category and six patterns for a quick-to-build store on any theme: `section-woo-hero`,
  `section-woo-categories` (four palette-coloured cover cards in a `minimumColumnWidth` grid),
  `section-woo-products` (newest-first `woocommerce/product-collection`, with an empty-store
  message), `section-woo-story` (split section with a dark story panel),
  `section-woo-testimonials` (star ratings with a screen-reader text alternative) and
  `page-store-home`, which assembles them with the existing trust bar, stat rail and CTA banner.
  Patterns carry generic placeholder copy and use only the 12 palette-contract slugs.
- `aludra_woocommerce_active()` and `aludra_is_store_pattern_file()` gate any `section-woo-*` or
  `page-store-*` file in the pattern glob, so stores-less sites never see them.
- The four-up product band needs Aviendha 1.18.4 or later for its grid CSS.

### Fixed
- **Contrast in dark style variations.** Checked every text element on the store homepage against
  WCAG AA (4.5:1, 3:1 for large text) in the default and twilight styles, on desktop and mobile.
  The store patterns now put `base` text on `main`/`primary` fills instead of `white` (which does not
  flip with the palette), the CTA banner button uses `base` text on `primary-alt`, and the night
  hero's italic word and checkmarks and the stat rail's highlighted figure mix toward `base`
  instead of `white`. Each was 1.1:1 to 3.7:1 in twilight.
- **`aludra/testimonial-grid` static layout (three or fewer cards):** on a wide screen the heading
  sat beside the first card, the cards ran to the viewport edge, and the tinted band stopped short of
  the right edge. The heading now takes its own row and the cards sit in the 80rem column.
- Five mega-menu patterns and `page-about` failed `npm run validate` against WordPress 7.1: lists now
  carry the `wp-block-list` class, the About avatars carry `height:auto`, and the full-width Shop
  buttons use `style.dimensions.width` instead of the legacy `width` attribute. On WordPress 6.9 the
  two full-width buttons render at their natural width.

## [2.37.5] - 2026-10-03

### Fixed
- **`aludra/carousel` (Slick engine), `aludra/testimonial-grid`:** the Slick stylesheets, script
  and the carousel's own `view.js` were enqueued only if the current post's own `post_content`
  held a matching block, so a slider reaching the page through a pattern reference, a template,
  a template part or a synced pattern rendered as an unstyled stack and never initialised. Same
  blind spot as the scroll-reveal gate fixed in 2.37.4. Assets are now enqueued from a
  `render_block` filter when such a block renders. Rail-mode carousels still load nothing.
  `aludra_blocks_have_slick_carousel()` is removed; the repeated enqueue calls moved into
  `aludra_enqueue_slick_assets()`, and the settings check into `aludra_is_block_enabled()`.

## [2.37.4] - 2026-10-03

### Fixed
- **Scroll reveal (`aludra/split-section`, `aludra/cta-columns`):** a block with "Reveal on scroll"
  enabled stayed invisible when it reached the page through a pattern reference, a template, a
  template part or a synced pattern. `scroll-reveal.js` was only enqueued if the current post's
  own `post_content` held a block with `revealOnScroll`, and blocks arriving by those routes are
  not in `post_content`, so the script never loaded and the panes stayed at opacity 0. The
  script is now enqueued from a `render_block` filter when such a block renders, which covers
  every route and still loads only on pages that need it. Removed the now-unused
  `aludra_blocks_have_reveal_on_scroll()` helper.

## [2.37.3] - 2026-09-13

### Fixed
- **`aludra/carousel` (rail engine), `aludra/spine-section`, `aludra/split-section`:** 2.37.2
  narrowed the section shell gutter to the flat `50` step (24px), but the work rail still bled
  out by the theme's `content-padding` (`clamp(1rem, 4vw, 2rem)`, up to 32px). Between roughly
  600px and the wide-size cap the rail poked up to 8px past the viewport, giving the whole page a
  horizontal scrollbar. Both section shells now publish their gutter as `--aludra-rail-bleed`,
  and the rail bleeds by that value, falling back to `content-padding` when it is used outside
  a section. Bumped block versions: `carousel` to 1.1.1, `spine-section` to 1.0.4,
  `split-section` to 1.0.2.

## [2.37.2] - 2026-09-12

### Fixed
- **`aludra/spine-section`, `aludra/split-section`, `aludra/comparison-table`:** the shared
  `__shell` inline padding used the `medium` spacing preset, a clamp, while every other section
  block (`hero-split`, `stat-rail`, `services-block`, `icon-grid`, `trust-bar`, ...) uses the flat
  `50` step. The two agree at the clamp's floor (mobile) and are both hidden by the `wide-size`
  cap on wide screens, but between roughly 768px and 1366px the clamp pulled these three blocks
  7-8px further in than their neighbours, so a spine section stacked above a stat rail had visibly
  misaligned content edges. Switched all three to `--wp--preset--spacing--50` to match the rest of
  the library. Bumped block versions: `spine-section` to 1.0.3, `split-section` to 1.0.1,
  `comparison-table` to 1.0.1.

## [2.37.1] - 2026-09-12

### Fixed
- **`aludra/cta-columns`:** the "Light Gray" background option (`has-tertiary-background-color`)
  had no matching CSS rule, so selecting it had no visible effect on the frontend. Bumped the
  block's own version to 1.1.0 — it was left at 1.0.0 when the `revealOnScroll` attribute was
  added, missing the cache-bust for that change.

## [2.37.0] - 2026-09-12

### Added
- **`aludra/photo-grid`:** heading, follow line, and a tight three-column square photo grid — for
  an Instagram-style feed section. Fully static (a `core/group` grid of `core/image` items, same
  InnerBlocks-template pattern as `review-profiles`), theme-neutral, no API key or live connection
  to maintain.
- **`aludra/instagram-embed`:** a live feed of a public Instagram profile, via Instagram's own
  public profile embed iframe (`instagram.com/username/embed`) rather than the official oEmbed API
  — which needs a Meta developer app and access token, and only embeds single posts, since Meta
  locked down the old no-auth oEmbed route in October 2020. Consent-friendly by construction: the
  rendered markup is only a "Load Instagram feed" button and a profile-link fallback; `view.js`
  injects the real iframe client-side only after a visitor clicks it, so nothing from
  instagram.com loads — and no consent question is raised — before they opt in. Rendered in PHP
  (`render.php`) so the button and hint a visitor reads are translatable, and the profile link
  stays on the page once the iframe is in — a refused embed (private or mistyped handle) leaves a
  way through rather than an empty box. This is an unofficial, undocumented endpoint, the same
  kind Meta broke without notice in 2020: it could change or stop working at any time, so treat
  it as best-effort and keep a plain profile link as a fallback.
- Both blocks registered under the `aludra-proof` category (`Settings → Aludra`), same grouping as
  Review Profiles, Testimonial Grid, Trust Bar and the comparison blocks.
- A PHPUnit config and unit suite (`phpunit.xml`, `tests/php/`), so `composer run test` runs
  something — it previously failed outright, as no config existed. Plain unit tests with small
  WordPress stubs rather than an integration suite: they guard the three block enumerations that
  have to stay in step when a block is added (`blocks/`, `aludra_get_default_settings()`,
  `aludra_get_available_blocks()`) plus the sanitize and parent/child dependency rules. Dev-only —
  `.distignore` already keeps `tests/` and `phpunit.xml` out of the release zip.

### Fixed
- **Settings → Aludra no longer silently disables blocks added by an update.** The screen read
  `aludra_enabled` without merging the defaults, so any block introduced after the option was last
  saved rendered unchecked (and was missing from the "N / 32 enabled" count). Because saving
  writes `false` for every block absent from the submitted form, toggling one unrelated block
  would then disable those blocks for real — they disappeared from the inserter without anyone
  touching them. Block registration always treated a missing key as enabled, so this only ever
  affected the admin screen and what it wrote back. Sites that hit this can re-enable the blocks
  from the same screen.

## [2.36.3] - 2026-09-03

### Security
- **`@imwz/wp-pattern-sentinel` bumped `^1.0.4` → `^1.1.1`.** Pulls in sentinel's own fix for
  [GHSA-5p4m-2wfm-xmqj](https://github.com/imagewize/wp-pattern-sentinel/security/dependabot/3), a
  high-severity quadratic CPU consumption (DoS) bug in `js-yaml` 4.0.0–4.3.0's `!!omap` resolution.
  Sentinel uses `js-yaml` to parse Trellis's `wordpress_sites.yml` during `--trellis`
  auto-discovery, so a crafted YAML file could stall the validation process for seconds on a small
  input. Dev-only dependency — this does not touch anything a production site runs.

## [2.36.2] - 2026-08-26

### Fixed
- **`aludra/hero-banner`:** The Ixian homepage hero's search-style button group squeezed into an ~88×116px blob on mobile, wrapping its "Browse Templates" label across multiple lines. A `.hero-banner__search` group nested inside `is-style-canvas` now stacks vertically at <= 768px with full-width buttons. The three-class selector already outranks the group's generated layout utility classes, so only `border-radius` and `padding` need `!important` — those two are set by the block's own border/spacing support as inline style on the element, which nothing but `!important` can override.

## [2.36.1] - 2026-08-25

### Changed
- **The distributed zip ships block source again.** `.distignore` excluded
  `blocks/*/src/*`, so the zip carried only webpack output — `blocks/hero-banner/build/index.js`
  is a single 2,498-byte line. WordPress.org guideline 4 requires the
  human-readable source of compiled JS/CSS to ship with it or live at a
  documented public location; the readme's GitHub link arguably qualifies, but
  reviewers ask often enough that it is not worth the round-trip. The src trees
  are ~18k lines / ~1MB and the per-block `package.json` files ~120KB, both
  negligible next to the 3MB dist; the 14MB of lockfiles stay out.
- **Root-only excludes are now anchored** (`/package.json`, not
  `package.json`). The two release paths use different dialects: `zip -x@`
  matches whole paths, while rsync's `--exclude-from` — used by
  `plugin-check.yml` and by wp-ops `rsync-package-to-site` — matches a
  slashless pattern against a *basename at any depth*, so the root entry was
  silently taking all 30 `blocks/*/package.json` with it. A leading slash
  anchors in rsync and is still matched by zip. Verified against both tools.
- **Readme tags:** `gutenberg` → `landing-page`. The directory discourages
  project names as tags, and the five-tag cap meant swapping rather than adding.
- **Ixian is named alongside Aviendha** in the theme section — it is the theme
  whose patterns depend on this plugin most heavily.

### Added
- **The uncompressed Slick Carousel source ships too.** `blocks/carousel/slick/`
  carried only `slick.min.js`, 42KB of minified third-party JavaScript with no
  source in the tree — guideline 4 covers vendored libraries as well as our own
  compiled output. `slick.js`, the uncompressed 1.8.1 build, now sits beside it;
  the enqueue still uses the minified file. Checked against the official
  `slick-carousel@1.8.1` package: `slick.min.js`, `slick.css` and all four font
  files are byte-identical, and `slick-theme.css` differs by exactly one line —
  the `.slick-loading .slick-list` rule drops upstream's
  `url('./ajax-loader.gif')` because that image is not vendored. That
  modification is now recorded in readme.txt rather than left for a reviewer to
  find.
- **A `== Source Code ==` section** in readme.txt, stating where every compiled
  file's source lives and how to build each block. Placed with Third-Party
  Libraries and Credits at the end rather than ahead of Installation: the
  directory renders unrecognised sections inline in the Details tab in file
  order (only Installation, FAQ, Screenshots, Changelog and Upgrade Notice get
  their own tabs), so hoisting it would have put build instructions directly
  under the pitch for every visitor. Of ~29 plugins sampled — Kadence, Otter,
  Stackable, Spectra, Getwid, Genesis Blocks among them — none carries such a
  section at all; the ones that disclose vendored code do it in trailing
  Credits/Copyright sections, which is the shape followed here. Reviewers read
  the raw readme and the zip, so placement costs nothing there.

### Notes
- Groundwork for submitting Aludra to the WordPress.org plugin directory. No
  runtime behaviour changes; blocks, patterns and PHP are untouched.

## [2.36.0] - 2026-08-23

### Added
- **Seven more section patterns**, closing the block/pattern coverage gap: every
  content block is now reachable as a finished section rather than as an empty
  block you have to work out how to fill. `section-split.php` (a two-pane band —
  load waterfall on one side, a numbered three-step process on the other),
  `section-service-details.php` (numbered service cards with per-card
  checklists), `section-icon-grid.php` (paired before/after icon grids, crosses
  on the left and checks on the right), `section-comparison.php` (the
  spec-sheet comparison table, three rows against three alternatives),
  `section-cta-columns.php` (two call-to-action cards under a shared heading),
  `section-testimonials.php` (three testimonial cards with result metrics), and
  `section-service-intro.php` (a constrained-width two-paragraph intro).
- Section patterns now total twenty-one, and patterns overall forty-two. The
  only blocks without one are `mega-menu` and `search-overlay-trigger`, which
  belong to a navigation template part rather than to a page — mega-menu already
  has its own eight template-part patterns.

### Changed
- **README, readme.txt and the plugin header now say "page builder".** The
  previous framing ("everything between the header and the footer") described
  the division of labour accurately but never named the category, so a reader
  scanning Packagist or the plugin directory had to infer what Aludra is for.
  It now claims the term and immediately distinguishes itself from the
  proprietary builders the term usually implies: native blocks edited in the
  editor you already have, no separate editing app, no shortcodes, no
  proprietary markup, and nothing that breaks when the plugin is switched off.
- Copy in the four patterns extracted from live demo pages was rewritten from
  the developer-platform voice those pages carry into the same generic
  service-business voice as the rest of the library. Shipping a specific
  client's positioning in a GPL plugin was never the intent, and two
  incompatible voices in one pattern library reads as an accident.
- No block markup, styles, or attributes changed — existing content is
  untouched.

### Fixed
- `aludra/comparison-row` and `aludra/comparison-cell` markup captured from
  pages saved before those blocks gained their `wp-block-aludra-*` wrapper
  classes fails block validation in the editor. The new comparison section
  carries the current classes. Any page still holding the older markup — the
  demo site's own comparison sections included — will show a block recovery
  prompt until it is re-saved.

## [2.35.0] - 2026-08-23

### Added
- **Fourteen section patterns** (`patterns/section-*.php`) — the single bands a
  page is built from, each pre-filled with plausible copy, the right style
  variation, and the surrounding layout host already in place: split hero, hero
  banner, stat rail, trust bar, client reviews, capability cards, services grid,
  feature list, about, client carousel, pricing tiers, FAQ, CTA banner, and
  contact. Until now the smallest thing a user could pick up was an empty block;
  the unit they actually shop for is a finished section. Every one is extracted
  verbatim from the markup already shipping in the four page patterns, so they
  round-trip through the editor unchanged.
- Section patterns are grouped into pattern categories mirroring the block
  categories in this same release — Heroes, Proof, Features & Services, Layout, and
  Convert — so a section sits under the same heading as the block it is built
  from. The inserter's Patterns tab renders each as a live preview of the real
  blocks, which is what makes a section browsable rather than merely listed.
- **Four more page patterns** — a **landing page** (split hero, stat rail,
  capabilities, pricing, reviews, FAQ, CTA), a **services overview page** (hero,
  trust bar, intro, services grid, capabilities, FAQ, CTA), a **pricing page**
  (hero, fixed-price tiers, what every price includes, FAQ, CTA), and a **team
  page** (hero, trust bar, studio story, the people, how we work, CTA). Eight
  full pages now cover the layouts a service business actually needs. Each is
  assembled from the section patterns above rather than authored fresh, so the
  markup is the same markup the editor has already round-tripped.
- Pattern coverage for Service Intro, which had no pattern of any kind.

### Changed
- **The single "Aludra" block category is split into six.** At thirty blocks one
  plugin-owned category had become its own haystack — the inserter listed every
  block in one undifferentiated panel. Blocks now sit under Aludra: Heroes,
  Proof, Features & Services, Layout, Convert, and Navigation. The categories
  are registered in the order a page gets built rather than alphabetically, so
  the inserter panel reads as a sequence: hero, proof, what you do, layout
  scaffolding, the ask — with Navigation last, since those two blocks belong to
  a header rather than to a page.
- Settings → Aludra now groups its block cards by the same six categories. It
  previously carried a second, unrelated taxonomy (Carousel / Interactive /
  Marketing & Content) that put 21 of the 30 blocks in one bucket and matched
  nothing the user saw in the editor.
- No block markup, styles, or attributes changed, so no block `version` is
  bumped and existing content is untouched — a category lives in the editor's
  block registry and is not a cache-busted asset.
- The `aludra` pattern category held carousel demos and whole page layouts in
  one bucket. It is split into **Aludra: Full Pages** (the four page patterns)
  and **Aludra: Carousels** (the five pre-configured carousel setups).
- Page and section patterns are now registered by one loader that reads
  `Categories` and `Block Types` from each file's own header, rather than having
  them hardcoded per loader. A new pattern file lands in the right place without
  touching `aludra.php`.
- Only page patterns declare `Block Types: core/post-content`. Section patterns
  deliberately declare none — a `blockTypes` entry would hijack the Site
  Editor's "choose a pattern" picker for a new page and bury the four real page
  layouts among fourteen fragments.
- **README.md, readme.txt and the plugin header now describe what Aludra is.**
  All three called it "a shared custom block library", which was accurate when
  it held three blocks and no patterns. They now lead with the division of
  labour instead: a theme gives you the palette, the type, the header and the
  footer, and Aludra gives you everything between them. Deliberately silent on
  what kind of site that is — the same bands build a portfolio, a services site
  or a plain business presence — and defined as "blocks and patterns" rather
  than as sections, so blocks that are not page sections still fit the
  description. The readme's tags change from
  `blocks, gutenberg, carousel, mega-menu, slider` to
  `patterns, page-builder, blocks, sections, gutenberg` to match how someone
  actually searches for this.
- **Aviendha is named as the companion theme.** The intended pairing — Aviendha
  for palette, type and templates, Aludra for the sections — appeared nowhere in
  the README despite being the setup the plugin is built against. It now has its
  own section, with the `composer require` line for both packages, and the
  theme-neutrality promise is kept explicit alongside it.

## [2.34.0] - 2026-08-22

### Added
- **"Light" style for CTA Banner** — the same banner on a white ground with
  Tertiary background and Contrast text, for themes whose pages are light
  throughout. The button stays keyed to Primary Alt/Main directly in both
  styles, since it reads as an accent against either ground. The dark banner
  is unchanged and remains the default.

### Changed
- CTA Banner's background/text colours route through custom properties
  declared once on the block, so a style variation is a palette swap rather
  than a second copy of the layout. The rendered dark banner is identical to
  2.33.0 and existing content needs no deprecation.

## [2.33.0] - 2026-08-22

### Added
- **"Light" style for Contact Section** — the same section on a white ground with
  Contrast headings, Secondary body/label copy, and a white form card bordered in
  Border Light, for themes whose pages are white and near-white throughout. The
  decorative glows behind the dark default are dropped rather than reused, since a
  low-opacity colour wash reads as atmospheric lighting against a dark ground but
  as a muddy tint against a light one. The dark section is unchanged and remains
  the default.

### Changed
- Contact Section's colours route through custom properties declared once on the
  block, so the new style is a palette swap rather than a second copy of the
  layout. The rendered dark section is identical to 2.32.1 and existing content
  serializes byte-identically and needs no deprecation.

## [2.32.1] - 2026-08-20

### Added
- **`icon-check-circle.svg`** — matches `icon-x-circle.svg`'s style (stroke-based
  outline, same viewBox and stroke colour), for "yes"/"included" markers
  alongside the existing "no"/"excluded" one.

## [2.32.0] - 2026-08-20

### Added
- **Comparison Table** — a filterable spec-sheet comparison: a centred eyebrow
  pill/heading/lead, a pill bar that filters the table by category, and a
  bordered table with your own column highlighted against up to three
  competitors. Ships as three blocks: `aludra/comparison-table` (the host),
  `aludra/comparison-row` (one structural parameter, tagged with a filter
  category), and `aludra/comparison-cell` (one vendor's answer — heading plus
  a short description). Every row carries a fixed four-cell template (yours,
  then three competitors), enforced by `templateLock`, so a row can never
  drift out of alignment with the header it has to line up under. The pill
  bar is built entirely on the front end from each row's `data-category` —
  with JavaScript disabled the table simply shows every row, which is already
  the correct "Full Spectrum" state, so there is no separate no-JS fallback
  to maintain.

## [2.31.0] - 2026-08-19

### Added
- **A "Light band" style for Stat Rail.** The same band on a light ground —
  `white` background, `contrast` type, `border-light` hairlines above *and*
  below the stats, and a `secondary` caption — for themes whose pages are white
  and near-white throughout and carry their contrast in the type rather than in
  blocks of dark background. The ground is `white` rather than `base` because
  `base` is the page background in those themes, which would leave the band
  invisible; the second hairline draws the edge that the slight lift off the
  page doesn't. Layout, type scale and responsive behaviour are the base
  block's, and the dark band is unchanged and remains the default.
- **Per-stat colour for Stat Item's number and caption.** A Color panel sets
  either independently from the theme palette (or a custom value), so a stat can
  depart from the band's own colours — needed as soon as the rail is light,
  where the dark band's inherited type colours no longer apply. Palette choices
  save as core's `has-{slug}-color` class, so they follow the theme and survive
  a style variation swapping the palette underneath them.
- **A heading level for Stat Item's number.** The number can now render as
  `h1`-`h6` where the rail is a real section of the page rather than a
  decorative band. It stays a `div` by default: three big figures in the
  document outline and the screen reader heading list is rarely what the page
  means.

### Changed
- Stat Rail's colours now route through four custom properties declared once on
  the block (`--aludra-stat-bg`, `-text`, `-rule`, `-caption`), so the light
  style is a palette swap rather than a second copy of the layout, including in
  the responsive block. The rendered dark band is identical to 2.30.0.
- Stat Rail's number and caption now zero their own margins, so a number
  promoted to a heading doesn't inherit the theme's heading spacing and break
  the band's rhythm.
- The hero-split adjacency that suppresses that block's decorative ember line
  now applies only to a *dark* Stat Rail. A light rail is exactly the lighter
  section that line was drawn for, so it keeps it.

Existing Stat Item content is unaffected and needs no deprecation: with no level
and no colours set, `save()` serializes byte-identically to 2.30.0.

## [2.30.0] - 2026-08-19

### Added
- **Load Waterfall's panel length is now editable.** A "Rows" control sets how
  many stages the waterfall lists, from 1 up to 12, and the block ships six more
  hand-authored rows continuing the original cascade — each stage starting later
  and running shorter — so a longer panel still reads as a designed artifact
  rather than a generated one. Useful wherever the panel sits beside a tall
  column and looked stranded at its old fixed height.

### Fixed
- **Load Waterfall silently ignored any `rowLabels` length other than six.**
  `save()` mapped over the fixed geometry constant and indexed the labels by
  position, so a shorter array left trailing rows with empty labels and a longer
  one dropped the surplus. The row count now follows the labels. Existing
  content is unaffected and needs no deprecation: `rowLabels` defaults to six
  entries and the editor previously offered no way to add or remove one, so
  every block saved to date resolves to the same six rows and serializes
  byte-identically.

### Changed
- Load Waterfall's `package.json` now declares the `@wordpress/i18n` and
  `@wordpress/components` it imports; both resolved transitively before.

## [2.29.0] - 2026-08-19

### Added
- **Split Section, a second layout host.** A page section with a centred
  eyebrow/heading/lead above two panes — media on one side, content on the
  other — collapsing to a single stacked column at 860px. Where Spine Section
  puts its header in a sticky left rail beside one content track, this one
  centres it above two. Both panes take any blocks, so a "how it works" section
  is now a composition (image + Service Detail Cards + buttons) rather than a
  block of its own. Media width is adjustable 30–70%, and the panes can be
  swapped so the media sits on the right; the header stays centred either way,
  and the media always leads once stacked. The width is published as a custom
  property rather than an inline `grid-template-columns`, so the collapse rule
  still wins on narrow screens. An optional "Reveal on scroll" toggle brings the
  two panes in from opposite sides as the section enters the viewport, using the
  shared scroll-reveal utility; stacked, both drift up instead, and
  reduced-motion disables it.
- **A "Numbered steps" style for Service Detail Cards.** Circular badge
  numerals in place of the default's large italic outline figures, for
  sequences a reader follows rather than a quiet index. The badge tint is mixed
  from the active palette's `primary`, so it stays correct under dark style
  variations. The block's existing look is unchanged and is now the explicit
  "Default" style.

### Fixed
- **Spine Section was missing from Settings → Aludra**, so it could not be
  toggled there and did not appear in the block list, even though the plugin's
  own defaults enabled it. Both of the settings page's arrays now carry it.

## [2.28.1] - 2026-08-19

### Fixed
- **Icons bound with `aludra/icon` rendered as a full-size placeholder in the
  editor.** The binding was registered in PHP only, via `get_value_callback`.
  That resolves URLs when a block renders on the front end, but the editor needs
  a JavaScript source of the same name, so bound attributes stayed empty while
  editing. Pattern markup saves icons as `<img src="" />` plus the binding, so
  the editor drew core/image's placeholder instead — and because a placeholder
  is not an `img`, the `width: 14px` cap never applied to it, inflating whatever
  contained it. Most visible as a hugely oversized hero eyebrow pill, but it
  affected every pattern using icon bindings, including trust-bar and
  feature-cards. `assets/js/editor-icon-binding.js` now registers the source
  editor-side, resolving from the `window.aludraIcons` map already printed on
  `enqueue_block_editor_assets`. Blocks inserted from the inserter were never
  affected — their `edit.js` templates seed `url` from that same map.

- **Hero Banner's editor styles forced a dark preview onto the `canvas` style.**
  `editor.scss` set a dark background and near-white text unconditionally, and
  those selectors outrank the colour classes inner blocks carry — so on the
  light canvas surface the eyebrow, lead and inner paragraphs were unreadable
  while editing, despite rendering correctly on the front end. The dark preview
  is now scoped to `:not(.is-style-canvas)`. The eyebrow's icon slot is also
  capped defensively, so an icon that fails to resolve degrades quietly instead
  of inflating the pill.

### Changed
- **Trimmed `readme.txt`'s changelog to the seven most recent releases.** At 56
  entries it had grown to roughly 34,000 characters, well past the 5,000
  WordPress.org supports, and the section was being truncated on parse
  (`readme_parser_warnings_trimmed_section_changelog`). The full history is
  unaffected and remains in this file, which reaches further back than
  readme.txt did; the trimmed section now points here.

## [2.28.0] - 2026-08-19

### Added
- **A `canvas` style variation for `aludra/hero-banner`.** The block had no style
  variations at all, and its stylesheet hardcodes a dark `main` background with
  coloured radial glows — so a light, centred hero was not expressible without a
  host theme fighting the block's own CSS. `canvas` is the light counterpart: a
  near-white surface ruled with a faint grid, the content column centred, and the
  eyebrow, title, lead and outline CTA recoloured for a light ground. Suits
  search-led heroes where a headline and an input sit centre stage rather than a
  left-aligned block of copy.

  Follows the convention `hero-split`'s `night` style already established —
  declared in `block.json`'s `styles` array, implemented as `&.is-style-canvas`
  in `style.scss`, and guarded with `:not(.has-background)` / `:not(.has-text-color)`
  so an author's own colour picks in the editor still win. Every colour resolves
  from the active theme's palette (`base`, `border-light`, `contrast`, `primary`,
  `secondary`) with neutral fallbacks, so a repaletted theme gets a matching hero
  without touching this block. The dark default is unchanged.

## [2.27.1] - 2026-08-19

### Fixed
- **Four blocks painted Aviendha's rose regardless of the active theme's palette.**
  `aludra/hero-banner`, `aludra/contact-section`, `aludra/pricing-tiers` and
  `aludra/testimonial-grid` mixed two patterns for colour: most declarations correctly
  read `var(--wp--preset--color--primary, #9f1239)`, but their decorative touches —
  eyebrow-badge fills, icon-chip backgrounds, focus rings, radial-gradient glows and
  hover shadows — wrote the fallback's raw value, `rgba(159, 18, 57, …)`, directly,
  bypassing the custom property entirely. On Aviendha, whose `primary` *is* `#9f1239`,
  this was invisible. Surfaced building Ixian's cool graphite-and-indigo palette: its
  hero-banner eyebrow pill, contact-section icon chips and "available" badge all stayed
  rose against a blue palette. Any other theme with a non-rose `primary` has the same
  defect.

  All 19 raw `rgba(159, 18, 57, …)` occurrences across the four blocks now derive from
  the theme's own primary: `color-mix(in srgb, var(--wp--preset--color--primary,
  #9f1239) <alpha>%, transparent)`, where `<alpha>` matches the original rgba alpha as
  a percentage. `color-mix` reproduces the identical rendered colour on Aviendha (a
  pure colour mixed with transparent at X% is the same as that colour at X% alpha), so
  this is a no-op there and a genuine fix everywhere else.

  `aludra/pricing-tiers`'s featured-card hover shadow was already flagged as this exact
  defect in Ixian's `docs/ixian/SETUP.md` §5 "worth doing while you are in there" — it
  turned out to be one instance of a wider pattern, not the whole of it.

  Block versions bumped for the CSS change: `hero-banner` 1.0.0 → 1.0.1,
  `contact-section` 1.0.1 → 1.0.2, `pricing-tiers` 1.0.0 → 1.0.1, `testimonial-grid`
  1.0.0 → 1.0.1.

## [2.27.0] - 2026-08-18

### Fixed
- **Four blocks hardcoded `white` where the theme's surface token belongs, breaking
  every dark style variation.** Two distinct symptoms, one root cause.

  `aludra/cta-banner`, `aludra/review-profiles` and the `.pricing-tag` flag in
  `aludra/pricing-tiers` painted white text on a `primary` background. Under a dark
  variation `primary` is a *light* colour, so that pairing fell to **2.69:1** on
  Aviendha's Twilight and **2.98:1** on Ixian's — both below the 4.5:1 WCAG 2.1 AA
  needs for body text.

  `aludra/pricing-tiers` (`is-style-spec-sheet`) and `aludra/spine-section` (via
  `--aludra-band-card`) painted white *surfaces*. Text on them inherits the page's
  `contrast`, which under a dark variation is near-white — white-on-white, unreadable.

  All five now use `base`. It is the page surface, so it inverts with the palette and
  stays readable in both schemes — the same pairing the themes' own button element
  already uses. Dark variations go to **6.26:1** (Aviendha Twilight) and **6.09:1**
  (Ixian Twilight).

  No palette can fix the text case on its own: with Twilight's `base` at 18.17:1
  against white, the best any single `primary` can do on *both* white text and `base`
  text is 4.26:1, short of 4.5:1. The two constraints are unsatisfiable, so the fix
  had to be here.

### Changed
- Light themes shift imperceptibly where `white` and `base` differ — on Aviendha a CTA
  banner's text goes from `#FFFFFF` to `#FAF7F2` (8.02:1 to 7.50:1), on Elayne it does
  not move at all. Every light theme and variation stays well clear of AA.

## [2.26.1] - 2026-07-24

### Changed
- README logo replaced with the Lucide flower icon (`assets/logos/g-flower.svg`), sourced
  from Blade UI Kit (Blade Icons, MIT License), drawn in a single flat ember orange
  (`#D9480F`) rather than the sun mark's gradient — a mid-tone that clears 4:1 contrast
  against both a white and a GitHub-dark backdrop, so the mark reads in either colour
  scheme. Same licensing as the Forkawesome sun mark it replaces, which remains in
  `assets/logos/` alongside the original "nightflower" colourways as alternates.
  Documentation only — no change to any block.

## [2.26.0] - 2026-07-24

Aludra's fourth page pattern, ported from the imagewize.com about page, plus the
repo-hygiene move that takes `docs/` and `designs/` out of the distributable plugin.

### Added
- `patterns/page-about.php` — an about page pattern (`aludra/page-about`) assembled from
  blocks the library already ships: `hero-banner`, `trust-bar`, then four `spine-section`
  bands wrapping `about` (who we are), `feature-cards` (five capability cards),
  `feature-list-grid` (the two client types), and `review-profiles` in its default avatar
  style, closing on `cta-banner`. Ported from the imagewize.com about page, with the
  theme-specific parts generalised: `imagewize/*` and `nynaeve/*` blocks map onto their
  `aludra/*` equivalents, the hard-coded `/app/themes/nynaeve/public/build/assets/*.svg`
  icon URLs become `aludra/icon` bindings that resolve at render time, the founder
  portrait and the JSON-LD `Person` block are dropped, and the copy is generic rather than
  first-person. Validated with `wp-pattern-sentinel` against the Aviendha demo subsite.

### Fixed
- `aludra/review-profiles` rendered white quote text on the section's light surface when
  nested in an `aludra/spine-section`. The spine strips a nested section block's band
  background (the spine *is* the band), but the block's paired `color: white` — chosen to
  read on its own `primary` fill — survived, leaving white on sand. The spine now resets
  the colour to `inherit` for that one child; the other nested blocks colour descendants
  rather than the root, or use a body colour that reads on any spine surface, so they are
  untouched. Only reachable via the block's default avatar style, which is why the
  homepage's `is-style-quotes` usage never showed it. (`spine-section` 1.0.1 → 1.0.2)

### Changed
- **`docs/` and `designs/` no longer live in this repo.** Planning documents, roadmaps, the
  palette/font/block contracts and the HTML design mockups moved to the private
  `imagewize/imagewize.com` repo under `docs/aludra/` and `designs/aludra/`, matching the
  layout Aviendha, Elayne and Nynaeve already use. This repo is public and distributable,
  so mockups carrying client names and roadmaps of unshipped work do not belong in it —
  and every file in the old `designs/aviendha/` was already byte-identical to a copy in
  that repo, which is exactly the drift the split prevents. `.distignore` and
  `.gitattributes` keep their `docs/`/`designs/` entries as a guard so a stray file never
  reaches a release zip. In-repo references that pointed at those paths (README.md,
  AGENTS.md, an `aludra.php` comment) were removed rather than re-pointed: the target repo
  is team-only, so no public file should cite a document its readers cannot open.
- `CLAUDE.md` and `AGENTS.md` now spell out that a block's own `version` in `block.json`
  must be bumped alongside any change to that block's markup, styles, or attributes — in
  both the `src/` and committed `build/` copies, since that value is what WordPress
  cache-busts the block's enqueued script and style with.

## [2.25.0] - 2026-07-23

Aludra's third page pattern, ported from the imagewize.com Nynaeve contact section.

### Added
- `patterns/page-contact.php` — a contact page pattern (`aludra/page-contact`) built on the
  existing `aludra/contact-section` block: intro, a two-column grid with contact details
  (email, response time, location) beside a Contact Form 7 card, and an "available for new
  projects" badge. Ported from the `nynaeve/contact-section` markup on imagewize.com, with
  the theme-specific parts generalised: `imagewize/theme-icon` bindings become `aludra/icon`
  ones, the absolute `imagewize.test` icon URLs are dropped (the binding resolves them at
  render time, so nothing site-specific is baked into the pattern), and the copy is generic.
  The form is a `core/shortcode` block carrying a `FORM_ID` placeholder for the site's own
  Contact Form 7 ID. Validated with `wp-pattern-sentinel` against the Aviendha demo subsite.

### Fixed
- `aludra/contact-section` form fields sized as `content-box` under any theme without a global
  `box-sizing` reset, so `width: 100%` plus 32px of padding and a 1px border made every field
  34px wider than its grid column. Two symptoms, one cause: the name and email inputs
  overlapped in the 16px gutter — the overlap reads as a stray vertical bar where the two
  translucent backgrounds stack — and the fields ran past the card's right padding to its
  border. Nynaeve, where the block was ported from, sets a global border-box reset and never
  showed it; Aviendha does not. The fields (and the submit button) now set `box-sizing`
  themselves rather than relying on the theme.

## [2.24.1] - 2026-07-23

### Changed
- **Demo-site syncing moved to [wp-ops](https://github.com/imagewize/wp-ops)**
  (`scripts/rsync-package-to-site.sh`), replacing the `bin/sync-demo.sh` that 2.24.0 added here.
  It does the same thing — rsyncs a dist-faithful tree (`--delete --delete-excluded`, honouring
  `.distignore`) into a local Bedrock site — but takes the package kind and slug as arguments and
  reads the destination from `SITE_ROOT`, so one script serves this plugin, Aviendha, Elayne and
  Nynaeve instead of a near-identical copy drifting in each repo. The paths in the old copy were
  personal configuration rather than plugin code. Aviendha's copy surfaced the wider problem: a
  `.sh` file committed to a theme fails WordPress Theme Check's `File_Check` outright, and Elayne
  and Nynaeve had already settled on keeping their copies untracked. `bin/sync-demo.sh` is
  gitignored here if you want a local shortcut.

## [2.24.0] - 2026-07-23

Aludra's second page pattern, ported from the imagewize.com Nynaeve service pages. See
[docs/SERVICES-PAGE-PATTERN-PLAN.md](docs/SERVICES-PAGE-PATTERN-PLAN.md) for the mapping
and the decisions behind it.

### Added
- `patterns/page-service.php` — a full service/landing page pattern (`aludra/page-service`):
  Hero Banner with dual CTAs, Trust Bar, six capability cards in a Spine Section, a
  why-us card grid, fixed-price tiers behind a `#pricing` anchor, an FAQ accordion, and a
  closing CTA band. Assembled entirely from shipped `aludra/*` and core blocks — no new
  block was needed. Validated end-to-end with `wp-pattern-sentinel` against the Aviendha
  demo subsite, and checked at 1440/1024/768/390px with no horizontal overflow and no
  jQuery on the page.
- `bin/sync-demo.sh` — pushes this working copy into the demo Bedrock site so unreleased
  changes can be tested and pattern-validated without cutting a release. Both Aludra and
  Aviendha are pinned Composer dependencies there; the theme ships its own copy of the
  script. Excluded from the distributed zip via `.distignore` and `.gitattributes`.
- `--aludra-band-card` — a surface token declared by `aludra/spine-section` and read by
  the card blocks nested in it (`feature-cards`, `feature-list-grid`), encoding the rule
  the Aviendha mockup already used: *a card sits one step lighter than the band it is on*
  (`white` on an untinted band, `base` on a tinted one). Cards read
  `var(--aludra-band-card, <their standalone colour>)`, so a block used outside a spine is
  unaffected. This is what keeps the two consecutive card sections on the service page
  legible as separate sections — they differ by inverting figure and ground rather than by
  introducing a third surface colour, which would have been a new palette slug for every
  hosting theme to define.
- `designs/aviendha/service-page-surfaces.html` — the surface ladder and both bands as
  plain HTML/CSS, documenting where each palette slug lands on a service page.

### Fixed
- `aludra/feature-cards` nested in an `aludra/spine-section` painted its own 88px-padded
  `tertiary` band, which inside the spine's content track rendered as a floating tinted box
  in the right-hand column instead of a full-width band — the spine *is* the section, so a
  block nested in it must not draw one. The existing shell-suppression rule stripped the
  nested block's max-width, inline padding and vertical padding but not its background;
  it now strips the background too, and `feature-cards`/`feature-list-grid` were added to
  the list it applies to.
- `aludra/feature-cards` — the card is a vertical flex layout, so core applied the *theme's*
  block gap between icon, heading and paragraph on top of the margins the block already
  sets (24px + 18px under the icon on Aviendha), pulling the card apart. The card now sets
  `gap: 0` and keeps the authored rhythm.
- `aludra/feature-list-grid` drew its checkmarks from an inline SVG with Nynaeve's blue
  (`#017cb6`) baked into the stroke and no palette fallback, so every hosting theme got an
  off-palette tick — the one place in the block that ignored
  [the palette contract](docs/PALETTE-CONTRACT.md). A `url()` background can't read a CSS
  custom property, so the tick is now a mask over
  `var(--wp--preset--color--primary, #9f1239)`.

## [2.23.1] - 2026-07-21

Step 13 of the Aviendha redesign — the last layout gap between the demo homepage and
the mockup. See `docs/AVIENDHA-REDESIGN.md` step 13 in the imagewize.com repo.

### Changed
- `patterns/page-homepage.php` — the client work rail now sits inside a tinted
  `aludra/spine-section` (label "Selected work"), matching the mockup's
  `.section.section-tint > .shell > .spine` treatment, and the carousel dropped
  `align: "full"`. Two visible symptoms had one cause here: at full viewport width all
  five cards fit side by side, so the rail-mode scroll-snap container had nothing to
  overflow and never scrolled — it read as a broken slider rather than a full-bleed
  layout. Constraining it to the ~820px spine content column fixes the proportions and
  restores the scrolling in the same move. The cards were always the mockup's
  `minmax(19rem, 22rem)`; they only looked undersized against 500px of dead space
  either side.
- `aludra/carousel` — rail mode gained a scroll affordance: a right-edge fade (a mask on
  the scroll container, which stays pinned to the edge where an absolutely positioned
  child would scroll away) that itself fades out at the end of the track via a
  scroll-driven animation, plus an `.aludra-rail-hint` class for a mono "Scroll for more"
  label, authored as a paragraph in the pattern so it stays translatable and removable.
  Rail mode draws no arrows and no dots, so the scrollbar was the only cue — and on macOS
  that is an overlay scrollbar reserving zero layout space and staying invisible until you
  already scrolled. Styling `::-webkit-scrollbar` did not override the platform default
  (measured `offsetHeight - clientHeight === 0` on the demo site), so the bar is now
  treated as a bonus rather than the affordance. Both cues are pure CSS; rail mode stays
  zero-JS.

### Fixed
- `aludra/carousel` — a rail-mode carousel threw `ReferenceError: Can't find variable:
  jQuery` on the frontend. `view.js` was declared as `viewScript` in block.json, and core
  enqueues a viewScript whenever the block is on the page — it cannot know the block came
  in rail mode. The script opens with `( function ( $ ) { … } )( jQuery )`, so it died on
  that line before ever reaching its own rail guard, and jQuery wasn't loaded because the
  generated view.asset.php declared no dependencies. It is now enqueued from `aludra.php`
  behind `aludra_blocks_have_slick_carousel()`, the same gate as the Slick vendor assets,
  which also finally delivers 2.21.1's stated promise: a rail-only page now loads no
  carousel JavaScript at all, not just no Slick. The file moved to
  `blocks/carousel/js/view.js` because dropping `viewScript` also drops it as a webpack
  entry point, and it needs no bundling — hand-written jQuery, no imports.
- `aludra/spine-section` — the single-column mobile layout used a bare `1fr` track,
  which is `minmax(auto, 1fr)`: its automatic minimum is the track's *min-content*
  width. A horizontally overflowing child therefore widened the track — and with it the
  document — rather than being cropped, so the work rail made the whole page scroll
  sideways on a phone. Now `minmax(0, 1fr)`, matching the desktop track, which had
  already been floored at 0 for this reason. Any wide child (a rail, a wide table, a
  `pre`) was affected, not just the carousel.

## [2.23.0] - 2026-07-21

Steps 7–10 of the Aviendha redesign — the four remaining homepage sections move into
`aludra/spine-section` and pick up the mockup's treatment. See
`docs/aludra/AVIENDHA-REDESIGN-BLOCKS.md` §§5–8 in the imagewize.com repo.

### Added
- `aludra/services-block` — new `is-style-list` style variant: a single-column list of
  hairline-separated rows (icon, heading + copy, mono two-digit index) instead of the default
  two-per-row cards. The index is a CSS counter rather than authored `01`/`02` text, so it
  cannot drift out of step when rows are reordered, added or removed; it is dropped below
  560px. The default `cards` style is unchanged, so Elayne and other consumers are unaffected.
- `aludra/pricing-tiers` — new `is-style-spec-sheet` style variant: one bordered, rounded
  container split by internal hairlines rather than three separately bordered cards, with no
  shadow and no hover lift. The featured tier is marked by a 3px accent bar (a `::before`,
  which is why this needs real CSS and not just column attributes) plus a background tint.
  Dividers switch from vertical to horizontal at 781px, matching where core stacks columns.
- `aludra/review-profiles` — new `is-style-quotes` style variant: bordered quote cards with a
  decorative quote glyph and a role + sector attribution footer, no avatar. Chosen over
  swapping the pattern to `aludra/testimonial-grid`, which renders a Slick carousel and would
  have put jQuery and Slick back on the page immediately after 2.21.1 removed them.
- `aludra/faq-tabs` — new `native` display mode rendering real `<details>`/`<summary>`
  elements: no JavaScript, CSS-only chevron, and find-in-page can expand a closed answer.
  `view.js` returns early for this mode. `aludra/faq-tab-answer` gains matching `displayMode`
  and `openByDefault` attributes; `displayMode` is duplicated onto each child (kept in sync by
  the parent's `edit.js`) because block context is not available inside `save()`.

### Changed
- `patterns/page-homepage.php` — pricing, services, reviews and FAQ are each now wrapped in
  `aludra/spine-section`, using the new style variants. Their standalone headings move into
  the spine column, and the pricing section's Nynaeve-specific font-size slugs (`3xl`, `lg`,
  `xs`) and per-element inline border/spacing styles are replaced by the shared scale and
  variant CSS. Pricing features are now a `core/list` with a CSS-drawn checkmark instead of
  paragraphs with a literal `✓` baked into the copy.
- `assets/placeholders/avatar.svg` — replaced the hand-drawn front-facing bust, which was
  drawn in cool greys (`#e5e7eb`/`#9ca3af`) that the palette contract set out to remove, with
  the eos-face icon from Blade UI Kit (MIT, credited in readme.txt) recoloured into Aludra's
  warm neutrals. No background disc, so the avatar takes on whatever surface it is dropped
  onto rather than stamping a fixed cream circle onto all of them.

### Fixed
- `.faq-tab-answer { display: none }` hid the entire FAQ in `native` mode: the rule exists so
  tabs/accordion can reveal one answer at a time via an `.active` class that `view.js` adds,
  and `view.js` deliberately never runs for native. Now scoped so `details.faq-tab-answer`
  stays visible.

## [2.22.0] - 2026-07-21

### Added
- `aludra/spine-section` — the editorial spine layout from the Aviendha redesign: a
  `minmax(0,15rem) minmax(0,1fr)` grid with a `position: sticky` label/heading/aside column
  on the left and section content on the right, collapsing to a single stacked column (sticky
  disabled) below 860px. Label/heading/aside are RichText attributes; content is InnerBlocks,
  so it wraps existing section blocks rather than replacing them. Optional `tint` background.
  The sticky offset is the `--aludra-spine-top` custom property (default 100px) rather than a
  hardcoded value, so a theme with a different masthead height can retune it.
  See `docs/aludra/AVIENDHA-REDESIGN-BLOCKS.md` §3 in the imagewize.com repo.

### Changed
- `patterns/page-homepage.php` — the "What We Do" section is now wrapped in
  `aludra/spine-section`, with its heading moved out of the `aludra/about` content and into
  the spine column.
- CLAUDE.md / AGENTS.md — running the pattern validator (`npm run validate`) is now a
  documented requirement for any PR touching `patterns/`, with the procedure for fixing a
  failure from the validator's own `savedContent` output. Neither file previously mentioned
  the validator, which is why mismatches accumulated unnoticed.
- `.gitignore` — ignore `sentinel-*.log.json` validator run logs.

### Fixed
- `patterns/page-homepage.php` failed block validation before this release (it fails on
  `main` as of 2.21.1). Accumulated mismatches: class ordering normalized by the editor
  (`alignfull is-style-night`), attributes explicitly set to their `block.json` defaults,
  `wp:image` `width`/`height` as numbers rather than `"26px"` strings plus stale `is-resized`
  classes, and paragraphs using the deprecated `"align":"center"` form instead of
  `"style":{"typography":{"textAlign":"center"}}`. The pattern body is now the editor's own
  serialization; all 9 patterns pass.

## [2.21.1] - 2026-07-21

Republish of 2.21.0 with no code changes. The `v2.21.0` tag was moved after
publication to include the carousel rail fixes, but Packagist does not follow a
moved tag — it kept serving the pre-fix commit, so `composer update` reported
"nothing to modify" while installing code without the fixes below. This tag
gives Packagist a version that resolves to the correct commit.

## [2.21.0] - 2026-07-21

### Added
- Carousel (`aludra/carousel`) gained an `engine` attribute (`slick` default / `rail`) — `rail`
  renders a zero-JS CSS scroll-snap track (`grid-auto-flow` + `scroll-snap-type: x mandatory`)
  instead of Slick's JS/data-attribute-driven slider. Part of the Aviendha redesign's carousel
  replacement (see `docs/aludra/AVIENDHA-REDESIGN-BLOCKS.md` §5 in the imagewize.com repo).
  Carousel block bumped to 1.1.0.

### Changed
- `patterns/page-homepage.php` — the "Our Clients" carousel now uses `engine: "rail"`.
- Slick Carousel assets (`slick.min.js`, `slick.css`, `slick-theme.css`) are no longer enqueued
  for pages whose only `aludra/carousel` blocks are in `rail` mode — the `wp_enqueue_scripts`
  gate now scans parsed post content (`aludra_blocks_have_slick_carousel()`) instead of just
  checking block presence via `has_block()`, so a rail-only page loads no jQuery/Slick at all.

### Fixed
- Carousel's frontend `view.js` unconditionally ran Slick's `JSON.parse()` on every carousel's
  `data-slick` attribute, which rail-mode carousels don't render — this threw and aborted
  jQuery's `.each()` loop, silently breaking any other Slick carousel on the same page. The
  script now skips Slick initialization for sliders with no `data-slick` attribute.

## [2.20.0] - 2026-07-21

### Added
- `aludra/load-waterfall` block — animated network load-time waterfall panel with an LCP
  marker, replacing the static desktop/mobile image pair in Hero Split's media slot.
  Site URL, badge, row labels, and the LCP label are editable via RichText; row
  timing/positions are fixed to match the reference design. Part of the Aviendha
  redesign (see `docs/aludra/AVIENDHA-REDESIGN-BLOCKS.md` §1 in the imagewize.com repo).
- `aludra/stat-rail` (parent) + `aludra/stat-item` (repeatable child) blocks — the dark
  full-width band of big-number stats sitting flush under the hero. Equal-width columns
  via CSS grid (`grid-auto-flow`) rather than a fixed `repeat(3, …)`, so the layout isn't
  locked to exactly 3 items. Hairline dividers use `color-mix` against the theme's base
  colour instead of `border-light`, which reads wrong on a dark band. Part of the
  Aviendha redesign (see `docs/aludra/AVIENDHA-REDESIGN-BLOCKS.md` §2).

### Changed
- `patterns/page-homepage.php` — hero-split's media slot now uses `aludra/load-waterfall`;
  `aludra/stat-rail` (3 default stats: `0.9s` good / `-71%` / `1 day`) added directly
  under the hero.
- `aludra/stat-rail` and `aludra/load-waterfall` no longer hardcode one-off
  `clamp()`/rem font sizes — both now reference Aviendha's named font-size scale
  (`var(--wp--preset--font-size--*)`, with a static rem fallback for themes missing a
  given slug), the same fallback-chain convention already used for colour and font-family
  presets. `stat-rail__num` in particular now resolves to the `base` tier (16px) instead
  of a large fluid clamp, matching the reference design's actual rendered size.

### Fixed
- `aludra/hero-split`'s `is-style-night` decorative bottom-edge "ember line" (`::after`)
  was designed for a lighter section following the dark hero; it read as a stray seam
  now that `aludra/stat-rail` sits flush underneath with the same dark background.
  Suppressed narrowly via `:has(+ .wp-block-aludra-stat-rail)` so other hero-split usages
  keep the line.

## [2.19.0] - 2026-07-21

### Added
- `docs/FONT-CONTRACT.md` — the font family slug contract (`primary`, `display`, `mono`)
  a theme must define to host Aludra, parallel to `docs/PALETTE-CONTRACT.md`.

### Changed
- Hero Split eyebrow now references the optional `mono` font family slug (falls back to
  a system mono stack on themes without it), matching the Aviendha redesign's
  eyebrow/label typography. Bumped to 1.3.0.

### Planned
- Continue importing the remaining Tier-A blocks from the Nynaeve theme (two-column-card, content-image-text-card, multi-column-content, related-articles, related-links, expect-list, case-studies), re-namespaced from `imagewize/*` to `aludra/*`. See `docs/PLAN-OF-ACTION.md` for the full gap analysis and import order.
- Roll the scroll-reveal utility and tilt attribute out to more blocks (`feature-cards`, `icon-grid`, `pricing-tiers`, `feature-list-grid`), then the gradient-overlay media card block. See `docs/CARD-EFFECTS-AND-SCROLL-ANIMATIONS.md` for the full phased plan.

## [2.18.0] - 2026-07-20

### Changed
- **Palette slug naming cleanup** — `primary-dark` renamed to `primary-alt` to match the
  `<family>-alt` tier naming used by other block themes (Ollie); updated in
  `hero-banner`, `cta-banner`, and `contact-section` block SCSS and `testimonial-grid`'s
  editor template defaults. `contrast-2` removed — it duplicated `secondary` (identical
  hex in both light and dark variations); the three mega-menu patterns
  (`mega-menu-image-links`, `mega-menu-featured-content`, `mega-menu-icon-features`) now
  reference `secondary` instead.
- `docs/PALETTE-CONTRACT.md` updated: required slug count 13 → 12, dark-variation
  reference table and notes updated to match. Elayne added alongside Aviendha as a
  maintained theme the contract applies to.
- **Dropped Nynaeve from Aludra's list of supported/maintained themes** (plugin
  description, README, CLAUDE.md, readme.txt). Nynaeve was never actually a live Aludra
  host — it has its own separate native block library and doesn't require the plugin —
  so this just corrects the docs to match reality. Nynaeve remains the historical source
  many blocks were ported from; see `docs/PLAN-OF-ACTION.md`.

## [2.16.0] - 2026-07-20

### Added
- **Hero Split content anatomy** (`aludra/hero-split`) — the hero's inner template and the Homepage
  pattern gained the remaining elements from the C2 "Night in the Waste" mockup: a small-caps
  eyebrow/kicker line with an accent dot (`hero-split__eyebrow`), a two-tone headline (`<em>` inside
  the title renders upright in `primary`, or a rose tint on the Night style), a secondary
  outline/ghost CTA (core `is-style-outline`, given usable defaults since core's outline style
  otherwise inherits light-on-light theme button colours), and a proof-point trust line
  (`hero-split__trust` with accent-coloured `hero-split__check` marks). Block version 1.2.0.

### Changed
- **Night style CTA contrast** — on the dark band the default button now brightens `primary` via
  `color-mix(in oklch, … 82%, white)` (hover settles back on solid `primary`), and the ghost CTA
  flips to a light translucent outline. Both respect author-picked colours via
  `:not(.has-background)` / `:not(.has-text-color)` guards.
- **Homepage pattern** (`aludra/page-homepage`) — hero now ships with the Night style
  (`is-style-night`) and the new eyebrow ("WordPress & WooCommerce"), highlighted headline
  ("Fast Sites. *Real Results.*"), "See Our Work" ghost CTA, and trust line.
- **Warm fallbacks** — `hero-split__lead` fallback changed from cool gray `#6b7280` to warm
  `#57534E` so the block degrades gracefully under themes that don't define `secondary`.

## [2.15.0] - 2026-07-20

### Added
- **"Night" block style for Hero Split** (`aludra/hero-split`) — a dark hero variant selectable from the editor's style picker. Dark `main` background with a soft radial glow mixed from `primary`, light `base` heading, translucent lead text, a primary-tinted glow on the CTA, stronger imagery shadow, and a thin "ember line" gradient along the bottom edge. All colours resolve from the active theme's palette via `color-mix()` (fallbacks are Aviendha's values), and `:not(.has-background)` / `:not(.has-text-color)` guards keep author-picked colours in charge. Block version bumped to 1.1.0.
- **Aviendha hero design mockups** (`designs/aviendha/`) — three self-contained HTML design explorations for the split hero (C1 "Sand & Rose", C2 "Night in the Waste" — the basis for the new Night style — and C3 "Threefold Land") plus a comparison index page.

## [2.14.0] - 2026-07-20

### Added
- **Shared scroll-reveal utility** (`assets/js/scroll-reveal.js`) — a small vanilla `IntersectionObserver` script that toggles `.is-revealed` on elements carrying `data-aludra-reveal`, fading/sliding them into view as they cross into the viewport. No jQuery, no Interactivity API — plain DOM + CSS classes. Enqueued conditionally in `aludra.php` (new `aludra_blocks_have_reveal_on_scroll()` helper recursively scans the current post's parsed blocks), so it's never loaded on pages without an opted-in block.
- **CTA Columns** (`aludra/cta-columns`) gained a "Reveal on scroll" Inspector toggle (`revealOnScroll` attribute) — the first block wired to the new utility, per Phase 1 of `docs/CARD-EFFECTS-AND-SCROLL-ANIMATIONS.md`. Motion respects `prefers-reduced-motion: reduce`.

## [2.13.0] - 2026-07-20

### Added
- **Service Intro** block (`aludra/service-intro`) — introductory text section for service pages with constrained-width editable paragraphs, ported and generalised from Nynaeve's `imagewize/service-intro`.
- **Service Detail Cards** block (`aludra/service-blocks`) — stacked, numbered service cards with a heading, description, and checklist, ported and generalised from Nynaeve's `imagewize/service-blocks`. Hardcoded colours (label blue, headings, body text, card borders) replaced with theme colour presets and fallbacks, matching the convention established by `feature-cards`/`icon-grid`; the source's `DM Serif Display` font reference was dropped in favour of `font-family: inherit` so the block stays theme-neutral.
- Both new blocks registered in the `aludra_enabled` defaults and the Settings → Aludra admin page.

### Documentation
- Split the root `README.md`'s long per-block "Block Details" section out into `docs/BLOCKS.md`; the README now keeps only the short one-line "Included Blocks" summary list and links out for full feature notes.
- Added `docs/README.md` as an index of the `docs/` directory, separating living documents (`PLAN-OF-ACTION.md`, `BLOCKS.md`, `BLOCK-CONSOLIDATION-AND-RENAMING.md`) from historical point-in-time notes (admin panel, mega menu, phase plans, translations, wp.org submission prep).
- Replaced the README logo with the Forkawesome sun icon (`assets/logos/f-sun.svg`), sourced from Blade UI Kit (Blade Icons, MIT License); the earlier "nightflower" mark colourways remain in `assets/logos/` as alternates. Credited in README.md/readme.txt.

## [2.12.0] - 2026-07-20

### Added
- Dedicated **"Aludra" block inserter category** (`block_categories_all` filter in `aludra.php`) — all 20 `aludra/*` blocks moved off the shared core `design`/`widgets` categories into their own group, so they're easy to find as a set in the inserter.
- Keywords added to `carousel`, `feature-list-grid`, `pricing-tiers`, `search-overlay-trigger`, and `slide` block.json files (previously empty, hurting inserter search discoverability).

### Changed
- **Pricing Tiers** block title changed from `"Pricing Tiers (3 Column)"` to `"Pricing Tiers"` — the column count was an implementation detail, not a user-facing distinction. Description updated to describe it as a multi-column comparison layout.

## [2.11.5] - 2026-07-19

### Fixed
- **Homepage pattern "Our Clients" carousel** (`patterns/page-homepage.php`) — the 2.11.4 fix used an inline `style="width:100%;height:auto"` on each client-mockup `<img>`, which is not an attribute Gutenberg's `core/image` `save()` produces, so the block failed validation the moment the pattern was re-inserted/re-saved in the editor. Replaced it with `"align":"full"` on the image blocks (`alignfull` class on the figure) — a first-class Gutenberg attribute that already carries the `width:100%;height:auto` CSS in core, and round-trips through the editor without a validation error. Verified with `wp-pattern-sentinel`.

## [2.11.4] - 2026-07-19

### Fixed
- **Homepage pattern "Our Clients" carousel** (`patterns/page-homepage.php`) — the five client-mockup SVG images had hardcoded `width`/`height` HTML attributes but no CSS forcing them to fill their slide, so they rendered at a fixed 320px wide regardless of the carousel's computed slide width, leaving large empty gaps next to each mockup. Added an inline `width:100%;height:auto` style to each image so it scales to fill the slide while keeping its aspect ratio.

## [2.11.3] - 2026-07-19

### Changed
- **Homepage pattern "Our Clients" carousel** (`patterns/page-homepage.php`) — replaced the five carousel slides, which all reused the same 6-petal Aludra logo mark recolored, with five distinct mini browser-window mockups of fictional client sites (spa, ecommerce store, design agency, bike shop, restaurant), each with its own palette, layout, and fake domain in the mocked url bar. New source SVGs live in `assets/clients/`. The bike shop and restaurant cards use the Tabler `bike` and Maki `restaurant-noodle` icons via Blade UI Kit (Blade Icons, MIT License) — see README/readme.txt Credits.

## [2.11.2] - 2026-07-19

### Changed
- **Hero Split placeholder art** (`assets/placeholders/photo.svg`) — replaced the generic gray "broken image" mountain icon with a signature illustration: a stylised browser/site card with a lightning badge and a rising result bar-chart, staying fully grayscale so it drops into any theme's palette without hardcoding brand colour. Used by `patterns/page-homepage.php` (desktop + mobile hero images).
- **Hero Split CTA button** (`blocks/hero-split`) — the button inside `.hero-split__ctas` now gets a directional arrow (CSS `mask`, `currentColor`, so it always matches the button's own text colour) that nudges on hover, plus a soft shadow and a 2px lift on hover/focus-visible. No new block attributes; existing patterns render the new styling automatically once rebuilt.

### Documentation
- **README.md** — added the five blocks introduced in 2.11.0 (`hero-split`, `about`, `services-block`, `review-profiles`, `cta-banner`) and the homepage page pattern to the "Included Blocks" list and "Block Details", none of which had been documented there.

## [2.11.1] - 2026-07-19

### Fixed
- **Homepage page pattern missing default margin styles** — `patterns/page-homepage.php`'s hand-authored markup omitted the `style="margin-top:0;margin-bottom:0"` inline style that `hero-split`, `about`, `cta-banner`, `services-block`, and `review-profiles` all default via `style.spacing.margin` in `block.json`. `wp pattern validate` (structural, PHP `parse_blocks()`) didn't catch this since it doesn't apply attribute defaults from `block.json`; a `wp-pattern-sentinel` Pass 3 run (real Gutenberg `save()`, browser-based) against the released v2.11.0 blocks did. See `docs/PLAN-OF-ACTION.md` §14 for the general lesson on hand-authoring pattern markup against block attribute defaults.

## [2.11.0] - 2026-07-19

### Added
- **Hero Split** (`aludra/hero-split`) — split-pane hero ported and generalised from imagewize.com's `acf/hero`, with heading, lead text, CTA button, and a desktop/mobile image pair. The desktop/mobile image swap is a pure CSS media-query toggle between two seeded `core/image` blocks — no JS — and both stay independently editable in the editor.
- **About Section** (`aludra/about`) — plain content block (heading, lead paragraph, offer list, closing paragraph) ported from Nynaeve's `nynaeve/about`, theme-adaptive.
- **Services Block** (`aludra/services-block`) — icon + heading + text card grid, two-per-row, ported from Nynaeve's `imagewize/services-block`. Icons resolve via the existing `aludra/icon` block-binding and bundled `assets/icons/*.svg`, the same mechanism as `feature-cards`/`icon-grid` — no dedicated SVG block needed.
- **Review Profiles** (`aludra/review-profiles`) — heading plus a three-up grid of round avatar photo and quote, ported and generalised from Nynaeve's `imagewize/review-profiles`. Hardcoded `#f97316` background replaced with `supports.color` and a preset-fallback chain; avatars ship as empty `core/image` placeholders with generic testimonial copy rather than real client photos/names.
- **CTA Banner** (`aludra/cta-banner`) — full-width call-to-action band (heading, lead text, button) ported and generalised from Nynaeve's `nynaeve/cta-block-blue`. Uses `supports.color.background`/`text` (native theme.json palette) plus a `var(--wp--preset--color--primary, #017cb6)`-style fallback chain, establishing the theme-adaptive colour convention the rest of this release's blocks reuse.
- **FAQ Tabs accordion mode** — `aludra/faq-tabs` gained a `displayMode: 'tabs' | 'accordion'` attribute with a `BlockControls` toolbar toggle and an `InspectorControls` panel. `'accordion'` runs the block's existing accordion layout (previously only the mobile fallback for the two-column tab layout) at every breakpoint instead of just below the mobile media-query threshold. Resolves the FAQ block-convergence decision from `docs/PLAN-OF-ACTION.md` §11.3 — no separate FAQ block needed.
- **Homepage page pattern** (`patterns/page-homepage.php`, slug `aludra/page-homepage`) — a full agency/service-business homepage assembled from this release's blocks (hero-split, about, carousel, cta-banner, pricing-tiers, services-block, review-profiles, faq-tabs in accordion mode), modelled on imagewize.com's homepage layout with generic placeholder copy. New `patterns/page-*.php` auto-discovery in `aludra.php`, mirroring the existing `mega-menu-*.php` loader, registers these with `blockTypes: ['core/post-content']` so they appear in the Site Editor's "choose a pattern" picker when creating a new page, in addition to the inserter.
- New `assets/placeholders/` directory (`photo.svg`, `avatar.svg`) — generic bundled placeholder art (no external image-service hotlinks) used by the homepage pattern's hero images and review avatars.
- `@imwz/wp-pattern-sentinel` added as a root dev dependency, with `validate`/`validate:new`/`validate:file`/`validate:clear-cache` npm scripts, for browser-based pattern validation against a local Trellis/Bedrock test site.

## [2.10.0] - 2026-07-14

### Added
- **Contact Section** (`aludra/contact-section`) — dark contact section ported from the Nynaeve theme (`imagewize/contact-section`), with an intro, a two-column info/details grid (email, response time, location via the `aludra/icon` binding), an "available for new projects" badge, and a Contact Form 7 shortcode card. Generalised to theme colour presets with fallbacks.
- **Hero Banner** (`aludra/hero-banner`) — dark full-width hero ported and generalised from Nynaeve's `imagewize/service-hero`, with an eyebrow badge, heading, lead text, and dual CTA buttons. Nynaeve's four hardcoded colour-scheme block styles (midnight/forest/violet/slate) were dropped in favour of theme colour presets with fallbacks, matching the rest of Aludra's ported blocks.
- New `icon-mail.svg` and `icon-search.svg` assets in `assets/icons/`, resolved via the existing `aludra/icon` binding.
- Both blocks registered in the `aludra_enabled` defaults and the Settings → Aludra admin page.

## [2.9.4] - 2026-07-13

### Fixed
- The Settings → Aludra page showed the "Settings saved." notice twice after saving. The page manually added its own notice on top of the one the Settings API already queues via `options.php`; the redundant manual notice has been removed.

### Security
- Added a direct-file-access guard (`if ( ! defined( 'ABSPATH' ) ) { exit; }`) to all eight `patterns/mega-menu-*.php` files, resolving the `missing_direct_file_access_protection` errors reported by Plugin Check. The pattern files ship in the distribution (mega-menu needs them), so excluding them from the check was not an option; the guard is a no-op when the files are loaded normally via `include`.

## [2.9.3] - 2026-07-13

### Changed
- Redesigned the Settings → Aludra page as a categorized, multi-column grid of block cards instead of a single-column checkbox list. Blocks are grouped into **Carousel**, **Interactive**, and **Marketing & Content** sections, each rendered in a responsive card grid with toggle switches, a function glyph, and the block's namespace.
- The page now renders its own markup rather than the Settings API `do_settings_sections()` form-table, while keeping the same `aludra_enabled[...]` field names so the save/sanitize path is unchanged.

### Added
- Live "enabled / total" counter in the settings header that updates as toggles change.
- Per-card dependency chips surfacing parent-child rules ("Requires Carousel" on Slide, "Requires FAQ Tabs" on FAQ Tab Answer); dependent toggles are disabled when their parent is off.
- `category` metadata on each block in `aludra_get_available_blocks()` and a new `aludra_get_block_categories()` helper defining category order and labels.

## [2.9.2] - 2026-07-13

### Fixed
- Settings → Aludra admin CSS/JS failed to enqueue because `plugins_url()` was called with a directory path instead of a file path, so the settings page rendered as an unstyled checkbox list.
- Child-block row indentation (Slide, FAQ Tab Answer) never applied because the CSS targeted `data-parent` on the table row instead of the checkbox.
- "Enable All" / "Disable All" skipped dependency/disabled-state styling for child block checkboxes.
- The frontend asset enqueue used an incomplete `aludra_enabled` default (only `carousel`), out of sync with the block-discovery default, so on a fresh install Testimonial Grid assets could fail to load before the option was saved.

### Changed
- Removed stale references to the unimplemented `aludra/nav-builder` block; Mega Menu can only be placed inside `core/navigation`.
- Updated `CLAUDE.md` and the plugin description header to reflect the full current block list (13 blocks, not 6).

## [2.9.1] - 2026-07-11

### Fixed
- Composer package description incorrectly read "Custom WordPress blocks for the Aludra theme"; Aludra is a theme-neutral shared block library used across Nynaeve, Elayne, and Aviendha (and any other WordPress theme), not tied to a single "Aludra theme". Description updated to match `aludra.php` and `readme.txt`.

## [2.9.0] - 2026-07-11

### Added
- Four more Tier-A blocks ported from the Nynaeve theme, re-namespaced `imagewize/*` → `aludra/*`:
  - **Pricing Tiers** (`aludra/pricing-tiers`) — three-column pricing comparison table with featured tier highlighting, built entirely from InnerBlocks and editable core blocks
  - **Testimonial Grid** (`aludra/testimonial-grid`) — grid of customer testimonials with metrics; automatically becomes a Slick Carousel on larger sets (4+ cards on desktop, 2+ on mobile), otherwise renders as a static grid
  - **CTA Columns** (`aludra/cta-columns`) — dual call-to-action cards with headings, descriptions, buttons, and a color-variant inspector control
  - **Feature List Grid** (`aludra/feature-list-grid`) — two-column grid of features with checkmarks and hover effects
- The four new blocks are registered in the `aludra_enabled` defaults and the Settings → Aludra admin page.

### Changed
- The conditional Slick Carousel asset loader (`wp_enqueue_scripts`) now fires for either `aludra/carousel` or `aludra/testimonial-grid`, so both blocks share the same vendored Slick library instead of loading it twice.
- Replaced the README logo with an original "nightflower" mark (a six-petal bloom in an ember-orange gradient) — a nod to the fireworks ("Nightflowers") made by the Guild of Illuminators in *The Wheel of Time*, Aludra's namesake. Five colourway variants are kept in `assets/logos/` for future swaps.

### Notes
- Continues the Tier-A import outlined in `docs/PLAN-OF-ACTION.md`; remaining Tier-A/B blocks will follow in later releases.

## [2.8.0] - 2026-07-10

### Added
- Three Tier-A blocks ported from the Nynaeve theme, re-namespaced `imagewize/*` → `aludra/*` and generalised for theme neutrality (theme colour presets referenced with fallbacks so any theme renders correctly):
  - **Feature Cards** (`aludra/feature-cards`) — responsive grid of feature highlight cards with icons, hover effects, and a section header
  - **Icon Grid** (`aludra/icon-grid`) — auto-fit grid of icon + text items with an eyebrow, title, and lead
  - **Trust Bar** (`aludra/trust-bar`) — inline bar of trust-signal items (icon + text) that wraps on mobile
- `aludra/icon` block binding source — resolves bundled SVG icons from `assets/icons/` at render time, so no absolute URLs are stored in content and icons survive site moves. Reusable by all current and future icon-based blocks.
- Bundled SVG icon set under `assets/icons/`, exposed to the block editor via `window.aludraIcons`.
- The three new blocks are registered in the `aludra_enabled` defaults and the Settings → Aludra admin page.

### Changed
- Upgraded `@wordpress/scripts` to `^32.6.0` across all blocks (ESLint 8 → 9 flat config, updated build tooling).
- Adopted the canonical block setup used by the current `@wordpress/create-block` scaffold: each block now declares the `@wordpress/*` packages it imports as dependencies (still externalised at build, so no bundle bloat), which is how ESLint resolves those imports without custom configuration.

### Fixed
- Resolved all lint violations surfaced by the ESLint 9 toolchain across existing blocks — duplicate imports, unused variables, shadowed variables, JSDoc parameter types, a forced-reflow expression, mega-menu interactivity global usage, and an editor accessibility fix in FAQ Tabs.

### Notes
- Continues the Tier-A import outlined in `docs/PLAN-OF-ACTION.md`; further Tier-A/B blocks will follow in later releases.

## [2.7.2] - 2026-07-10

### Changed
- Renamed the plugin from **Elayne Blocks** to **Aludra** — a theme-neutral shared block library for the Imagewize block themes (Nynaeve, Elayne, and the new Aviendha e-commerce theme). Block namespace changed from `elayne-blocks/*` to `aludra/*`; text domain (`aludra`), constants (`ALUDRA_*`), PHP namespace (`Aludra`), and language files updated to match.

### Notes
- Aludra is the direct continuation of the **Elayne Blocks** plugin (versions ≤ 2.7.1); the full history lives in that repository. Existing sites rendering `elayne-blocks/*` blocks will need a namespace migration — see `docs/PLAN-OF-ACTION.md`.

## [2.7.1] - 2026-03-17

### Fixed
- Block validation errors in all 5 built-in carousel patterns — carousel div classes and `data-*` attributes now match the `save` function output exactly
- Slide blocks in the Portfolio Showcase pattern had inline `style="width:Npx"` attributes that the save function never outputs
- Incorrect `speed:500` in pattern data-slick JSON; correct default is `300`
- Missing `lazyLoad:"ondemand"`, `data-dots-top`, `data-dots-bottom`, and all `data-arrow-*` attributes in carousel pattern HTML

## [2.7.0] - 2026-02-15

### Added
- Admin settings page under Settings → Aludra for block management
- Ability to selectively enable/disable individual blocks
- Checkbox controls for all 6 blocks (Carousel, Slide, Mega Menu, FAQ Tabs, FAQ Tab Answer, Search Overlay Trigger)
- Parent-child block dependency enforcement (Carousel→Slide, FAQ Tabs→FAQ Tab Answer)
- Bulk actions: "Enable All" and "Disable All" buttons
- Real-time JavaScript dependency handling in settings UI
- Confirmation dialogs when disabling parent blocks with dependencies
- Block descriptions and dependency warnings in settings UI
- Admin CSS and JavaScript for enhanced settings page interactivity

### Changed
- Block registration now respects admin settings (disabled blocks won't register)
- Carousel asset loading now checks both settings and block presence for optimization
- Settings stored persistently in WordPress options (`aludra_enabled`)

### Security
- Proper capability checks (`manage_options`) for settings access
- WordPress Settings API integration with automatic nonce handling
- Input sanitization and validation for all settings
- PHPCS WordPress coding standards compliance

### Documentation
- Added `docs/ADMIN-PANEL-PLAN.md` - Complete implementation plan
- Added `docs/ADMIN-PANEL-TESTING.md` - Comprehensive testing guide
- Added `docs/ADMIN-PANEL-IMPLEMENTATION.md` - Implementation summary

## [2.6.0] - 2026-02-15

### Changed
- Updated minimum WordPress version requirement from 6.7 to 6.9
- Updated minimum PHP version requirement from 7.3 to 7.4
- Fixed text domain consistency across all blocks (carousel, mega-menu, slide) from `aludra` to `aludra`

### Added
- Dutch translation files (nl_NL)
  - Added `languages/aludra-nl_NL.po` with complete Dutch translations
  - Added `languages/aludra.pot` template file for translation support
- Translation extraction script added to `.gitignore`
- Comprehensive documentation in `/docs` directory
  - Language files creation guide
  - Dutch translation summary
  - Plugin issues documentation

### Fixed
- Text domain consistency ensures proper translation loading across all blocks
- All blocks now correctly use `aludra` text domain for WordPress.org compatibility
- **WordPress.org compliance improvements:**
  - Security check now placed before namespace declaration (WordPress.org requirement)
  - `@package` tag moved outside main plugin header comment block
  - Plugin constants now defined immediately after security check

## [2.5.8] - 2026-01-21

### Changed
**Menu Template Part Patterns:**
- Register menu template part patterns without `templateTypes`, keeping menu categories and block type targeting intact for broader compatibility.

### Fixed
**Pattern Registration Compatibility:**
- Avoids using `templateTypes` in pattern registration for menu template parts to reduce editor compatibility issues.",

## [2.5.7] - 2026-01-21

### Fixed
**Mega Menu Mobile Responsiveness:**
- Fixed horizontal overflow on mobile using proper full-width positioning (left: 0, right: 0, width: 100%)
- Added box-sizing: border-box to ensure padding is included in width calculation
- Fixed close button positioning on mobile devices - now properly anchored at top-right corner
- Added overflow-y scrolling for mega menu panels on mobile to prevent content cutoff
- Improved z-index layering to ensure close button remains accessible above panel content
- Removed horizontal padding from services showcase pattern to prevent overflow",

## [2.5.6] - 2026-01-21

### Fixed
**Mega Menu Overlay Mode:**
- Fixed close button positioning in overlay mode - now anchored to bottom-right corner (20px from edges) instead of top-right
- Improved close button visibility and user experience on mobile devices

### Technical
- Optimized variable alignment in render.php for improved code readability
- Regenerated CSS build files with updated close button positioning",

## [2.5.5] - 2026-01-21

### Added
**Menu Template Part Area Registration:**
- Added plugin-level registration of 'menu' template part area for mega menu support
- Removes dependency on Aludra theme for mega menu functionality
- Allows template parts with area 'menu' to be created in any theme
- Makes mega menu block fully self-contained and theme-independent

**Mega Menu Pattern:**
- Added Services Showcase pattern (aludra/mega-menu-services-showcase)
- Three-column grid layout with nested card components
- Features service categories (Consulting, Development, Support) with sub-service links
- Sophisticated design with custom icons, rounded corners, and contrasting colors
- Responsive grid layout with minimum column width of 19rem",

## [2.5.4] - 2026-01-20

### Changed
**Pattern Separator Blocks:**
- Updated all mega menu patterns to use WordPress 6.7+ compatible separator format
- Removed inline opacity styles and custom background colors that caused block validation errors
- Separators now use `has-alpha-channel-opacity` class and inherit theme colors automatically

### Technical
**Documentation Updates:**
- Added Pattern Development Guidelines section to CLAUDE.md with separator block best practices
- Added Pattern Development section to AGENTS.md with WordPress 6.7+ compatibility notes
- Documented correct vs. incorrect separator formats to prevent future validation errors",

## [2.5.3] - 2026-01-20

### Added
**Mega Menu Icon Features Pattern:**
- Introduced a new "Icon Features" mega menu pattern with styled icon badges, headings, and short descriptions for feature highlights.

### Changed
**Mega Menu Pattern Styling Enhancements:**
- Refined list-based navigation patterns to use theme spacing presets, no-indent list styles, and consistent link colors for cleaner, more modern layouts.
- Added separators, heading size tweaks, and improved typography hierarchy across simple, three-column, multi-column, image-links, and featured-content patterns.
- Enhanced promotional blocks with bordered cards, padded containers, rounded images, and full-width buttons for stronger visual emphasis.

### Technical
**Pattern Documentation Updates:**
- Updated the mega menu pattern guidance to emphasize semantic list usage for navigation and reserve special content layouts for promotional sections.
- Clarified list styling recommendations and expanded notes on featured content use cases.

**Release Workflow:**
- Added the release script to `.gitignore` to keep local release tooling out of version control.",

## [2.5.2] - 2026-01-19

### Added
- PHP CodeSniffer (PHPCS) configuration with WordPress coding standards
- GitHub Actions workflow for automated WPCS checks on pull requests
- Composer scripts for code quality: `composer lint`, `composer wpcs:scan`, `composer wpcs:fix`
- PHP parallel lint for syntax validation
- PHPCompatibility checks for PHP version compatibility

### Changed
- Added `phpcs.xml.dist` with WordPress coding standards configuration
- Updated composer.json with development dependencies: php-parallel-lint, phpcompatibility-wp
- Added phpcs.xml to .gitignore to allow local configuration overrides

### Fixed
- WordPress coding standards compliance in mega-menu render.php (equals sign alignment, comment punctuation)
- PHPCS workflow now properly excludes patterns directory from checks

## [2.5.1] - 2026-01-19

### Documentation
- Updated credits in README.md and readme.txt to accurately reflect substantial enhancements to both Mega Menu and Carousel blocks
- Clarified that Mega Menu implementation is approximately 181% larger than original HM Mega Menu Block with extensive additional features
- Clarified that Carousel block is completely reimplemented using Slick Carousel (vs original Swiper.js) with distinct feature set

## [2.5.0] - 2026-01-19

### Added
- Mega menu dropdown spacing control with configurable range (0-48px, default 16px)
- Mega menu dropdown maximum width control with slider (300-1600px range, default 600px)
- Mega menu "Use Full Width" option to align dropdown with navigation container width
- Mega menu JavaScript-based automatic positioning for full-width dropdowns

### Changed
- Mega menu default dropdown spacing increased from 8px to 16px for better visual separation
- Mega menu dropdown width now uses CSS variables for flexible, theme-agnostic control (desktop only, mobile remains full-width)
- Mega menu full-width mode uses JavaScript to automatically calculate position based on navigation container
- Mega menu full-width dropdowns now use `position: fixed` for consistent viewport positioning

### Fixed
- Mega menu full-width dropdown positioning now automatically aligns with navigation container without manual offset adjustments
- Mega menu full-width dropdowns properly position on window resize
- Mega menu full-width dropdowns recalculate position when menu opens to account for page scroll

## [2.4.1] - 2026-01-19

### Changed
- Mega menu block now only supports dropdown and overlay layout modes (removed sidebar and grid modes)
- Mega menu dropdown positioning improved with minimum width of 600px for better content display
- Mega menu documentation updated to reflect simplified layout options
- Backdrop blur effect now only available for overlay mode

### Fixed
- Mega menu dropdown width calculation now uses `min-width` instead of `max-content` for consistent sizing
- Mega menu mobile positioning improved to handle viewport constraints better

### Documentation
- Updated mega menu README with accurate layout mode descriptions
- Added comprehensive mega menu pattern improvements proposal document
- Simplified CLAUDE.md to reflect current layout mode support

## [2.4.0] - 2026-01-18

### Added
- Mega menu block now supports multiple layout modes: dropdown, overlay, sidebar, and grid
- Mega menu template part integration using WordPress template parts for content management
- Six pre-built mega menu patterns (simple list, three column, icon grid, featured content, image links, multi-column)
- Mega menu animation controls with fade, slide, scale, and slide-fade effects
- Mega menu icon support with Dashicons picker and custom SVG options
- Mega menu hover activation option for dropdown and grid modes
- Mega menu styling controls including box shadow, border radius, border width/color, and backdrop blur
- Mega menu responsive controls with customizable mobile breakpoint and mobile mode toggle
- Mega menu dropdown alignment options (left, right, center)
- Mega menu README documentation for usage and theme integration

### Changed
- Mega menu block enhanced with additional layout modes, patterns, and improved editor controls
- Mega menu editor interface reorganized with improved layout picker and animation controls
- Mega menu now requires theme integration with 'menu' template part area registration
- Mega menu positioning system improved with better dropdown, overlay, sidebar, and grid calculations
- Mega menu mobile behavior enhanced with responsive breakpoint support

### Fixed
- Mega menu mobile positioning now correctly handles viewport constraints
- Mega menu template part selection properly scoped to theme namespace
- Mega menu Interactivity API initialization improved for reliable state management

### Documentation
- Added comprehensive mega menu README with usage guide and theme integration requirements
- Updated CLAUDE.md with detailed mega menu architecture and template part workflow
- Added multiple planning documents for mega menu enhancement phases

## [2.3.1] - 2026-01-16

### Documentation
- Added CONTRIBUTING.md with build, linting, and testing guidance
- Simplified README by removing build instructions and duplicate changelog content

## [2.3.0] - 2026-01-16

### Added
- Advanced carousel features: thumbnail navigation, center mode with peek, variable width slides, lazy loading, and expanded adaptive height controls
- Carousel arrow customization with multiple SVG styles, background shapes, sizes, and custom SVG support
- Five carousel block patterns (Hero, Testimonial, Product Gallery, Portfolio, Team Members)
- Unique block icons for Carousel and Slide
- Slick font assets for carousel UI compatibility

### Changed
- Carousel styling for thumbnails, dots, RTL layouts, and responsive behavior
- Carousel editor controls reorganized with toolbar toggles and grouped panels

### Fixed
- Active dot visibility now remains filled when not hovered
- Thumbnail navigation edge cases (enable checks, arrows off)

### Documentation
- Added Hybrid Enhancement Strategy documentation
- Updated carousel enhancement progress and feature details
- Updated README with carousel feature highlights (thumbnails, arrow customization, patterns)

## [2.2.3] - 2026-01-16

### Documentation
- Added proper attribution for Carousel Block plugin by Virgiliu Diaconu to Credits section in README.md and readme.txt
- Acknowledged original work from https://wordpress.org/plugins/carousel-block/ that the carousel block is based on

## [2.2.2] - 2026-01-15

### Fixed
- WordPress.org plugin repository compliance
  - Fixed text domain consistency: all blocks now use `aludra` instead of mixed `imagewize`, `aludra`, etc.
  - Added ABSPATH security check to mega-menu render.php
  - Updated `load_plugin_textdomain()` hook from `plugins_loaded` to `init` (best practice)
  - Added proper function prefixes: `aludra_allow_additional_mime_types` and `aludra_fix_media_display`
  - Added `@package Aludra` tag to main plugin file header
  - Fixed PHP opening tag formatting in mega-menu render.php
  - Created `/languages/` folder for translation files
  - Removed deprecated `load_plugin_textdomain()` call (WordPress 4.6+ auto-loads translations for WordPress.org plugins)
  - Fixed global function prefix: `moiraine_mega_menu_block_init` → `aludra_mega_menu_block_init`
- Updated carousel block ALLOWED_BLOCKS constant from `imagewize/slide` to `aludra/slide`

### Changed
- All text strings now use consistent `aludra` text domain for proper translation support
- Function names now properly prefixed to avoid conflicts
- `.distignore` file updated to exclude `AGENTS.md` from WordPress.org distribution
- Plugin Check workflow now builds distribution directory before checking to respect `.distignore` exclusions

### Documentation
- Added Git Commit Guidelines to CLAUDE.md (never mention AI tools in commits)
- Added Version Management section to CLAUDE.md (synchronize CHANGELOG.md, readme.txt, and aludra.php)

## [2.2.1] - 2026-01-15

### Added
- WordPress.org plugin repository infrastructure
  - `readme.txt` file following WordPress.org plugin readme standards
  - `.distignore` file for excluding development files from distribution
  - GitHub Actions workflow for automated plugin release zip creation
  - GitHub Actions workflow for WordPress plugin quality checks
  - Comprehensive plugin documentation including FAQ, installation, and third-party library credits

### Changed
- Plugin now ready for WordPress.org submission and distribution
- Automated release process via GitHub releases

## [2.2.0] - 2026-01-07

### Added
- Search Overlay Trigger block (`aludra/search-overlay-trigger`)
  - Clickable search icon that opens full-screen search overlay
  - Customizable overlay background color (with alpha transparency support)
  - Customizable search bar border color
  - Customizable close button color
  - Smooth fade-in/scale animations for overlay appearance
  - Auto-focus on search input when opened
  - Close via X button, backdrop click, or Escape key
  - Body scroll lock when overlay is active
  - Responsive design with mobile-optimized layout
  - Backdrop blur effect for visual depth
  - Vanilla JavaScript (no dependencies)
  - Accessibility features (ARIA labels, keyboard support)

## [2.1.11] - 2025-12-31

### Added
- Repository logo with golden gradient (matching Aludra's lily sigil theme from Wheel of Time)
- Logo displayed in README header

### Changed
- Updated README with centered logo at top
- Added icon credit to Blade UI Kit in README credits section

## [2.1.10] - 2025-12-24

### Fixed
- Carousel block frontend initialization now uses correct CSS class selector `.wp-block-aludra-carousel` (was incorrectly using `.wp-block-imagewize-carousel`)
- Carousel slides now properly initialize and function on frontend (sliding, arrows, dots navigation)

## [2.1.9] - 2025-12-24

### Changed
- FAQ Tabs block now uses different arrow icons for desktop vs mobile layouts
- Desktop tabs use right-pointing arrow (indicates content appears to the right)
- Mobile accordion uses down chevron when closed and up chevron when open (standard accordion pattern)

### Fixed
- Improved visual communication of FAQ Tabs block interaction patterns
- Arrow directions now match UI conventions (tabs vs accordions)

## [2.1.8] - 2025-12-24

### Fixed
- FAQ Tabs block arrow direction now matches content layout on desktop (points right instead of down)
- Desktop tabs maintain right-pointing arrow when active, indicating content direction
- Mobile accordion arrows still rotate down when expanded for proper accordion UX

## [2.1.7] - 2025-12-24

### Added
- FAQ Tabs block now includes default demo content for answers
- FAQ Tab Answer block template includes two paragraphs of professional placeholder text
- Three default FAQ questions now pre-populate with comprehensive demo content about services, project timelines, and unique approach

### Changed
- FAQ Tab Answer InnerBlocks template updated from placeholder-only to content-populated paragraphs

## [2.1.6] - 2025-12-24

### Changed
- FAQ Tabs block now defaults to wide alignment

### Fixed
- Corrected default alignment implementation to explicitly set align attribute via useEffect hook in Edit component, working around WordPress Gutenberg limitation where default attribute values don't get serialized to block markup (previous implementations in 2.1.4 and 2.1.5 relied on block.json defaults which don't force attribute serialization)

## [2.1.5] - 2025-12-24

### Changed
- FAQ Tabs block alignment default (reverted - incorrect implementation using supports.default)

## [2.1.4] - 2025-12-24

### Changed
- FAQ Tabs block alignment default (reverted - incorrect implementation)

## [2.1.3] - 2025-12-24

### Changed
- FAQ Tabs block now uses mobile accordion layout on viewports ≤ 781px
- Answers now appear directly below their questions on mobile (instead of in separate column)
- Mobile accordion allows independent expand/collapse for each FAQ item
- Desktop maintains two-column tab layout with answers on the right
- Added smooth slide-down animation for mobile accordion expansion
- Viewport resize automatically switches between desktop tabs and mobile accordion

### Fixed
- Mobile UX improved: users no longer need to scroll past all questions to see answers

## [2.1.2] - 2025-12-23

### Added
- Contributor guidelines in `AGENTS.md`

### Changed
- FAQ Tabs editor questions are now inline-editable with RichText
- FAQ Tabs layout spacing and mobile overflow handling improved

## [2.1.1] - 2025-12-23

### Changed
- **BREAKING:** Restructured FAQ Tabs block to use parent-child InnerBlocks pattern
  - FAQ Tabs block (`aludra/faq-tabs`) now uses InnerBlocks instead of attribute-based storage
  - Content is now stored in child blocks rather than block attributes
  - Users will need to recreate existing FAQ Tabs blocks with the new structure

### Added
- FAQ Tab Answer block (`aludra/faq-tab-answer`)
  - Child block for individual FAQ answers with InnerBlocks support
  - Accepts any block content (paragraphs, images, buttons, etc.) for rich FAQ answers
  - Editable question text and answer title
  - Parent constraint (only works inside FAQ Tabs block)
  - Full formatting control over answer content

### Fixed
- FAQ Tabs frontend JavaScript rewritten to work with block-based content structure
- Tab navigation now dynamically generated from child blocks on page load

## [2.1.0] - 2025-12-23

### Added
- FAQ Tabs block (`aludra/faq-tabs`)
  - Interactive FAQ section with vertical tab navigation
  - Dynamic content display with smooth transitions
  - Configurable questions, titles, and descriptions
  - Customizable call-to-action button
  - Responsive design with mobile-optimized layout
  - Frontend interactivity powered by vanilla JavaScript
  - Supports WordPress color and spacing controls

## [2.0.0] - 2025-12-23

### Changed
- **BREAKING:** Renamed project from "Moiraine Blocks" to "Aludra"
- **BREAKING:** Updated all block namespaces from `moiraine/` and `imagewize/` to `aludra/`
  - `moiraine/mega-menu` → `aludra/mega-menu`
  - `imagewize/carousel` → `aludra/carousel`
  - `imagewize/slide` → `aludra/slide`
- **BREAKING:** Updated text domain from `moiraine-blocks` to `aludra`
- **BREAKING:** Updated PHP namespace from `MoiraineBlocks` to `Aludra`
- Updated composer package name from `imagewize/moiraine-blocks` to `imagewize/aludra`
- Updated all CSS class names to use `aludra` instead of `moiraine` or `imagewize`
- Updated plugin file name from `moiraine-blocks.php` to `aludra.php`
- Updated GitHub repository URLs to point to `aludra`
- Updated all references to "Moiraine theme" to "Aludra theme"

### Migration Guide
This is a major breaking release. Sites using the previous version will need to:
1. Deactivate and delete the old `moiraine-blocks` plugin
2. Install and activate `aludra`
3. Update any theme template parts that reference the old block names
4. Update custom CSS that uses the old class names

## [1.2.0] - 2025-11-16

### Added
- Adaptive Height option in carousel block to automatically adjust carousel height to match current slide height
- ToggleControl for Adaptive Height in carousel block editor settings with helpful description

### Changed
- Updated carousel block to include adaptiveHeight attribute in Slick carousel configuration

## [1.1.0] - 2025-11-14

### Added
- Carousel block frontend view script for Slick initialization
- Slick Carousel library files (CSS and JS) vendored in carousel block directory
- ViewScript support in carousel block.json for proper frontend asset loading

### Changed
- Improved carousel block asset loading with dedicated view.js file
- Excluded PR creation script from repository

### Fixed
- Carousel block now properly initializes Slick on the frontend with custom arrow colors and dot positioning

## [1.0.1] - 2025-11-14

### Added
- GPL-3.0 LICENSE.md file with full license text

### Changed
- Updated carousel block namespace from `moiraine/carousel` to `imagewize/carousel` for consistency
- Updated package namespace to `imagewize/moiraine-blocks` in composer.json
- Updated composer package type and metadata for better Packagist compatibility

## [1.0.0] - 2025-11-14

### Added
- Initial release of Moiraine Blocks plugin
- Mega Menu block (`moiraine/mega-menu`)
  - WordPress Interactivity API integration
  - Template part support for dynamic menu content
  - Keyboard navigation support (Escape key to close)
  - Outside-click dismissal
  - Focus management
  - Customizable styling options
- Carousel block (`imagewize/carousel`)
  - Slick Carousel integration
  - Responsive breakpoint configuration
  - Customizable slides to show/scroll
  - Arrow and dot navigation options
  - Custom arrow color support
  - Touch/swipe support
- Slide block (`imagewize/slide`)
  - InnerBlocks support for flexible content
  - Parent constraint (only works inside Carousel block)
  - Unique slide ID generation
- Conditional asset loading (Slick Carousel only loads when carousel block is used)
- SVG and WebP upload support in media library
- Translation support with text domain `moiraine-blocks`
- Composer support for installation via Packagist

### Changed
- Migrated blocks from Moiraine theme to standalone plugin (WordPress.org theme review compliance)
