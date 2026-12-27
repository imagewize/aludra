=== Aludra ===
Contributors: rhand
Tags: patterns, page-builder, blocks, sections, landing-page
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.49.0
License: GPL v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Ready-made sections and full page layouts for the WordPress block editor. No second editor, no shortcodes, any block theme.

== Description ==

Aludra is a page builder for the WordPress block editor — not a separate editing app bolted on top of it. 36 native blocks, 22 ready-made sections, 8 whole page layouts and 5 headers and footers, built and edited in the editor you already have. No shortcodes, no proprietary markup, and nothing that turns into a wall of broken tags the day you switch it off.

A theme gives you the palette, the type and a default header and footer; Aludra gives you everything between them — the bands a page is actually made of: heroes, stat rails, trust bars, feature grids, pricing tiers, comparison tables, FAQs, reviews, contact sections and CTA bands — plus headers and footers to swap in when the theme's own are not enough.

That holds whatever the site is for. The same sections build a portfolio, a services site, a one-page launch, or a straightforward online presence for a business — the bands are the same, the copy is not.

You rarely start from an empty block. You pick a section — a hero that already has its eyebrow, heading, lead and buttons, in the right style variation — drop it in and replace the copy. Or you pick a whole page pattern and delete the parts you do not need.

= What you get =

* **21 section patterns** — one page band each, grouped into Heroes, Proof, Features & Services, Layout and Convert. Every content block has one
* **8 page patterns** — homepage, landing, service, services overview, pricing, about, team and contact, offered when you create a new page
* **5 header and footer patterns** — a header with a mega menu, a dark header with social icons and full-screen search, a shop header with account and mini cart (WooCommerce), a four-column link footer and a footer with a call-to-action band. Select the header or footer in the Site Editor and choose Replace to use one, in any block theme
* **Store features for WooCommerce** — quick view on product cards, live product search and suggestions in the mini cart. On by default for the Winespring theme and its child themes; switch them per theme under Settings → Aludra → Store
* **36 blocks** — grouped into six inserter categories that follow the order a page gets built in, and individually enable/disable-able under Settings → Aludra
* **13 more patterns** — five pre-configured carousels and eight mega menu layouts for menu template parts
* **Show or hide any section per device** — every Aludra block works with the block editor's own visibility controls, so a band can be hidden on mobile, tablet or desktop (WordPress 7.0 and later). No extra markup or scripts: core adds one class and one media query
* **Different styles per device** — on WordPress 7.1 and later, switch the editor's preview to Tablet or Mobile and change a block's spacing, colours or typography for that device only. Works on every Aludra block with those settings
* **Section colours** — give a section, or a Group around several, one of four colour schemes from the Styles tab: Page, Tint (a tinted band), Invert (a dark band) or Brand. Everything inside follows, buttons and links included, and every scheme is made from your theme's own colours

= Building a site with Aludra =

That division is the whole idea, and **Aviendha** (https://github.com/imagewize/aviendha) is the theme built to it — a starter FSE theme developed alongside this plugin that ships no blocks or patterns of its own and composes its pages entirely from Aludra sections. **Ixian** (https://github.com/imagewize/ixian) is the opinionated sibling: forked from Aviendha, with finished page patterns for service businesses and SaaS, every one of them built from Aludra blocks.

None of that is required. Aludra works with any FSE, block, or classic theme. Themes that use Aviendha's colour names fit as they are; on other themes, Twenty Twenty-Five and its dark style variations included, Aludra maps its colours onto the theme's own palette, and you can pick the brand colour under Settings → Aludra → Start.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/aludra` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Blocks will be automatically available in the Gutenberg editor.
4. For Mega Menu: Place inside a Navigation block to use the mega menu functionality.
5. For Carousel: Add a Carousel block, then add Slide blocks inside it.

== Frequently Asked Questions ==

= Can I hide a section on mobile? =

Yes. On WordPress 7.0 and later, select the block and use the editor's Show / Hide setting to pick the devices it should be hidden on. This is the block editor's own visibility setting, so it works the same on Aludra blocks as on core blocks. The breakpoints come from your theme (480px and 782px by default).

= Can I change my theme's header or footer? =

Yes, in any block theme. In the Site Editor, select the header or footer, choose **Replace** and pick one of Aludra's: Header: Mega Menu, Header: Search and Social, Header: Store (with WooCommerce), Footer: Link Columns or Footer: Call to Action. They use your theme's colours and fonts, and drop extras such as the social icons or the call-to-action button on phones with the block editor's own visibility setting. For the mega menu header, pick the menu's template part in the Mega Menu block's settings.

= Can I put a section on a dark or brand-coloured band? =

Yes. Select the section, or a Group block around several sections, open the Styles tab and choose a scheme under **Section colours**: Tint swaps the page and tint colours, Invert reverses the page colours (a dark band on a light theme, a light band on a dark style variation), and Brand puts the section on your brand colour. Every block inside follows, including buttons, links and cards, because the scheme changes the theme's colours for that section only. Page removes the scheme again. It works alongside a block's own styles, such as the pricing table's Cards and Spec sheet.

= Can a section look different on mobile? =

Yes, on WordPress 7.1 and later. Switch the editor's preview (the Desktop menu in the top bar) to Tablet or Mobile and turn on styling for that device; spacing, colour and typography changes then apply to that device only. This is the block editor's own feature and works on every Aludra block that has those settings.

= Does this plugin work with any theme? =

Yes, with any WordPress theme: FSE, block, or classic. Aludra names its colours the way the Imagewize themes (Aviendha, Elayne) and Ollie-based themes do. When a theme does not define one of those colours, Aludra derives it from the theme's own palette: the brand colour is the first colour in the palette that your background colour reads well on, and tints, borders and muted text are blends of your background and text colours. A theme's own colours are never overridden. To use a different brand colour, pick one of your theme's colours under Settings → Aludra → Start.

= How do I build the blocks from source? =

The blocks share one npm workspace. Install once from the repository root, then build:

```
npm ci
npm run build --workspaces --if-present
npm run build --workspace=blocks/carousel
```

The first build command builds every block, the second just one. For development mode with watch: `npm start --workspace=blocks/[block-name]`

= Are the build files included? =

Yes, the `build/` directories are committed to the repository for Packagist distribution, so users get working blocks without needing to run build commands.

= Can I customize the carousel settings? =

Yes. A new carousel starts as a scroll rail: a swipeable row of slides that loads no JavaScript. Switch the Engine setting in the sidebar to Slider for arrows, dots, autoplay, center mode and thumbnail navigation; that engine uses Slick Carousel and loads jQuery only on pages where such a carousel appears.

= Does the Mega Menu work with keyboard navigation? =

Yes, the mega menu block includes full keyboard navigation support, outside-click dismissal, and proper focus management for accessibility.

= What is the WordPress Interactivity API? =

It's WordPress's official frontend reactivity system. The mega menu block uses it for modern, reactive user interactions without heavy JavaScript frameworks.

= What blocks are included, and how are they built? =

**Mega Menu Block**
* Create dropdown mega menus with rich content
* Can only be placed inside a core/navigation block
* Uses WordPress Interactivity API for frontend state management
* Features click/keyboard navigation, outside-click dismissal, and focus management
* Supports template part integration for complex menu layouts
* Server-side rendering for dynamic content

**Carousel Block**
* Build beautiful, responsive image and content carousels
* Powered by Slick Carousel library (1.8.1)
* Parent block that only accepts Slide blocks as children
* Assets loaded conditionally only when carousel is present on page
* Fully customizable carousel settings
* Top and bottom margin and the gap between slides set from the block's Spacing panel

**Slide Block**
* Individual slides for use within Carousel blocks
* Uses InnerBlocks to accept any block content
* Can only exist inside Carousel parent (enforced via parent constraint)
* Flexible content options - images, text, buttons, or any WordPress blocks

**FAQ Tabs Block**
* Interactive FAQ section with vertical tab navigation and dynamic content display
* Inline-editable questions via RichText, responsive mobile accordion layout
* Three display modes: tabs (desktop tabs / mobile accordion), accordion (stacked everywhere), and native (real <details>/<summary> elements — no JavaScript, and browser find-in-page can expand a closed answer)
* Parent of the FAQ Tab Answer block

**FAQ Tab Answer Block**
* Individual answer child block for FAQ Tabs, with InnerBlocks for rich content
* Editable question (tab label) and answer title
* Only valid inside the FAQ Tabs block

**Search Overlay Trigger Block**
* Search icon that opens a full-screen search overlay with smooth animations
* Customizable overlay, search-bar, and close-button colors
* Auto-focus, body scroll lock, and multiple close methods (X, backdrop, Escape)

**Feature Cards Block**
* Responsive grid of feature highlight cards with SVG icons and a section header
* Icons resolved via the reusable aludra/icon binding
* Theme color presets with fallbacks, so it renders correctly on any theme

**Icon Grid Block**
* Auto-fit grid of icon + text items with an eyebrow, title, and lead
* Icons resolved via the aludra/icon binding
* Theme color presets with fallbacks

**Trust Bar Block**
* Inline bar of trust-signal items (icon + text) that wraps on mobile
* Icons resolved via the aludra/icon binding
* Theme color presets with fallbacks

**Pricing Tiers Block**
* Three-column pricing comparison table with featured tier highlighting
* Built from InnerBlocks so every price, feature, and button is fully editable
* Two styles: separate cards (default) or a single bordered spec sheet split by internal hairlines, with the featured tier marked by a thin accent bar

**Testimonial Grid Block**
* Grid of customer testimonials with metrics
* Automatically becomes a Slick Carousel on larger sets (4+ cards on desktop, 2+ on mobile), otherwise renders as a static grid
* Shares the same Slick Carousel assets as the Carousel block — no duplicate library loaded

**CTA Columns Block**
* Dual call-to-action cards with headings, descriptions, and buttons
* Color variant control via the block inspector
* Optional "Reveal on scroll" entrance animation, fading and sliding the section into view

**Feature List Grid Block**
* Two-column grid of features with checkmarks and hover effects

**Contact Section Block**
* Dark contact section with an intro, a two-column info/details grid, and a Contact Form 7 form card
* Contact details (email, response time, location) rendered via the aludra/icon binding
* Theme color presets with fallbacks, so it renders correctly on any theme

**Hero Banner Block**
* Dark full-width hero with an eyebrow badge, heading, lead text, and dual CTA buttons
* Theme color presets with fallbacks, so it renders correctly on any theme

**Hero Photo Block**
* Full-bleed photo hero: the photo fills the band edge to edge, with the eyebrow, heading, lead text and buttons over it
* The photo is a regular Image block, so alt text, responsive sizes and the media library work as usual
* Light, medium or strong overlay tinted with the theme's dark colour, or none for dark text on a light photo
* Text bottom left, middle left or centred, and optionally below the photo on phones and tablets

**Load Waterfall Block**
* Animated network load-time waterfall panel with an LCP marker, for hero sections that need to show off site speed
* Site URL, badge, row labels, and the LCP label are editable via RichText; row timing/positions are fixed to match the reference design
* Respects prefers-reduced-motion

**Stat Rail Block**
* Full-width band of big-number stats with captions, for the seam between a hero and the rest of the page
* Equal-width columns via CSS grid, so the layout isn't locked to a fixed item count
* Dark band by default, with a "Light band" style for light-ground themes — both draw their colors from the active palette
* Built from InnerBlocks — add or remove stat items freely; parent of the Stat Item block

**Stat Item Block**
* Single big-number stat with a caption, used inside Stat Rail
* Optional "highlight" toggle to render the number in the theme's accent color
* Number and caption colors set independently from the theme palette, or a custom value
* The number can render as a heading (H1-H6) where the rail is a real section of the page, or as plain text (the default)
* Only valid inside the Stat Rail block

**Spine Section Block**
* Page section with a sticky label/heading/aside column on the left and its content on the right
* Wraps any block as its content — nested Aludra section blocks have their own page shell suppressed so both columns align
* Collapses to a single stacked column (sticky disabled) below 860px
* Optional tinted background, and a tunable sticky offset via the --aludra-spine-top custom property

**Inline SVG Block**
* An inline SVG illustration from a file in the active theme or from pasted markup, printed on the server
* Sanitised on every render: scripts, event handlers, links, embedded images and foreignObject are removed
* Keeps the page's web fonts and currentColor, unlike an image; an optional label gives it an accessible name, otherwise it is decorative
* Use it instead of a Custom HTML block in patterns: since WordPress 7.1 a Custom HTML block in a pattern loses its content in the editor

**Key Features**

* **Theme Neutral** - Works with any WordPress theme; uses theme color presets with fallbacks
* **Performance Optimized** - Conditional asset loading (Slick Carousel only loads when needed)
* **WordPress Interactivity API** - Modern reactive frontend for mega menu
* **Parent-Child Relationships** - Carousel → Slide hierarchy enforced for better UX
* **Dynamic Block Discovery** - Automatically discovers and registers all blocks at runtime
* **Translation Ready** - Full internationalization support with text domain

**Technical Highlights**

* Follows WordPress block development best practices
* Each block has isolated dependencies for independent versioning
* Block metadata in block.json is single source of truth
* Build tooling via @wordpress/scripts (Webpack, Babel, etc.)
* Server-side rendering support (mega-menu)

**Requirements**

* WordPress 7.0 or higher
* PHP 7.4 or higher
* Works with any WordPress theme (FSE, block, or classic)

**Block Structure**

Each block follows standard WordPress block structure:
* `src/block.json` - Block metadata and configuration
* `src/index.js` - Registration entry point
* `src/edit.js` - React editor component
* `src/save.jsx` - Frontend output markup
* `src/view.js` - Frontend interactivity (optional)
* `src/render.php` - Server-side rendering (optional)
* `src/editor.scss` - Editor-only styles
* `src/style.scss` - Frontend + editor styles

== Screenshots ==

1. Hero Split section with a Stat Rail directly beneath it
2. Pricing Tiers section — three plans with the featured tier highlighted
3. Services section — numbered, icon-led service rows beside a sticky heading
4. Client reviews section — three testimonial cards
5. FAQ section with the first answer expanded

== Changelog ==

= 2.49.0 =
* Changed: themes can restyle 17 blocks without !important. The blocks look the same, but a theme rule with higher specificity now wins, and a colour, size or spacing picked on an inner block now applies where the block used to override it.

= 2.48.3 =
* Fixed: About, Contact Section, CTA Columns, Feature List Grid and Hero Banner have the same layout and colors in the editor as on the site. The site itself looks the same.

= 2.48.2 =
* Fixed: the Comparison Row, Testimonial Grid, Hero Split, Spine Section, Icon Grid and Service Blocks blocks now have the same layout in the editor as on the site. In the first three, items that belong side by side were stacked. The site itself looks the same.
* Fixed: eight more blocks no longer have a different padding in the editor than on the site.

= 2.48.1 =
* Fixed: the Hero Photo and Split Section blocks now have the same layout in the editor as on the site. The photo was small and behind the text, and the two panes were stacked. The site itself looks the same.

= 2.48.0 =
* Added: the Hero Photo block can leave out its overlay, for dark text on a light photo.
* Added: the Hero Photo block can show its text below the photo on phones and tablets instead of over it.
* Added: a Middle left style for the Hero Photo block. Existing heroes look the same.

= 2.47.1 =
* Fixed: the thumbnails of the Product Gallery block no longer make the page scroll sideways on phones. They shrink to fit and wrap to a second row when there are many.

= 2.47.0 =
* Added: Quick View for WooCommerce. "Select options" on a product card opens a panel to choose a variation and add it to the cart without leaving the page. Without JavaScript the button still opens the product page.
* Added: Live Search for WooCommerce. A Search block that is limited to products and shows only a button opens a panel with matching products while typing.
* Added: Cart Suggestions for WooCommerce. The mini cart suggests products to add: cross-sells first, then related products, then best sellers.
* These three are on by default for the Winespring theme and its child themes. Switch them per theme under Settings > Aludra > Store.

= 2.46.0 =
* Added: Product Gallery block for WooCommerce single product templates. It shows the product's featured and gallery images as a slider with Prev / Next controls, a counter and optional thumbnails, or as a two-column grid. The slider scrolls and swipes without JavaScript.
* Fixed: the Sticky Add to Cart bar is now also added to custom product templates (single-product-*), not only the default single product template.
* Fixed: the Sticky Add to Cart bar no longer shows while the add to cart form is still on screen. WordPress 7 dropped its hidden attribute, and the page script could read a stale observer entry.

= 2.45.0 =
* Added: Hero Photo block, a full-bleed photo hero with the eyebrow, heading, lead text and buttons over the image. The photo is a regular Image block, so alt text and responsive sizes work as usual. Light, medium or strong overlay, and a Centered style. New section pattern: Section: Hero Photo
* Added: Inline SVG block, for illustrations in patterns. It prints an SVG from a file in your theme or from pasted markup, and cleans it on every page load (no scripts, event handlers, links or embedded images). It keeps the page's fonts and colours, unlike an image. Use it instead of a Custom HTML block, which loses its content in a pattern since WordPress 7.1. Pasted markup is kept only for users who may post unfiltered HTML, so themes should use a file

= 2.44.0 =
* Added: Abilities for coding agents. Five Abilities API abilities let an agent such as Claude Code, Codex or Mistral Vibe list Aludra's patterns and blocks, compose a page from them and check it, over the REST API with an application password. New pages are drafts. Turn it off with the `aludra_abilities_enabled` filter
* Changed: tested with WordPress 7.2
* Fixed: the Free Shipping Bar settings panel crashed in the block editor; it works again
* Fixed: the default images in Feature Cards, Review Profiles and Services Block no longer show a "block validation" warning the next time the editor opens them

= 2.43.0 =
* Added: five header and footer patterns, offered under Replace when you select a header or footer in the Site Editor, in any block theme: Header: Mega Menu, Header: Search and Social, Header: Store (with WooCommerce), Footer: Link Columns and Footer: Call to Action. They drop extras such as social icons or the call-to-action button on phones with the block editor's own visibility setting
* Added: Section colours — give a section, or a Group around several, a Tint, Invert or Brand colour scheme from the Styles tab. Everything inside follows, buttons and links included
* Changed: requires WordPress 7.0 or later, for per-device block visibility
* Fixed: a tall mega menu panel ran off tablet and small laptop screens and could not be scrolled; it now scrolls inside itself, and a wide panel stays within the screen edges
* Fixed: the CTA Banner button could blend into the band on some themes (Elayne Store); it is now the band's colours inverted, and a button colour picked in the editor is kept
* Fixed: in the Pricing Tiers Spec sheet style, a featured tier's name no longer breaks mid-word next to its Most popular flag

= 2.42.2 =
* Fixed: the GitHub release zip now wraps the plugin in its own `aludra/` folder, so uploading it on WordPress 7.1.4 or later installs or replaces `aludra` instead of creating a randomly named folder. The WordPress.org package was not affected.

= 2.42.1 =
* Added: Aludra now takes on the colours of any block theme. On a theme that does not use Aviendha's colour names, such as Twenty Twenty-Five, its sections use the theme's own palette, dark style variations included, instead of Aviendha's colours
* Added: Settings → Aludra → Start has a Brand colour section to pick which of your theme's colours Aludra uses for buttons, call-to-action bands and highlights
* Added: the Carousel block has margin and block spacing (gap between slides) settings
* Changed: pages created from the Start tab use your theme's title-less page template when it has one, so the page title no longer appears above the layout's hero
* Changed: Dutch translation updated for all new strings
* Fixed: the Load Waterfall block no longer becomes invalid when saved by a user without the unfiltered_html capability, such as an author, or any role below super admin on a multisite
* Version 2.42.0 was tagged without its version number set; 2.42.1 is the same release

= 2.41.0 =
* Added: Settings → Aludra opens on a new Start tab — create a draft page from any page layout in one click, find the section patterns, and see which optional features your site supports. A Get started link on the Plugins screen leads there
* Changed: new carousels start on the rail engine, a scroll-snapping row that loads no JavaScript; an Engine setting switches to the Slick slider. Existing carousels are unchanged
* Changed: new logo, plugin icon and banner — a one-colour firework rocket; tagline "Everything a page builder gives you, inside the editor you already have."
* Changed: readme documents hiding sections and changing styles per device with the block editor's own controls (WordPress 7.0 and 7.1)
* Changed: Dutch translation updated for all new strings

= 2.40.0 =
* Added: Free Shipping Progress and Sticky Add to Cart are inserted automatically into the Winespring theme's announcement bar and single product template; other themes can opt in with the aludra_store_block_hooks_themes filter
* Added: Settings → Aludra → Store tab to switch the automatic Free Shipping Progress and Sticky Add to Cart placement on or off for the active theme
* Added: complete Dutch translation, loaded from the plugin's languages folder (language packs from translate.wordpress.org still take precedence)

= 2.39.1 =
* Changed: development tooling only — blocks now build from a shared npm workspace; no change to the blocks themselves

= 2.39.0 =
* Added: Free Shipping Progress block — a progress bar toward free shipping that updates as the WooCommerce cart changes
* Added: Sticky Add to Cart block — a product bar that appears when the add to cart form scrolls out of view

= 2.38.3 =
* Fixed: a stray hidden file no longer ships in the zip, as WordPress.org requires
* Fixed: the translation template now covers all translatable strings, and the Dutch translation file is repaired

= 2.38.2 =
* Added: WordPress.org directory assets — plugin icon and banners
* Changed: new fireworks logo and plugin icon, a nod to the Nightflowers of The Wheel of Time; credits updated

= 2.38.1 =
* Removed: the SVG and WebP upload filter. Core has handled WebP since 5.8, and enabling SVG uploads site-wide without sanitization was a security risk
* Changed: the carousel patterns, team pattern and two mega menu patterns now use bundled SVG placeholder images instead of linking to external image hosts
* Fixed: the Hero Carousel and Portfolio Showcase patterns no longer trigger a block-validation (deprecation migration) notice in the editor
* Changed: the carousel patterns now live in `patterns/carousel-*.php` like the other patterns; slugs and titles are unchanged

= 2.38.0 =
* Added: store patterns for WooCommerce sites — a store hero, shop categories, newest products, a brand story, star-rated testimonials and a full store homepage. They appear in their own "Aludra: Store" category, and only when WooCommerce is active.
* Fixed: text contrast in dark style variations (store patterns, CTA banner button, night hero accents, stat rail highlight), and the Testimonial Grid layout with three cards on wide screens.
* Fixed: five mega menu patterns and the About page pattern no longer trigger block-validation warnings on WordPress 7.1.

= 2.37.5 =
* Fixed: a Carousel or Testimonial Grid that came from a pattern, template or template part rather than being saved in the page itself showed as an unstyled, non-sliding list.

= 2.37.4 =
* Fixed: a Split Section or CTA Columns block with Reveal on Scroll turned on stayed invisible when it came from a pattern, template or template part rather than being saved in the page itself.

= 2.37.3 =
* Fixed: a Carousel in rail mode inside a Spine Section or Split Section stuck out past the edge of the screen on laptop and tablet widths, giving the whole page a horizontal scrollbar.

= 2.37.2 =
* Fixed: Spine Section, Split Section, and Comparison Table used a different gutter token than the rest of the section blocks, leaving their content edges misaligned with neighbouring sections between roughly 768px and 1366px.

= 2.37.1 =
* Fixed: CTA Columns block (`aludra/cta-columns`) — the "Light Gray" background option had no matching CSS rule, so selecting it had no visible effect on the frontend.

= 2.37.0 =
* Added: Photo Grid block (`aludra/photo-grid`) — heading, follow line, and a tight square photo grid for an Instagram-style feed section. Fully static and theme-neutral: authors drop in their own photos via `core/image`, no API key or live connection to maintain.
* Added: Instagram Embed block (`aludra/instagram-embed`) — a live feed of a public Instagram profile via Instagram's own public embed iframe (`instagram.com/username/embed`). No developer app or API key needed, unlike the official oEmbed route Meta locked down in October 2020. The rendered markup ships only a "Load Instagram feed" button and a profile-link fallback; the iframe itself is only injected client-side after a visitor clicks it, so nothing loads from instagram.com — and no consent question is raised — until they opt in. This is an unofficial, undocumented endpoint: it could change or stop working without notice, so keep a plain profile link as a fallback.
* Fixed: Settings → Aludra no longer silently disables blocks introduced by an update. The screen read the saved `aludra_enabled` option without merging in the defaults, so a block added after you last saved that screen showed up unchecked — and because saving writes "off" for every box not submitted, toggling one unrelated block then disabled those blocks for real, removing them from the inserter. Block registration always read a missing entry as enabled, so only the admin screen was affected; if this caught you, just re-enable them there.

= 2.36.3 =
* Security: Bumped the `@imwz/wp-pattern-sentinel` dev dependency to 1.1.1, which pulls in a `js-yaml` fix for GHSA-5p4m-2wfm-xmqj, a quadratic CPU consumption (DoS) bug in `!!omap` YAML resolution. `js-yaml` is only used by sentinel's `--trellis` auto-discovery of `wordpress_sites.yml`; nothing in this plugin's own runtime is affected.

Older entries are trimmed to keep this section within the 5000-character
limit WordPress.org enforces. The complete history is in CHANGELOG.md:
https://github.com/imagewize/aludra/blob/main/CHANGELOG.md


== Upgrade Notice ==

= 2.4.1 =
Simplified mega menu layout modes to dropdown and overlay only. Improved dropdown width handling and mobile positioning. Breaking change: sidebar and grid modes removed.

= 2.4.0 =
Major mega menu enhancements with multiple layout modes, template part integration, animations, and improved positioning. Breaking change: mega menu now requires theme integration for template part area registration. See documentation.

= 2.3.1 =
Documentation cleanup only. No functional changes.

= 2.3.0 =
Major carousel enhancements with new navigation modes, arrow customization, and block patterns. Testing complete.

= 2.2.2 =
Important WordPress.org compliance fixes including consistent text domains and security improvements. Recommended update for all users.

= 2.2.1 =
Adds WordPress.org distribution infrastructure. No functional changes to blocks.

= 2.2.0 =
Initial public release with three custom blocks optimized for the Aludra theme.

== External Services ==

The Instagram Embed block (`aludra/instagram-embed`) is the only part of Aludra that connects to a third-party service. No other block, pattern or admin screen makes outside requests, and Aludra does not track visitors or send data to its authors.

**Instagram (Meta Platforms, Inc.)**

* **What it is used for:** showing a live feed of a public Instagram profile through Instagram's own embed page, `https://www.instagram.com/<username>/embed`.
* **When it loads:** only after a visitor clicks the "Load feed" button. Until then the page contains no iframe and makes no request to instagram.com, so the block can sit behind your own consent flow.
* **What is sent:** the Instagram username you entered in the block, in the iframe address. Once the iframe loads, Instagram receives the visitor's IP address, browser details and any Instagram cookies, as with any Instagram embed.
* **In the editor:** the same gate applies. The block editor loads the feed preview only when an editor clicks "Load Instagram feed". The plugin's own server never contacts Instagram and stores nothing.
* **Availability:** this is an undocumented Instagram endpoint that Meta may change or remove. Each block shows a plain link to the profile as a fallback.
* Instagram Terms of Use: https://help.instagram.com/581066165581870
* Meta Privacy Policy: https://privacycenter.meta.com/policy

If you do not use the Instagram Embed block, nothing is ever sent to Instagram. You can also turn the block off under Settings → Aludra.

== Source Code ==

This plugin ships no obfuscated or minified-only code.

Every block ships its human-readable source in `blocks/<block>/src/` next to the compiled output the plugin actually loads in `blocks/<block>/build/`, along with the `package.json` carrying its exact scripts and dependency versions. The build is standard `@wordpress/scripts`; each block has isolated dependencies and is built from its own directory:

`cd blocks/<block-name> && npm install && npm run build`

The mega-menu block additionally passes `--experimental-modules` to `wp-scripts`.

The one third-party compiled asset is Slick Carousel, vendored under `blocks/carousel/slick/`. Its uncompressed source (`slick.js`) ships beside the `slick.min.js` the plugin enqueues — see == Third-Party Libraries == below for version, license and the one local modification.

The full development repository is public: https://github.com/imagewize/aludra

== Third-Party Libraries ==

= Slick Carousel =
* Version: 1.8.1
* License: MIT License
* Source: https://kenwheeler.github.io/slick/
* Used in: Carousel block
* Files: blocks/carousel/slick/
* Purpose: Powers the carousel/slider functionality
* Source included: `slick.js`, the uncompressed 1.8.1 build, ships beside the `slick.min.js` that is enqueued. `slick.css` is upstream's uncompressed stylesheet
* Local modification: one line of `slick-theme.css` — the `.slick-loading .slick-list` rule drops upstream's `url('./ajax-loader.gif')` background, as that image is not vendored. Every other file is byte-identical to the official 1.8.1 release

The MIT License is GPL-compatible.

== Credits ==

= Plugin Icon and Logo =
The plugin icon, banner and logo are original artwork made for Aludra, released under the plugin's own GPL v3 license: a one-colour firework rocket with a block for a body, a cone and a curled fuse. It is a nod to the Nightflower fireworks of the Illuminators in The Wheel of Time, Aludra's namesake.

= Homepage Pattern Client Icons =
The bike and noodle-bowl icons used in the homepage pattern's "Our Clients" carousel are from Blade UI Kit (Blade Icons), sourced from the Tabler Icons and Maki Icons sets respectively.
* Bike icon source: https://blade-ui-kit.com/blade-icons/tabler-bike
* Restaurant icon source: https://blade-ui-kit.com/blade-icons/maki-restaurant-noodle
* Blade Icons license: https://github.com/driesvints/blade-icons/blob/main/LICENSE.md (MIT License)

= Review Avatar Placeholder =
The bundled review-avatar placeholder (assets/placeholders/avatar.svg) is the eos-face icon from Blade UI Kit (Blade Icons), sourced from the EOS Icons set and recoloured into Aludra's warm sand/terracotta neutrals.
* Face icon source: https://blade-ui-kit.com/blade-icons/eos-face
* Blade Icons license: https://github.com/driesvints/blade-icons/blob/main/LICENSE.md (MIT License)

= Mega Menu Implementation =
The mega menu block was originally inspired by the HM Mega Menu Block by Human Made and substantially enhanced.
* Original Source: https://github.com/humanmade/hm-mega-menu-block
* License: GPL v2 or later
* Enhancements: Added multiple layout modes (dropdown/overlay), advanced JavaScript-based positioning for full-width panels, mobile responsive state management, comprehensive focus trap and keyboard navigation, body scroll lock, animation controls, and extensive accessibility improvements. The implementation is approximately 181% larger with substantially different functionality.

= Carousel Block Implementation =
The carousel block was originally inspired by the Carousel Block Plugin by Virgiliu Diaconu but completely reimplemented.
* Original Source: https://wordpress.org/plugins/carousel-block/
* License: GPL v2 or later
* Reimplementation: Completely rebuilt using Slick Carousel library (vs original Swiper.js), with distinct features including thumbnail navigation, center mode with peek, variable width slides, lazy loading, adaptive height, advanced arrow customization with multiple SVG styles, custom SVG support, 5 block patterns, and extensive styling controls. Different codebase and functionality from the original.

== Developer Information ==

= Block Registration =

The plugin uses dynamic block discovery. At runtime:
1. Scans `/blocks` directory during `init` action
2. Looks for `build/block.json` in each subdirectory
3. Auto-registers all discovered blocks via `register_block_type()`

This means blocks are auto-discovered - no manual registration needed when adding new blocks.

= GitHub Repository =

* Repository: https://github.com/imagewize/aludra
* Issues: https://github.com/imagewize/aludra/issues
* Documentation: See CLAUDE.md in repository for detailed development guide

== Copyright ==

Aludra WordPress Plugin, Copyright 2025 Jasper Frumau
Aludra is distributed under the terms of the GNU GPL v3 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
