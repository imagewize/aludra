# Blocks

Every block is individually enable/disable-able under **Settings → Aludra → Blocks**; a disabled block disappears from the inserter and its assets stop loading. The store blocks register only while WooCommerce is active.

- **About Section Block** (`aludra/about`) - Content section with heading, lead paragraph, offer list, and closing copy
- **Carousel Block** (`aludra/carousel`) - Carousel with two engines: a zero-JavaScript scroll-snap rail (the default for new carousels) or a Slick slider with arrows, dots, autoplay, center mode and thumbnail navigation
- **Comparison Table Block** (`aludra/comparison-table`) - Filterable spec-sheet comparison: a centred eyebrow/heading/lead, pill filters, and a bordered table with your column highlighted against up to three competitors; composed of Comparison Row and Comparison Cell children
- **Contact Section Block** (`aludra/contact-section`) - Dark contact section with info column and Contact Form 7 form card
- **CTA Banner Block** (`aludra/cta-banner`) - Full-width call-to-action band with heading, lead text, and button
- **CTA Columns Block** (`aludra/cta-columns`) - Dual call-to-action cards with headings, descriptions, and buttons
- **FAQ Tab Answer Block** (`aludra/faq-tab-answer`) - Individual answer child block for FAQ Tabs
- **FAQ Tabs Block** (`aludra/faq-tabs`) - Interactive FAQ with vertical tab navigation and dynamic content display
- **Feature Cards Block** (`aludra/feature-cards`) - Responsive grid of feature highlight cards with icons
- **Feature List Grid Block** (`aludra/feature-list-grid`) - Two-column grid of features with checkmarks and hover effects
- **Free Shipping Progress Block** (`aludra/free-shipping-bar`) - Shows how far the cart is from free shipping, updating as items are added or removed (WooCommerce)
- **Hero Banner Block** (`aludra/hero-banner`) - Dark full-width hero with an eyebrow badge, heading, lead text, and dual CTA buttons
- **Hero Photo Block** (`aludra/hero-photo`) - Full-bleed photo hero with an overlay and the eyebrow, heading, lead text and buttons over the image; Bottom left (default), Middle left and Centered styles. The overlay can be left out for dark text on a light photo, and the text can go below the photo on phones and tablets
- **Hero Split Block** (`aludra/hero-split`) - Split-pane hero with heading, lead text, CTA button, and a desktop/mobile image pair
- **Icon Grid Block** (`aludra/icon-grid`) - Auto-fit grid of icon + text items with a section header
- **Instagram Embed Block** (`aludra/instagram-embed`) - Live Instagram profile feed via Instagram's public embed iframe, gated behind a click-to-load button for consent-friendly loading; unofficial/undocumented endpoint
- **Load Waterfall Block** (`aludra/load-waterfall`) - Animated network load-time waterfall panel with an LCP marker, for hero sections
- **Mega Menu Block** (`aludra/mega-menu`) - Advanced navigation menu with mega menu functionality (works best with FSE/block themes). A panel taller than the screen scrolls inside itself, and one that would run past a screen edge is moved back in
- **Photo Grid Block** (`aludra/photo-grid`) - Heading, follow line, and a tight square photo grid for an Instagram-style feed section; fully static, no API key or live connection
- **Pricing Tiers Block** (`aludra/pricing-tiers`) - Three-column pricing comparison table with featured tier highlighting
- **Review Profiles Block** (`aludra/review-profiles`) - Heading plus a row of round avatar photos with client quotes
- **Search Overlay Trigger Block** (`aludra/search-overlay-trigger`) - Search icon that opens a full-screen search overlay
- **Service Detail Cards Block** (`aludra/service-blocks`) - Stacked, numbered service cards with a heading, description, and checklist
- **Service Intro Block** (`aludra/service-intro`) - Introductory text section for service pages with constrained-width editable paragraphs
- **Services Block** (`aludra/services-block`) - Section header with a two-per-row grid of icon, heading, and text service cards
- **Slide Block** (`aludra/slide`) - Individual carousel slides with InnerBlocks support
- **Spine Section Block** (`aludra/spine-section`) - Page section with a sticky label/heading column beside its content, collapsing to one column on narrow screens
- **Split Section Block** (`aludra/split-section`) - Page section with a centred header above two panes, media on one side and content on the other, collapsing to one column on narrow screens
- **Inline SVG Block** (`aludra/svg`) - An inline SVG illustration from a theme file (`file`, e.g. `assets/svg/hero.svg`) or pasted markup (`svg`), sanitised on every render and printed inline so it keeps the page's fonts and `currentColor`. Use it instead of a Custom HTML block in patterns. Pasted markup survives only for users with `unfiltered_html` (WordPress strips HTML from block attributes for everyone else on save), so themes and patterns should use `file`
- **Stat Item Block** (`aludra/stat-item`) - Single big-number stat with a caption, used inside Stat Rail; number and caption colours are set independently, and the number can render as a heading
- **Stat Rail Block** (`aludra/stat-rail`) - Full-width band of big-number stats, for the seam between a hero and the rest of the page, in a dark or light band style
- **Sticky Add to Cart Block** (`aludra/sticky-add-to-cart`) - Bar with the product name, price and add-to-cart button that appears once the product's own add-to-cart form scrolls out of view (WooCommerce)
- **Product Gallery Block** (`aludra/product-gallery`) - The product's images as a slider with Prev / Next controls or as a grid; a drop-in for the WooCommerce gallery in the single product template (WooCommerce)
- **Testimonial Grid Block** (`aludra/testimonial-grid`) - Customer testimonial grid with metrics, using Slick Carousel on larger sets
- **Trust Bar Block** (`aludra/trust-bar`) - Inline bar of trust-signal items that wraps on mobile
