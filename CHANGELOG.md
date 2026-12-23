# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.4.2] - 2026-12-23

### Fixed
- Icon List, Statistics, FAQ Harmonica and Harmonica List: the layout editor could show items that were not saved and did not appear in the storefront. Shopware merges an element's default configuration into the saved one position by position, so a shortened or emptied list was filled up again with the demo items in the editor. Removed items and empty lists now stay removed.

### Changed
- Icon List, Statistics, FAQ Harmonica and Harmonica List no longer add demo items to a new element; the list starts empty, like the sliders and carousels. Icon List and Statistics now show an "add items" hint in the layout editor while empty (en-GB, de-DE, nl-NL), like the harmonica elements already did. Existing layouts are unchanged in the storefront.
- The "add item" buttons of Statistics, FAQ Harmonica and Harmonica List now also work when an element has no list yet.

### Added
- Documented the Icon List stability investigation and its resolution in `docs/ICON-LIST-STABILITY.md`.

## [2.4.1] - 2026-12-23

### Fixed
- Custom Carousel, Subcategory Carousel, Manufacturer Carousel and Custom Product Carousel: the arrows and dots did nothing on shops running an earlier Shopware 6.7 patch release. The carousels used the deprecated `DomAccess` helper, which in the bundled build calls `window.Feature.triggerDeprecationOrThrow()`; that function is missing in earlier 6.7 releases, so the carousel stopped during start-up without an error. The carousels now use native `querySelector()`/`querySelectorAll()` and work on every Shopware 6.7 release.

### Changed
- The carousels no longer hide start-up errors: a missing carousel container now stops the carousel explicitly, and any other error appears in the browser console.

## [2.4.0] - 2026-12-10

### Added
- Grid builder: new row setting **Equal height for sliders** in Column Settings. Common Sliders side by side are shown at the same height and always complete (no cropping, no empty bars): each column holding only a Common Slider is sized by the shape of that slider's first image, per breakpoint (tablet image from 768px, desktop image from 992px). On mobile the columns stack as before. Off by default, so existing grids are unchanged. Admin texts in en-GB, de-DE and nl-NL.
- Common Slider: inside such a row the slider keeps the shape of its first slide, so its height no longer jumps between slides; slides with another shape are shown whole.

## [2.3.0] - 2026-12-10

### Added
- Common Slider: a slide with a Button URL but no Button Text is now clickable as a whole (it used to show nothing and ignore the URL). The slide link opens in the chosen target, has a visible keyboard focus outline and is named after the slide title, the image alt text or "Open slide N". Admin help texts explain the behaviour (en-GB, de-DE, nl-NL).

### Fixed
- Common Slider: a Button Text with only spaces no longer renders an empty button.

## [2.2.2] - 2026-12-10

### Fixed
- Custom Product Carousel and Related Products: switching off "Navigation arrows" or "Navigation dots" had no effect in the storefront; the arrows and dots are now hidden when the option is off.
- Manufacturer Grid: the "Columns on mobile" setting is now read reliably instead of possibly falling back to one column.

## [2.2.1] - 2026-12-10

### Fixed
- Subcategory Carousel: switching off "Display description" (or "Display image") had no effect in the storefront; the description container is now no longer rendered when the option is off.

## [2.2.0] - 2026-12-10

### Added
- Image display settings in the Settings tab of every image element: image fit (Cover, Contain, Scale down, Stretch), image position (focal point) and, for tile and card elements, the image frame ratio (Original image ratio, 1:1, 4:3, 3:4, 3:2, 2:3, 16:9, 21:9). Covers Custom Carousel, Subcategory Carousel/Grid, Manufacturer Carousel/Grid, Common Slider, Responsive Image, Image and Text Quartet, Flexible Image and Text, Category Header and Call to Action. Elements without a Settings tab get one.
- "Original image ratio" sizes each frame to the shape of its own image, so square or portrait images are no longer cut off in 4:3 frames.
- Product image mode (Standard, Cover, Contain) for Custom Product Carousel, Related Products and Single Product, using Shopware's product card modes. Single Product keeps the selected mode when the variant is switched.
- Administration snippets for the new settings in English, German and Dutch.

### Changed
- Responsive image sizing accounts for the Stretch and Scale down fits, and contained images no longer require thumbnails that are as tall as a cropped frame.
- Element stylesheets read fit, position and frame ratio from CSS custom properties. Without a setting, each element keeps its previous default, so existing layouts look the same.

## [2.1.0] - 2026-12-10

### Added
- Custom CSS + JS files are restored automatically from the stored code when they are missing, e.g. after a deployment replaced the `public/` directory. Restoration runs on every theme compile, plugin update/activation and Shopware update, and as a cached safeguard when the storefront renders.
- Console command `bin/console uct:custom-assets:restore` to restore missing Custom CSS + JS files, e.g. as a deployment step.

### Fixed
- Custom JavaScript is now rendered through `layout_head_javascript_assets`, so it keeps loading with the Shopware 6.8 feature flag and after upgrading to Shopware 6.8. The deprecated webpack HMR mode is still supported.
- Custom CSS + JS URLs use the `public` asset package, matching the public filesystem the files are written to. Shops with a separate asset filesystem or CDN no longer reference a missing file.

## [2.0.1] - 2026-11-03

### Fixed
- Prevent thumbnail rendering errors for standard Shopware image elements inside grids by separating grid layout definitions from the numeric thumbnail column ratio.
- Size thumbnail fallbacks according to each grid column width, including unequal layouts.

## [2.0.0] - 2026-10-14

### Added
- Optional Page Structure Grid builder with 11 responsive layouts, multiple CMS elements per column, column styling and keyboard controls.
- Global “Enable new Grid builder” setting, disabled by default. Saved grids remain editable and renderable when creation is disabled.
- Explicit migration of selected legacy/early UCT grids with a default dry run, required durable backups, type-only DAL writes, locked-page safeguards and validated rollback.
- Grid audit, rollout/migration documentation and regression coverage.

### Changed
- New light plugin icon with modern modular content tiles in blue, mint and peach.
- New grids use independent `uct-grid-*` block, component and template names. Legacy `grid-*` builders can remain active alongside them.
- Use one shared catalog for layout registration, canvas proportions, previews, sidebar configuration and storefront columns.
- Batch background media into one DAL query per CMS load and prepare validated styles outside Twig.

### Fixed
- Move stacked-element controls to the left so they no longer overlap element settings.
- Match Column Settings bottom padding to Shopware Visibility settings (25px).
- Preserve column settings and stacked-element order when saving layouts.
- Isolate asynchronous uploads by block/column and handle malformed or duplicate slot ordering.
- Prevent registry and template collisions with the Sschreier grid plugin; preserve normal theme inheritance.

### Security
- Validate CSS/image values, reject invalid/private/missing media and prevent stale URL fallback.
- Respect CMS permissions and page locks in editing controls.
- Expose only the global creation flag through an authenticated CMS-read API; configuration writes retain normal Shopware permissions.

## [1.2.58] - 2026-10-10

### Security
- Restrict Custom CSS + JS navigation, screen and API endpoints to administrator users. Delegated theme/configuration permissions and integrations no longer grant access.
- Protect the stored custom-code configuration against writes through generic configuration and DAL APIs by non-administrators.

## [1.2.57] - 2026-10-10

### Added
- Content → Custom CSS + JS with syntax highlighting and publication to multiple storefront sales channels.
- Save + compile with channel-specific content-hashed assets, theme compilation and backend permission checks. CSS loads after theme styles.

## [1.2.56] - 2026-10-10

### Added
- Upload, shared icon library, custom CSS class and no-icon choices for FAQ Harmonica and Harmonica List.

### Fixed
- Removing an uploaded accordion icon also clears the sample icon fallback.
- Both accordions now use one shared definition for all five themes, including the Harmonica List left accent border.

## [1.2.55] - 2026-10-10

### Added
- Automatic image candidate minimums per tile theme and measured responsive image sizing, including high-density displays and cover crops.
- Image rendering audit covering every image-capable element, source selection tests and responsive layout verification.

### Fixed
- Description CSS variables no longer activate maximum-height rules that move category photos outside their frames and offset manufacturer logos.
- Non-shrinking image frames and contained manufacturer logos retain consistent tile geometry with long descriptions.
- Keep full-resolution originals in responsive candidates using their real dimensions; reject undersized, cropped, stretched and upscaled thumbnails.
- Responsive Image, Image and Text Quartet and Magazine Quote now use Shopware thumbnail rendering; device-specific picture sources retain intrinsic dimensions and original-image fallback.
- Preserve complete content images when maximum heights are applied in Flexible Image and Text and Image and Text Quartet.

## [1.2.54] - 2026-10-10

### Added
- Description line setting (1–20, default 3) for subcategory and manufacturer grids/carousels and Custom Carousel, translated in English, German and Dutch.

### Changed
- Clamp full plain-text descriptions by line count instead of truncating at 80 characters.
- Reserve equal description space for short and empty descriptions and use equal-height grid rows.
- Existing saved elements without this setting retain the three-line default.

## [1.2.53] - 2026-10-10

### Added
- Classic, Badge, Basic, Playful and Modern themes for manufacturer grids and carousels, matching the subcategory elements.

### Changed
- Centralize card presentation and reactive theme options across all four directory elements to prevent visual drift.
- Badge themes show names without images or descriptions; Basic and Classic support descriptions. Manufacturer logos retain contained sizing.

## [1.2.52] - 2026-10-10

### Added
- Live translated intro and outro rich text above and below all Ultimate CMS Tools elements in the Shopping Experiences layout preview.
- Preview spacing loaded from the shared plugin configuration, including zero spacing and empty-content suppression.

### Fixed
- Keep rich text sanitized in the administration preview as well as on storefront pages.

## [1.2.51] - 2026-10-10

### Added
- A separate Intro / Outro tab in all 22 element settings popups, alongside the existing content and settings tabs.
- Two WYSIWYG fields stored in translated CMS slot configuration, supporting Shopware language switching and inheritance.
- Sanitized intro/outro storefront output with no markup or gap for empty editor content.
- Shared plugin spacing in pixels (default 24, range 0–1000).

## [1.2.50] - 2026-10-06

### Added
- Bundle 122 MIT-licensed Meteor SVG icons with a shared catalog for Button and Icon List pickers, editor previews and storefront output.

### Fixed
- Eliminate mismatched administration/storefront icon names and preserve regular/solid variants and existing saved selections with legacy name aliases.
- Render selected icons locally without external fonts, CDN requests or dependence on Shopware's storefront icon packs; unknown legacy names use a visible help-icon fallback.

## [1.2.49] - 2026-10-06

### Changed
- Use Shopware's standard dynamic URL selector for Flexible Image and Text image links, including product, category, media, email and phone destinations.

### Fixed
- Always display the standard Meteor new-tab switch with clear current/new-tab help and correct Vue 3 binding.

## [1.2.48] - 2026-10-06

### Added
- Optional image links for every Flexible Image and Text theme, with new-tab selection, accessible destination labels, safe URL validation and English/German/Dutch translations.

## [1.2.47] - 2026-10-06

### Fixed
- Restore Common Slider indicators to the shared carousel dot/pill style, sizing, spacing and positioning.

### Changed
- Centralize indicator keyboard-focus styling and reduced-motion handling for all carousel blocks.
- Document mandatory shared carousel indicator styling in AGENTS.md.

## [1.2.46] - 2026-10-06

### Changed
- Refine Common Slider indicators to small dots and a slim active pill with transparent 44px click targets and keyboard focus styling.
- Make the Common Slider title background subtly transparent (82% opacity) while preserving theme colors.

## [1.2.45] - 2026-10-06

### Added
- Shared slide alt text, explicit decorative images, carousel names and configurable title heading levels, translated in English, German and Dutch.

### Changed
- Common Slider uses responsive thumbnails, intrinsic image dimensions, eager first-slide and lazy subsequent-slide loading.
- Add carousel/slide semantics, active indicator state, inactive-slide isolation, keyboard focus styling, larger controls and reduced-motion support.
- Autoplay stops permanently on keyboard focus and pauses on hover or hidden documents; no Pause/Play control is rendered.

### Fixed
- Render the first slide before JavaScript initialization and support tablet-only images.
- Prevent overlapping slide transitions and clean up event listeners and timers.

## [1.2.44] - 2026-10-06

### Fixed
- Use the same typography rules for Flexible Image and Text primary and read-more content, including font size, line height, colors, headings, and paragraph spacing in the storefront and editor preview.

## [1.2.43] - 2026-10-06

### Added
- Read-more button style selector: Primary, Secondary, Outline primary, Outline secondary, Light, Dark, and Text link, with translated labels and matching editor previews.

### Changed
- Place the Read less button below the expanded read-more content in both storefront and editor preview.

## [1.2.42] - 2026-10-06

### Added
- Optional sanitized Read more rich text below Flexible Image and Text, with an accessible Read more/Read less toggle, reversible slide/fade animation, and reduced-motion support.
- Horizontally centered read-more area with validated pixel or percentage maximum width, interactive CMS editor preview, and English, German, and Dutch translations.

## [1.2.41] - 2026-10-06

### Added
- Optional maximum width and height in pixels for Responsive Image, applied across devices in the storefront and CMS editor preview while preserving image proportions. Includes English, German, and Dutch configuration labels.

## [1.2.40] - 2026-09-25

### Added
- Sort by selector for both manufacturer blocks: Alphabetical (default) or numeric Sorting order. Ascending/descending applies to the selected field; numeric ties remain alphabetical.

## [1.2.39] - 2026-09-25

### Added
- Numeric manufacturer Sorting order custom field, registered on plugin activation and update without changing existing manufacturer values.
- Ascending/descending sorting settings for Manufacturer Grid and Carousel, with numeric ordering before the result limit and stable alphabetical tie-breaking.

## [1.2.38] - 2026-09-25

### Changed
- Subcategory Grid badges now flow in a responsive wrapping row with 24px horizontal and vertical gaps, independent of grid column settings.

## [1.2.37] - 2026-09-25

### Added
- Shared Classic, Badge, Basic, Playful, and Modern themes for Subcategory Carousel and Subcategory Grid, with translated editor selectors and theme classes.
- Token-based Badge borders and a black-to-transparent Modern title overlay. Existing layouts retain Classic by default.

## [1.2.36] - 2026-09-19

### Added
- Independent “Show dark text” switches for custom Single Product badges, using each pill palette’s text token with a black fallback. Light text remains the default.

## [1.2.35] - 2026-09-19

### Added
- Two optional custom Single Product badges with independent Primary, Secondary, or Tertiary pill colors. Empty labels stay hidden and badges persist during variant switching.

## [1.2.34] - 2026-09-17

### Fixed
- Apply primary button styling to the Single Product details link to match the add-to-cart button.
- Include Single Product and Alert Message in the numbered CMS block index and headings in the README.

## [1.2.33] - 2026-09-16

### Changed
- Order single-product cards as image, product name, product number, rating, variant options, and purchase button, retaining theme price and description output.

## [1.2.32] - 2026-09-16

### Fixed
- Single-product buttons show Details for a configured parent with hidden variant selectors, and Add to shopping cart for concrete variants, simple products, or visible variant selectors (subject to availability).
- Keep single-product purchase buttons independent of theme overrides while preserving theme wrappers and normal listing actions.

## [1.2.31] - 2026-09-15

### Fixed
- Preserve theme-owned price/action wrappers in single-product cards, fixing an unclosed div when the theme spans a wrapper across those Twig blocks.
- Scope direct-purchase overrides to single-product cards while retaining normal listing-button behavior.

## [1.2.30] - 2026-09-15

### Added
- Full-width single-product CMS block using the theme's product card, with searchable product selection and optional variant-property dropdowns.
- In-place variant switching with updated image, price, availability, and cart product ID; image animation respects reduced-motion preferences.
- Sales-channel-aware loading and a read-only, uncached variant-card endpoint with validated identifiers.

## [1.2.29] - 2026-09-15

### Fixed
- Vertically center alert icons and close buttons alongside the message in the storefront and editor preview, removing outer rich-text margins that offset alignment.

## [1.2.28] - 2026-09-15

### Added
- Optional leading alert icons in a consistent outlined-circle style: exclamation for warning, cross for error, information for info, and check for success. The message type determines the icon automatically; icons are disabled by default.

## [1.2.27] - 2026-09-15

### Changed
- Alert messages now support bold, italic, and links through a rich-text editor.
- Sanitize alert HTML with a limited formatting/link allowlist in previews and storefront output; hide messages containing only empty formatting.

## [1.2.26] - 2026-09-15

### Added
- Alert CMS block and element with multiline plain-text messages, success/warning/error/info types, and optional dismissal.
- Shared administration/storefront alert styles using mapped alert color tokens, Bootstrap semantic variables (danger for error), and fixed fallbacks.
- English, German, and Dutch editor labels and accessible close-button labels.

## [1.2.25] - 2026-09-15

### Added
- Section visibility for all visitors, logged-in users, or not logged-in users, with English, German, and Dutch translations.
- Login status variation in the storefront HTTP cache cookie; guest checkout customers count as not logged in.

### Changed
- Show the customer-group selector only for logged-in visibility and clear its restriction when switching away.
- Existing group-restricted sections default to logged-in visibility; unrestricted sections remain visible to everyone.

## [1.2.24] - 2026-09-13

### Security
- Sanitize saved rich text in storefront output and administration previews, validate configurable link URLs and targets, and protect FAQ JSON-LD from script termination.
- Validate inline CSS values, constrain new-tab links, and cap CMS DAL result sizes and product carousel limits.

### Added
- Added security-filter regression tests and a mandatory customer-group HTTP-cache release test matrix in AUDIT.md. The custom CSS/JavaScript CMS element remains intentional for trusted editors.

## [1.2.23] - 2026-09-13

### Added
- Added a reusable source and security audit in `AUDIT.md`, including architecture, prioritized findings, verification limits, and a recheck guide for future changes.

## [1.2.22] - 2026-08-30

### Added
- Added new **Related Products** (`related-products`) CMS block and element for Product Detail Page layouts, automatically fetching product cross-selling categories and rendering each category with its H2 title and a product carousel.
- Added cross-selling selection configuration (`carouselIndex`) allowing merchants to display all cross-selling groups under each other or restrict the block to a specific group (1st, 2nd, 3rd, 4th, or 5th cross-selling group).
- Added comprehensive carousel options to Related Products matching the Custom Product Carousel (navigation arrows, navigation dots with inside/outside positioning, autoplay, autoplay speed, and maximum height).
- Added new **"Do not show when there is no content"** section setting to the CMS section settings sidebar in Administration (`sw-cms-section-config`), dynamically omitting the section markup in the Storefront when the section's blocks contain no output.
- Added new **"Show only for customer group"** section setting to the CMS section settings sidebar in Administration (`sw-cms-section-config`), allowing sections to be selectively rendered for specific customer groups or all visitors.
- Added `HttpCacheSubscriber` to include the active customer group ID in the Storefront HTTP cache hash (`HttpCacheCookieEvent`), preventing cross-customer group cache contamination when customer-group-specific sections are used.
- Added English, German, and Dutch translations for the Related Products CMS block, element, configuration options, and section settings.
- Added `RelatedProductsCmsElementResolver` service leveraging `AbstractProductCrossSellingRoute`.

## [1.2.21] - 2026-08-30

### Changed
- Standardized all CMS Block and Element Storefront SCSS stylesheets to use the **Design Token Color System** with primary `--ecw-mapped-color-*` CSS variables and robust 3-tier fallbacks (`var(--ecw-mapped-color-<token>, var(--bs-<var>, <fixed-value>))`).
- Updated shared carousel navigation controls, indicator dots, category headers, CTA buttons and cards, custom carousels, FAQ harmonica, harmonica list, flexible image and text, icon list, image-text quartet, magazine quotes, manufacturer carousels/grids, statistics, and subcategory carousels/grids to seamlessly inherit custom theme tokens when installed in client shops while remaining fully functional on standard themes.

### Added
- Added `AGENTS.md` and `style/COLOR_SYSTEM.md` providing comprehensive design token rules, color catalog mappings, and development guidelines for future AI agents working on the plugin.

## [1.2.20] - 2026-08-30

### Added
- Added Schema.org `FAQPage` rich snippets (JSON-LD structured data) to **FAQ Harmonica** (`faq-harmonica`) storefront template, automatically generating valid questions (`@type: Question`) and answers (`@type: Answer`) for SEO indexing.
- Added new **Harmonica List** (`harmonica-list`) CMS block and element as a non-FAQ accordion list offering the identical features, collapse behavior, and 5 theme variations (`clean`, `boxed`, `pill-block`, `editorial-numbered`, `accent-line`) without FAQ structured data markup.
- Added English, German, and Dutch snippet translations for the new Harmonica List CMS block and element.

### Changed
- Optimized accordion signifiers across all 5 themes in both **FAQ Harmonica** (`faq-harmonica`) and **Harmonica List** (`harmonica-list`) based on Nielsen Norman Group (NN/g) usability research: standardized on rotating caret/chevron signifiers pointing downward when closed and smoothly rotating 180° when expanded, eliminating navigation-ambiguous right arrows.

## [1.2.19] - 2026-08-30

### Fixed
- Fixed **Responsive Image** (`responsive-image`) administration preview component to dynamically display the media image according to the selected editor device view switch position (Desktop, Tablet, Mobile) and image availability fallbacks.
- Added asynchronous media entity loading in Administration layout editor component when opening saved layouts or updating configurations.
- Added explicit `defaultData` registration (`mediaDesktop`, `mediaTablet`, `mediaMobile`) and reactive object replacement in element configuration handlers to ensure instant Vue 3 preview reactivity.

## [1.2.18] - 2026-08-06

### Added
- Added theme selection capability to **FAQ Harmonica** (`faq-harmonica`) CMS element with 5 theme variations: Minimal Clean Dividers (`clean`), Floating Cards (`boxed`), Accent Toggle Block (`pill-block`), Modern Numbered (`editorial-numbered`), and Left Accent Border (`accent-line`).
- Added theme configuration tab in Administration editor for FAQ Harmonica with Vue 3 reactive getter/setter and `v-model:value` binding.
- Updated Storefront Twig and SCSS templates to dynamically adapt FAQ Harmonica themes to the active Shopware theme colors (`$primary`, `$secondary`, `$tertiary`, `$border-color`, `$card-bg`).

## [1.2.17] - 2026-08-06

### Fixed
- Fixed vertical alignment of button icons (`btn-icon-before`, `btn-icon-after`, `icon`) and button text (`btn-text`) in the **Button** CMS element (`cms-element-button`) and Administration editor/preview components to ensure icons and text are strictly centered vertically regardless of theme font metrics or button line-height overrides.

## [1.2.16] - 2026-08-06

### Fixed
- Fixed **Category Header** (`category-header`) Design 5 (Diagonal Split) diagonal angle alignment so the orange divider line and image edge share the exact same diagonal angle, placing the orange divider line directly on the point where the image begins.

## [1.2.15] - 2026-08-06

### Added
- Added `Display description` configuration switch setting to **Subcategory Carousel** and **Subcategory Grid** CMS elements in Administration and Storefront views.
- Added intelligent paragraph concatenation for multi-paragraph category descriptions in PHP resolvers (`SubcategoryCarouselCmsElementResolver` and `SubcategoryGridCmsElementResolver`), appending missing sentence punctuation and separating paragraphs with proper spacing.

### Fixed
- Fixed subcategory sort order in **Subcategory Carousel** (`subcategory-carousel`) and **Subcategory Grid** (`subcategory-grid`) CMS elements to strictly respect the position defined in the category tree (`afterCategoryId`) for both single and multi-level subcategory configurations.

## [1.2.14] - 2026-08-06

### Fixed
- Fixed missing Storefront block template (`cms-block-custom-code.html.twig`) for **Custom Code** block.
- Fixed code editor field labels and titles in Administration CMS layout editor configuration modal for **Custom Code** element (`cms-element-custom-code`).
- Fixed reactive data binding in Administration config component by calling `this.onChange()` on computed setters.
- Fixed snippet namespaces for element registration labels in English, German, and Dutch.

## [1.2.13] - 2026-08-06

### Added
- Added vertical alignment configuration option (Top, Middle, Bottom) for the **Button** CMS element (`cms-element-button`).
- Added vertical alignment flexbox CSS classes in Administration layout editor component and Storefront layout styles.
- Added English, German, and Dutch snippet translations for vertical alignment setting.

## [1.2.12] - 2026-08-05

### Added
- Added new **Flexible Image and Text** CMS block and element (`cms-element-flexible-image-text` / `cms-block-flexible-image-text`).
- Added support for rich text editor content (`sw-text-editor`), media library image uploads (`sw-media-compact-upload-v2`), photo/polaroid caption input, and responsive image thumbnail rendering (`sw_thumbnails`).
- Added layout position setting: **Image Left + Text Right** vs **Text Left + Image Right** (with automatic mobile stacking ensuring the image always stays on top).
- Added customizable column proportions: **25% - 75%**, **33% - 66%**, **50% - 50%**, **66% - 33%**, and **75% - 25%**.
- Added entrance animations: **Slide in (from left/right)**, **Fade in**, and **Zoom in** powered by a Storefront `IntersectionObserver` plugin.
- Added 5 presentation themes: **Traditional**, **Polaroid** (framed photo card with drop-shadow, tilt angle, and caption), **Offset** (overlapping frame), **Rounded** (dashed container with pill-rounded image), and **Stacked** (vertical full-width banner & content card).

## [1.2.11] - 2026-08-05


### Added
- Added new **Icon List** CMS block and element (`cms-element-icon-list` / `cms-block-icon-list`).
- Added support for standard Shopware SVG icons, custom icon CSS classes (`<i>` tag support for custom icon libraries like FontAwesome or Bootstrap Icons), and no-icon mode.
- Added **Horizontal List** (centered auto-fit grid presentation) and **Vertical List** (stacked row presentation with left-aligned icons) layout modes.
- Added display animations (**Insert one by one (fade)**, **Insert one by one (sliding in from right)**, **Insert one by one (sliding in from left)**) with Storefront `IntersectionObserver` triggers and staggered transitions.
- Added item reordering controls (Move Up / Move Down) and optional URL link configuration per item.

## [1.2.10] - 2026-08-05

### Fixed
- Refactored CTA element button styling in Storefront and Administration to rely completely on theme button styles (`btn`, `btn-primary`, `btn-secondary`, etc.).
- Fixed background image loading and rendering in Administration layout editor previews by fetching media entities asynchronously when media IDs are present.
- Fixed overlay stacking (`z-index`) and container rendering for CTA background images in Administration editor component.

## [1.2.9] - 2026-08-05

### Added
- Added individual button design / variant selection for Primary and Secondary buttons in CTA block (`primary`, `secondary`, `outline-primary`, `outline-secondary`, `light`, `dark`, `link`).
- Added Layout Structure choices for CTA block: `Vertical (Buttons side-by-side)`, `Vertical (Buttons stacked)`, and `Horizontal (Content left, buttons right)`.
- Updated Administration configuration panel and Storefront SCSS/Twig layout templates to support responsive orientation switching and dynamic button variants.

## [1.2.8] - 2026-08-05

### Added
- Added new **Button** CMS block and element (`cms-element-button` / `cms-block-button`).
- Added button variant selection: Primary (`btn-primary`), Secondary (`btn-secondary`), Outline Primary (`btn-outline-primary`), Outline Secondary (`btn-outline-secondary`), and Link (`btn-link`).
- Added width configuration: Content Width (`auto`) vs Full Width (`100%`).
- Added alignment setting (Left, Center, Right) for content-width buttons.
- Integrated Shopware icon selector for optional icons before and/or after the button label.
- Added link configuration options (URL, Target `_self`/`_blank`, and Title/Aria-label for accessibility).

## [1.2.7] - 2026-08-05

### Added
- Added extra item properties to `Custom Carousel`: item date, show start date, show end date, category text, and category pill style (`primary`, `secondary`, `tertiary`).
- Added drag-and-drop reordering as well as up/down movement controls for carousel items in the Administration configuration panel.
- Added 5 themes for custom carousel: `Classic` (card with shadow), `Minimal` (clean background with no border or shadow), `Category` (category accent), `Horizontal` (horizontal split card layout), and `Media` (overlay title with readability drop-shadow).
- Added `Number of items to display` setting (`itemsToDisplay`) to cap displayed active items while permitting generic fallback items.
- Added `Highlight active item` setting to enlarge the active visible card with the primary brand border color.
- Updated Administration layout editor component to display the first 3 items in the preview grid reflecting the selected theme.

## [1.2.6] - 2026-07-26

### Added
- Added new **Statistics** CMS block and element to display animated stats grids.
- Added 3 distinct presentation themes: **Clean Design** (columns without borders/background), **Boxed Design** (card with subtle gradient background and item dividers), and **Clean Divided** (column grid with subtle dividers).
- Integrated Shopware icon selector dropdown for statistic items.
- Added smart count-up number animation in Storefront using `IntersectionObserver` that dynamically parses numbers, currencies, decimals, and suffixes.
- Added configurable intro text section.

## [1.2.5] - 2026-07-26

### Fixed
- Refactored SCSS stylesheets for Category Header CMS block & element, eliminating all `!important` flags in favor of strict selector hierarchy.
- Pixel-matched all 5 Category Header design styles to Figma specifications with pure semantic `h1` and `p` typography inheriting from environment font configuration.

## [1.2.4] - 2026-07-26

### Added
- Added Category Header CMS block and element displaying current category title, subtitle, description, and media image.
- Implemented 5 distinct design styles (Minimal Card, Accent Frame, Dark Overlay, Circle Frame, and Diagonal Split) with selection in block/element configuration.
- Added `ultimate_cms_tools_subtitle` custom field to categories for rendering category subtitles.

## [1.2.3] - 2026-07-26

### Added
- Added "Display on mobile device" setting (1 column vs 2 columns) to Manufacturer Grid and Subcategory Grid CMS elements.
- Updated storefront grid templates and SCSS layouts to support responsive 2-column mobile presentation.

## [1.2.2] - 2026-07-26

### Added
- Added display settings for Logo (image), Title, and Description to Manufacturer Grid and Manufacturer Carousel CMS elements.
- Enabled all display options by default with full administration switch fields and storefront template conditions.

## [1.2.1] - 2026-07-26

### Added
- Implemented endless infinite rotation for all card carousel CMS elements (`subcategory-carousel`, `manufacturer-carousel`, `custom-carousel`, `custom-product-carousel`).
- Seamless card cloning and wrap-around detection preventing reverse scrolling when reaching the last card.
- Synchronized active dot index calculation on loop wrap-around so dot 0 highlights when returning to the first card.

## [1.2.0] - 2026-07-26

### Added
- Standardized configuration settings across all carousel CMS elements (`common-slider`, `custom-carousel`, `custom-product-carousel`, `manufacturer-carousel`, `subcategory-carousel`): Show Navigation Arrows, Show Navigation Dots, Dots position (Inside/Outside), Autoplay, Autoplay speed (ms), and Max-height (px).
- Centralized SCSS for navigation arrows, dots, and height adaptiveness in a shared stylesheet `_carousel-shared.scss`.

## [1.1.1] - 2026-07-23

### Added
- Added minimum height configuration option (`minHeight`) to the CTA CMS element & block, ensuring essential background images remain visible.
- Added English, German, and Dutch translations for the minimum height CTA setting.

## [1.1.0] - 2026-07-22

### Added
- Added Manufacturer Grid and Manufacturer Carousel CMS blocks and elements.
- Added custom field set for Manufacturers (`Show in Grid` and `Show in Carousel`).
- Added non-cropped, centered logo presentation styling for manufacturers.
- Added smart internal vs. external URL target detection for manufacturer links.

## [1.0.4] - 2026-07-09

### Added
- Added 'Display image' setting switch to Subcategory Carousel and Subcategory Grid CMS elements configuration.
- Added Dutch and German translations for the 'Display image' setting.

## [1.0.3] - 2026-07-08

### Added
- Added category and subcategory filtering options to the Custom Product Carousel CMS element configuration when "Latest" or "Sale" selection type is selected.
- Added Dutch and German snippet translations for category filter labels and placeholders.
