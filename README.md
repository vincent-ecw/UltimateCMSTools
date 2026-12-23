# Ultimate CMS Tools

<img src="src/Resources/config/plugin.png" alt="Ultimate CMS Tools icon" width="96" height="96" />

A collection of CMS blocks and elements that enhance Shopware's Shopping Experiences with features that are essential for modern e-commerce page building.

Version **2.2.0** adds [Image display](#image-display) settings (fit, position and frame ratio) to every image element, so images are no longer cut off unintentionally.

Version **2.0.1** fixes standard Shopware image rendering inside grids, including unequal column widths.

Version **2.0.0** introduces the optional Grid builder with independent names for coexistence with legacy grids. See the [migration guide](docs/GRID-MIGRATION.md) before upgrading early grid development versions.

## Table of Contents

- [Installation](#installation)
- [Available CMS Blocks](#available-cms-blocks)
  - [1. Common Slider](#1-common-slider)
  - [2. Subcategory Carousel](#2-subcategory-carousel)
  - [3. FAQ Harmonica](#3-faq-harmonica)
  - [4. Custom Code Block](#4-custom-code-block)
  - [5. Custom Carousel](#5-custom-carousel)
  - [6. Responsive Image](#6-responsive-image)
  - [7. Call to Action (CTA)](#7-call-to-action-cta)
  - [8. Magazine Quote](#8-magazine-quote)
  - [9. Image and Text Quartet](#9-image-and-text-quartet)
  - [10. Subcategory Grid](#10-subcategory-grid)
  - [11. Manufacturer Grid](#11-manufacturer-grid)
  - [12. Manufacturer Carousel](#12-manufacturer-carousel)
  - [13. Custom Product Carousel](#13-custom-product-carousel)
  - [14. Category Header](#14-category-header)
  - [15. Statistics](#15-statistics)
  - [16. Button](#16-button)
  - [17. Icon List](#17-icon-list)
  - [18. Flexible Image and Text](#18-flexible-image-and-text)
  - [19. Harmonica List](#19-harmonica-list)
  - [20. Related Products](#20-related-products)
  - [21. Single Product](#21-single-product)
  - [22. Alert Message](#22-alert-message)
  - [23. Page Structure Grid Blocks](#23-page-structure-grid-blocks)
- [Section Settings Enhancements](#section-settings-enhancements)
- [Design Token Color System](#design-token-color-system)
- [Development and Compilation](#development-and-compilation)
- [Source and Security Audit](#source-and-security-audit)


---

## List elements start empty

Icon List, Statistics, FAQ Harmonica and Harmonica List no longer contain demo items: a new element starts with an empty list and shows a hint in the layout editor until items are added. This keeps the editor, the saved configuration and the storefront identical. Background: [Icon List stability investigation](docs/ICON-LIST-STABILITY.md).

---

## Installation

### Option 1: Via Composer (Recommended)
Add the plugin dependency to your Shopware 6 project:

```bash
composer require vincentbourgonje/ultimate-cms-tools
bin/console plugin:refresh
bin/console plugin:install --activate UltimateCmsTools
bin/console cache:clear
```

### Option 2: Via GitHub Release Archive
1. Download the latest release `.zip` archive from [GitHub Releases](https://github.com/drunkenunicorn1972/ultimate-cms-tools/releases).
2. Extract the archive into your project's `custom/plugins/UltimateCmsTools` directory.
3. Run the standard Shopware CLI commands to register and activate the plugin:

```bash
bin/console plugin:refresh
bin/console plugin:install --activate UltimateCmsTools
bin/console cache:clear
```

---

## Available CMS Blocks

All blocks registered by this plugin are grouped under the custom block category **Ultimate CMS Tools** in the CMS layout editor.

> [!NOTE]
> All carousel elements (`Common Slider`, `Custom Carousel`, `Custom Product Carousel`, `Manufacturer Carousel`, `Subcategory Carousel`) share a standardized set of settings under their **Settings** tab:
> * **Show Navigation Arrows (`navigationArrows`):** Toggles navigation left/right arrows.
> * **Show Navigation Dots (`navigationDots`):** Toggles pagination dots.
> * **Dots Position (`navigationDotsPosition`):** `Inside` (overlay over slider bottom) or `Outside` (positioned below slider).
> * **Autoplay (`autoplay`):** Enables automatic slide cycling.
> * **Autoplay Speed (`autoplaySpeed`):** Time in ms per slide (e.g. 5000 = 5s).
> * **Max Height (`maxHeight`):** Maximum height in pixels (e.g. 500). Images scale and adapt automatically without being cut off.

### Image display

Every element that shows images has an **Image display** group in its **Settings** tab. Elements without settings of their own get a new Settings tab for it. Existing layouts keep their current look until you change these settings: **Theme default** uses the fit, position and frame shape each element had before.

* **Image fit (`imageFit`):** `Theme default`, `Cover` (fills the frame, crops the edges), `Contain` (shows the whole image, with empty space around it), `Scale down` (like Contain, but never enlarges small images) or `Stretch` (fills the frame and distorts the image). Every option except Stretch keeps the image's aspect ratio.
* **Image position (`imagePosition`):** The focal point: which part stays visible when cropping, or where the image sits inside its frame. `Center`, `Top`, `Bottom`, `Left`, `Right` or a corner.
* **Image frame ratio (`imageRatio`, tile and card elements only):** `Original image ratio` gives every frame the shape of its own image, so nothing is cropped and there is no empty space; tiles can then differ in height. Fixed ratios: `1:1`, `4:3`, `3:4`, `3:2`, `2:3`, `16:9`, `21:9`. For identical tiles, pick the ratio of your images (e.g. 1:1 for square product photos). Themes with a fixed image shape (Playful, Modern, Horizontal) keep their shape.

| Element | Settings | Theme default |
| --- | --- | --- |
| Custom Carousel, Subcategory Carousel, Subcategory Grid | Fit, position, frame ratio | Cover in a 4:3 frame (Custom Carousel Media theme: 20:17) |
| Manufacturer Carousel, Manufacturer Grid | Fit, position, frame ratio | Contain in a 5:3 frame |
| Common Slider | Fit, position | Cover; applies when Max Height limits the slide |
| Responsive Image, Image and Text Quartet, Flexible Image and Text | Fit, position | Contain; applies when the height is limited (Max Height, 500px Quartet limit, Stacked theme) |
| Category Header, Call to Action | Fit (Cover, Contain, Stretch), position | Cover; also applies to background images |
| Custom Product Carousel, Related Products, Single Product | Product image mode (`displayMode`): Standard, Cover, Contain | Shopware's product card modes; Standard for carousels, Contain for Single Product |

The storefront always loads the best image size: the visible image box is measured, and the source width is calculated for the selected fit (Cover and Stretch fill both dimensions; Contain and Scale down only need the visible image). Settings are validated against fixed lists before they reach the page.

---

### 1. Common Slider

A fully responsive, highly configurable image and banner slider. It allows you to specify different media assets for Desktop, Tablet, and Mobile devices to optimize page performance and layout across all breakpoints.

* **Block Name:** `common-slider`
* **Element Name:** `common-slider`

#### Configuration Options

The configuration modal is split into two tabs:

##### Content Tab
Allows you to add, remove, and manage individual slides. For each slide, you can configure:
* **Desktop Image (`mediaIdDesktop`):** The image displayed on viewport widths >= 992px.
* **Tablet Image (`mediaIdTablet`):** The image displayed on viewport widths >= 768px and < 992px.
* **Mobile Image (`mediaIdMobile`):** The image displayed on viewport widths < 768px.
* **Title (Optional):** Heading text displayed as an overlay on the slide.
* **Button Text (Optional):** Label for the Call-to-Action (CTA) button overlay. Leave it empty (and fill in a Button URL) to make the whole slide clickable instead of showing a button.
* **Button URL (Optional):** Destination link for the CTA button, or for the whole slide when no Button Text is set. The slide link is named after the slide title, the image alt text, or "Open slide N" for screen readers.
* **Button Target:** Opens the link in the same window (`_self`) or in a new tab/window (`_blank`).

##### Settings Tab
Global settings that apply to the entire slider:
* **Show Navigation Arrows (`navigationArrows`):** Toggles the left and right navigation arrows.
* **Show Navigation Dots (`navigationDots`):** Toggles the pagination dots at the bottom.
* **Dots Position (`navigationDotsPosition`):** Positions the dots inside the slider area (`inside`) or below the slider (`outside`).
* **Slider Effect (`effect`):** Transition effect between slides (`Slide`, `Fade`, `Surprise (Zoom Out)`).
* **Autoplay Speed (ms) (`autoplaySpeed`):** Time in milliseconds each slide stays visible (e.g., `5000` = 5 seconds).
* **Max Height (px) (`maxHeight`):** Limit the height of the slider to a maximum value in pixels (e.g., `500`).

---

### 2. Subcategory Carousel

A carousel displaying the subcategories of the active category. It is ideal for category landing pages and product list pages to guide customers deeper into the catalog.

* **Block Name:** `subcategory-carousel`
* **Element Name:** `subcategory-carousel`
* **Themes:** Classic (unchanged default), Badge (name only), Basic (square image card with description), Playful (circular image and centered name), and Modern (image with a white title over a black-to-transparent gradient). Select **Theme** in the element configuration. Image visibility remains configurable; descriptions appear only in Classic and Basic.
* **Theme classes:** The CMS element receives `subcategory-theme-{theme}`, and each category link receives `subcategory-card--{theme}`. Missing or invalid themes fall back to Classic.


#### Configuration Options

* **Show all subcategories (`showAllSubcategories`):**
  * **Disabled (default):** Fetches only the direct children (immediate subcategories) of the active category.
  * **Enabled:** Recursively fetches all descendant subcategories deep down the catalog tree.
* **Display image (`displayImage`):** Toggles category image visibility on item cards.
* Standard carousel settings (Arrows, Dots, Autoplay, Max-Height).

---

### 3. FAQ Harmonica

A collapsible Bootstrap accordion designed for Frequently Asked Questions (FAQs). It features automated Schema.org `FAQPage` rich snippets (JSON-LD structured data) for SEO indexing, support for custom uploaded image icons, built-in Shopware vector icons, and 5 dynamic theme variations that adapt seamlessly to active Shopware theme colors (`$primary`, `$secondary`, `$tertiary`).

* **Block Name:** `faq-harmonica`
* **Element Name:** `faq-harmonica`
* **Rich Snippets:** Outputs Schema.org JSON-LD `<script type="application/ld+json">` (`@type: FAQPage`, `@type: Question`, `@type: Answer`) automatically.

#### Configuration Options

The configuration modal features two tabs:

##### Content Tab
Manage a dynamic list of collapsible FAQ items. For each item:
* **Icon (`mediaId` / `icon`):** Upload an image file (recommended size: `24x24 px`) or input a standard Shopware icon name (e.g., `regular-comments` or `regular-question-circle-s`).
* **Question (`title`):** The text displayed on the header button of the accordion item.
* **Answer (`content`):** A rich-text area (utilizing the built-in `sw-text-editor`) containing the body of the answer.

##### Settings Tab
* **Accordion Theme (`theme`):** Choose from 5 distinct visual styles:
  * **Minimal Clean Dividers (`clean`):** Sleek minimal list layout with hairline horizontal dividers.
  * **Floating Cards (`boxed`):** Floating card boxes with rounded corners, subtle drop shadows, and active primary border outlines.
  * **Accent Toggle Block (`pill-block`):** Elementor-inspired side block button featuring solid `$primary` or `$secondary` badge toggles (`+` / `-`).
  * **Modern Numbered (`editorial-numbered`):** High-impact editorial design with auto-formatted item numbers (`01`, `02`...), diagonal arrow toggles (`↗`), and solid color background row fills when active.
  * **Left Accent Border (`accent-line`):** Clean card rows highlighted with a bold 4px vertical accent bar on the left edge when expanded.

---

### 4. Custom Code Block

An advanced layout tool enabling developers and administrators to inject custom, inline CSS and JavaScript directly into a specific CMS page.

* **Block Name:** `custom-code`
* **Element Name:** `custom-code`

#### Configuration Options

Contains two code editors powered by the Shopware admin code component:
* **CSS Code (`cssCode`):** An editor with CSS syntax highlighting. Code is automatically wrapped inside storefront `<style>` tags.
* **JavaScript Code (`jsCode`):** An editor with JavaScript syntax highlighting. Code is automatically wrapped inside storefront `<script>` tags.

---

### 5. Custom Carousel

A fully custom carousel that matches the look and feel of the subcategories carousel, allowing website managers to manually configure individual slides.

* **Block Name:** `custom-carousel`
* **Element Name:** `custom-carousel`

#### Configuration Options

Manage a dynamic list of carousel items with drag-and-drop reordering. For each item:
* **Title (`title` - Mandatory):** Heading text for the item card.
* **Description (`description` - Optional):** Multi-line text block shown on the item card.
* **Category (`category` - Optional):** Text tag displayed as a pill badge (`Primary`, `Secondary`, or `Tertiary` style).
* **Item Date (`itemDate` - Optional):** Display date formatted according to storefront localization settings.
* **Show Start / End Date (`showStartDate` / `showEndDate` - Optional):** Time-sensitive visibility window for automated publishing and expiration.
* **Image (`mediaId` - Optional):** Upload an image file or choose one from the media manager (defaults to Shopware placeholder if omitted).
* **Button URL (`buttonUrl` - Optional):** Destination URL link for the card.
* **Button Target (`buttonTarget` - Optional):** Opens the URL in the same window (`_self`) or in a new tab/window (`_blank`).

#### Carousel Theme & Display Settings:
* **Carousel Theme (`theme`):** Select between 5 distinct design styles:
  1. `Classic`: Card layout with rounded corners and subtle shadow.
  2. `Minimal`: Clean background layout without borders or shadows.
  3. `Category`: Layout prioritizing category pill and date meta info.
  4. `Horizontal`: Side-by-side image and text layout on desktop viewports.
  5. `Media`: Image-focused overlay layout with title drop-shadow for high contrast readability.
* **Number of items to display (`itemsToDisplay`):** Caps the maximum visible active items (allowing generic fallback items to auto-fill as time-sensitive posts expire).
* **Highlight active item (`highlightActiveItem`):** Enlarges the active slide card with a 2px primary brand border.
* Standard carousel settings (Arrows, Dots, Autoplay, Max-Height).

---

### 6. Responsive Image

A CMS element providing high-performance responsive image rendering using a semantic HTML5 `<picture>` tag. It allows target-specific image assets to be selected for desktop, tablet, and mobile viewport sizes.

* **Block Name:** `responsive-image`
* **Element Name:** `responsive-image`

#### Configuration Options

* **Desktop Image (`mediaDesktop` - Mandatory):** The fallback image and source displayed on desktop viewports.
* **Tablet Image (`mediaTablet` - Optional):** Custom source displayed on tablet viewports (up to 767px wide).
* **Mobile Image (`mediaMobile` - Optional):** Custom source displayed on mobile viewports (up to 576px wide).
* **Maximum Width / Height (`maxWidth` / `maxHeight` - Optional):** Limits in pixels, shared by all device images. Leave empty or use `0` for no limit; positive integers up to `10000` are supported. Images remain responsive and retain their proportions without cropping. The CMS editor preview reflects these limits (with its existing 350px preview height when no height limit is set).
* **Alt Text (`altText` - Optional):** Alternative text description for accessibility and SEO.
* **Link URL (`linkUrl` - Optional):** Makes the entire image clickable, redirecting to this URL.
* **Link Target (`linkTarget` - Optional):** Sets whether to open the URL in the same tab (`_self`) or in a new window (`_blank`).

---

### 7. Call to Action (CTA)

A highly flexible Call to Action banner card designed to capture user engagement. It supports rich typography, secondary styling buttons, and background images with modern, interactive style presets.

* **Block Name:** `cta`
* **Element Name:** `cta`

#### Configuration Options

* **Title (`title` - Optional):** Large header text.
* **Subtitle (`subtitle` - Optional):** Multi-line secondary description.
* **Primary Button Text (`buttonText` - Optional):** Label for the primary action button.
* **Primary Button URL (`buttonUrl` - Optional):** URL destination for the primary action.
* **Primary Button Target (`buttonTarget` - Optional):** Target window context (`_self` or `_blank`).
* **Primary Button Design (`buttonVariant` - Optional):** Select button variant (`primary`, `secondary`, `outline-primary`, `outline-secondary`, `light`, `dark`, `link`). Relying on theme button styling.
* **Secondary Button Text (`buttonSecondaryText` - Optional):** Label for the optional secondary action button.
* **Secondary Button URL (`buttonSecondaryUrl` - Optional):** URL destination for the secondary action.
* **Secondary Button Target (`buttonSecondaryTarget` - Optional):** Target window context (`_self` or `_blank`).
* **Secondary Button Design (`buttonSecondaryVariant` - Optional):** Select button variant (`primary`, `secondary`, `outline-primary`, `outline-secondary`, `light`, `dark`, `link`). Relying on theme button styling.
* **Layout Structure (`layout` - Optional):**
  - `vertical-inline`: Title/subtitle top, buttons side-by-side below.
  - `vertical-stacked`: Title/subtitle top, buttons stacked vertically below.
  - `horizontal`: Title/subtitle on left side, buttons stacked on right side.
* **Background Image (`backgroundImage` - Optional):** Image mapped behind the text content of the card.
* **Minimum Height (`minHeight` - Optional):** Sets a minimum height (e.g. `400px` or `400`) for the CTA block.
* **Style Preset (`style` - Optional):** `split-minimal`, `neo-brutal`, `glassmorphic`, `hero-spotlight`, `interactive-card`.
* **Text Color (`textColor` - Optional):** Toggles between `dark` and `light` text rendering modes.

---

### 8. Magazine Quote

A dedicated layout component designed for editorial blocks, magazine articles, or quotes. It allows highlighting significant quotes alongside optional author profiles and stylized typography.

* **Block Name:** `magazine-quote`
* **Element Name:** `magazine-quote`

#### Configuration Options

* **Quote (`quote` - Mandatory):** The body of the quotation.
* **Author Name (`authorName` - Optional):** The name of the quoted author.
* **Author Profile Image (`authorImage` - Optional):** Profile avatar displayed in a circular wrapper next to or below the quote.
* **Style Preset (`style` - Optional):** `provia`, `velvia`, `classic-chrome`, `astia`, `acros`.

---

### 9. Image and Text Quartet

A structured element displaying content in two distinct rows, alternating image and text blocks for a balanced layout. It features deep responsive image customization per breakpoint, custom ratios, and built-in mobile layout optimization.

* **Block Name:** `image-text-quartet`
* **Element Name:** `image-text-quartet`

#### Configuration Options

For both Row 1 and Row 2:
* **Desktop Image (`media1Desktop` / `media2Desktop` - Mandatory):** Main desktop image.
* **Tablet Image (`media1Tablet` / `media2Tablet` - Optional):** Specific image asset for tablet viewports.
* **Mobile Image (`media1Mobile` / `media2Mobile` - Optional):** Specific image asset for mobile viewports.
* **Alt Text (`altText1` / `altText2` - Optional):** Alternative text description.
* **Text (`text1` / `text2` - Optional):** HTML/Rich-text description rendered using the built-in WYSIWYG editor.
* **Column Ratio (`ratio1` / `ratio2` - Optional):** `50-50`, `70-30`, or `30-70`.

---

### 10. Subcategory Grid

Displays the subcategories of the active category in a responsive grid layout.

* **Block Name:** `subcategory-grid`
* **Element Name:** `subcategory-grid`
* **Badge layout:** Content-width badges flow next to each other with 24px horizontal and vertical gaps, wrapping onto the next row when space runs out. Grid column settings do not apply to this theme.
* **Themes:** Classic (unchanged default), Badge (name only), Basic (square image card with description), Playful (circular image and centered name), and Modern (image with a white title over a black-to-transparent gradient). Select **Theme** in the element configuration. Image visibility remains configurable; descriptions appear only in Classic and Basic.
* **Theme classes:** The CMS element receives `subcategory-theme-{theme}`, and each category link receives `subcategory-card--{theme}`. Missing or invalid themes fall back to Classic.


#### Configuration Options

* **Show all subcategories (`showAllSubcategories`):** Toggles fetching immediate children vs deep descendant subcategories.
* **Display image (`displayImage`):** Toggles category image visibility.
* **Display on mobile device (`columnsMobile`):** Choice of `1 column` (default) or `2 columns` layout presentation on mobile viewports.

---

### 11. Manufacturer Grid

Displays brand manufacturers in a clean responsive grid layout.

* **Block Name:** `manufacturer-grid`
* **Element Name:** `manufacturer-grid`
* **Sorting:** Choose **Sort by: Alphabetical** (default) or **Sorting order**, then Ascending (default) or Descending. For numeric ordering, set **Sorting order** in the manufacturer’s Ultimate CMS Tools custom fields. Empty numeric values sort first ascending and last descending; numeric ties sort by name A–Z. The integer field is registered on plugin activation or update. Technical name: `ultimate_cms_tools_manufacturer_sorting_order`.

#### Configuration Options

* **Display logo (`displayLogo`):** Toggles manufacturer logo image visibility.
* **Display title (`displayTitle`):** Toggles manufacturer name title visibility.
* **Display description (`displayDescription`):** Toggles manufacturer description visibility.
* **Display on mobile device (`columnsMobile`):** Choice of `1 column` (default) or `2 columns` layout presentation on mobile viewports.

---

### 12. Manufacturer Carousel

A carousel displaying brand manufacturers with configurable display toggles.

* **Block Name:** `manufacturer-carousel`
* **Element Name:** `manufacturer-carousel`
* **Sorting:** Choose **Sort by: Alphabetical** (default) or **Sorting order**, then Ascending (default) or Descending. For numeric ordering, set **Sorting order** in the manufacturer’s Ultimate CMS Tools custom fields. Empty numeric values sort first ascending and last descending; numeric ties sort by name A–Z. The integer field is registered on plugin activation or update. Technical name: `ultimate_cms_tools_manufacturer_sorting_order`.

#### Configuration Options

* **Display logo (`displayLogo`):** Toggles manufacturer logo image visibility.
* **Display title (`displayTitle`):** Toggles manufacturer name title visibility.
* **Display description (`displayDescription`):** Toggles manufacturer description visibility.
* Standard carousel settings (Arrows, Dots, Autoplay, Max-Height).

---

### 13. Custom Product Carousel

A product carousel displaying dynamic or manually selected product cards.

* **Block Name:** `custom-product-carousel`
* **Element Name:** `custom-product-carousel`

#### Configuration Options

* **Product Selection Type (`productsType`):** `Manual` selection, `Latest` products, `Sale` items, or `Top Sellers`.
* **Category Filter (`categoryId` - Optional):** Filters latest or sale product selections to specific category branches.
* **Max Products (`maxProducts`):** Maximum number of product items to fetch and display.
* Standard carousel settings (Arrows, Dots, Autoplay, Max-Height).

---

### 14. Category Header

Displays the active category's header section with title, subtitle, description, and image, styled across 5 distinct visual designs.

* **Block Name:** `category-header`
* **Element Name:** `category-header`

#### Configuration Options

* **Design Style (`design`):** Choice of 5 visual layouts:
  * `design-1`: Minimal Card (Soft blue-gray rounded card with right image).
  * `design-2`: Accent Frame (White card with amber subtitle badge and rotated image frame).
  * `design-3`: Dark Overlay (Dark navy hero banner with background image and gradient overlay).
  * `design-4`: Circle Frame (Light container with horizontal accent line subtitle and double-ring circular image).
  * `design-5`: Diagonal Split (Angled dark navy section with gold divider line and right-side clipped image).
* **Title Override (`title` - Optional):** Custom title overriding category name / `Page title` custom field.
* **Subtitle Override (`subtitle` - Optional):** Custom subtitle overriding category `Subtitle` custom field.
* **Description Override (`description` - Optional):** Custom description overriding category description.
* **Image Override (`media` - Optional):** Custom image overriding category media asset.

---

### 15. Statistics

Displays an animated statistics grid featuring custom icons, titles, numbers with count-up animation, sublines, and optional intro text.

* **Block Name:** `statistics`
* **Element Name:** `statistics`

#### Configuration Options

* **Theme Variations (`theme`):** Choice of 3 presentation styles:
  * `clean`: Clean design with columns, bold typography, no border or background.
  * `boxed`: Boxed design with gradient card background, rounded corners, soft shadow, and item dividers.
  * `clean-divided`: Clean design with subtle vertical dividers between elements.
* **Intro Text (`introText` - Optional):** Paragraph / headline text displayed above the statistics grid.
* **Desktop Columns (`columns`):** Choice of 2, 3, or 4 grid columns.
* **Item Repeater (`items`):** Content manager can add, remove, and configure statistic items:
  * **Icon (`icon`):** Selectable from Shopware icon dropdown picker.
  * **Title (`title`):** Label or statistic title.
  * **Number Value (`number`):** Formatted numeric value (e.g. `99.95%`, `2,000+`, `$55M+`, `85%`).
  * **Subline (`subline`):** Explanatory text under the number.

---

### 16. Button

Renders a theme-styled action button with flexible width, alignment, icon pickers (before/after), and link target options.

* **Block Name:** `button`
* **Element Name:** `button`

#### Configuration Options

* **Button Label (`title`):** Text displayed on the button.
* **Target Link URL (`linkUrl`):** Target URL destination.
* **Link Target (`linkTarget`):** Choice of Same Tab (`_self`) or New Tab (`_blank`).
* **Link Title / Tooltip (`linkTitle` - Optional):** Sets `title` and `aria-label` accessibility attributes.
* **Button Style (`variant`):** Choice of 5 theme button styles:
  * `primary`: Primary theme button (`btn-primary`).
  * `secondary`: Secondary theme button (`btn-secondary`).
  * `outline-primary`: Outline primary theme button (`btn-outline-primary`).
  * `outline-secondary`: Outline secondary theme button (`btn-outline-secondary`).
  * `link`: Text link style (`btn-link`).
* **Button Width (`width`):** Choice of Content Width (`auto`) or Full Width (`100%` / `w-100`).
* **Button Alignment (`alignment`):** Alignment when using Content Width (`left`, `center`, `right`).
* **Vertical Alignment (`verticalAlignment`):** Choice of Top (`top`), Middle (`center`), or Bottom (`bottom`) positioning within the slot container.
* **Icon Before Label (`iconBefore`):** Icon from dropdown picker displayed before text (or `none`).
* **Icon After Label (`iconAfter`):** Icon from dropdown picker displayed after text (or `none`).

---

### 17. Icon List

Renders a list of feature items with icons (standard Shopware icons, custom icon classes, or no icon), bold titles, and text descriptions in horizontal or vertical layouts with display animations.

* **Block Name:** `icon-list`
* **Element Name:** `icon-list`

#### Configuration Options

##### Content Tab
* **Item Repeater (`items`):** Add, remove, and reorder items with Move Up / Move Down controls. For each item:
  * **Icon (`icon`):** Select from Shopware icon dropdown, `No icon` (`none`), or `Enter icon class` (`custom`).
  * **Custom Icon Class (`customIconClass`):** Text field shown when `Enter icon class` is selected, inserting an `<i>` tag with specified classes (e.g. `fa-solid fa-rocket` or `bi bi-star`).
  * **Title (`title`):** Item title rendered in bold text.
  * **Description Text (`text`):** Detailed description text.
  * **Link URL (`url` - Optional):** Target destination link.
  * **Link Target (`target` - Optional):** Choice of Same Window (`_self`) or New Tab (`_blank`).

##### Settings Tab
* **Layout Mode (`layout`):** Choice of **Horizontal List** (centered auto-fit column grid) or **Vertical List** (left-aligned stacked rows).
* **Animation on Display (`animation`):** Choice of **None**, **Insert one by one (fade)**, **Insert one by one (sliding in from right)**, or **Insert one by one (sliding in from left)**.

### 18. Flexible Image and Text

* **Technical Names:** `cms-element-flexible-image-text` / `cms-block-flexible-image-text`
* **Description:** A versatile side-by-side or stacked image and rich text block supporting responsive thumbnail rendering (`sw_thumbnails`), custom column split ratios, mobile stacking (image always on top), entrance animations, and 5 distinct presentation themes.

##### Content Tab
* **Image (`media`):** Media library upload or selection.
* **Caption / Label (`caption`):** Optional photo label or Polaroid caption text.
* **Rich Text Content (`content`):** Main text content entered via a rich text editor (`sw-text-editor`).
* **Read more text (`readMoreText`):** Optional extra WYSIWYG text, initially collapsed below the image and main text. Read more expands it; The button sits below the expanded text; Read less collapses it with the same subtle slide/fade animation in reverse. Empty content hides the toggle. HTML is sanitized, collapsed links are excluded from keyboard focus, and reduced-motion preferences disable the animation. Read-more content shares the primary text typography, including line spacing and heading styles. The CMS editor offers an interactive preview.

##### Settings Tab
* **Read more button style (`readMoreButtonStyle`):** Primary (default), Secondary, Outline primary, Outline secondary, Light, Dark, or Text link. Storefront buttons use the active theme's button styles, and the editor preview reflects the selected variant.
* **Read more maximum width (`readMoreMaxWidth`):** Pixels (`800px` or `800`) or percentage (`80%`), including up to two decimal places. Leave empty for full width. The read-more area is always centered horizontally and stays within the available width; text alignment follows the rich-text formatting. Valid limits are greater than zero and at most `10000px` or `100%`.
* **Layout Position (`position`):** Choice of **Image Left + Text Right** or **Text Left + Image Right**. (Automatically stacks vertically with image on top on screens `< 768px`).
* **Column Proportions (`columnSize`):** Choice of **25% - 75%**, **33% - 66%**, **50% - 50%**, **66% - 33%**, or **75% - 25%**.
* **Entrance Animation (`animation`):** Choice of **None**, **Slide in from left / right**, **Fade in**, or **Zoom in**.
* **Presentation Theme (`theme`):** Choice of 5 visual styles:
  * **Traditional:** Clean, classic side-by-side layout.
  * **Polaroid:** Framed photo card with drop-shadow, tilt angle, and bottom caption.
  * **Offset:** Modern overlapping frame design with accent border.
  * **Rounded:** Light container with dashed border and pill-rounded image corners.
  * **Stacked:** Vertical full-width banner image and attached content card.

---

### 19. Harmonica List

A versatile collapsible Bootstrap accordion for general content lists, specifications, feature details, and topic overviews (when FAQ rich snippets are not desired). It provides the exact same functionality, icon support, image uploads, and 5 theme variations as FAQ Harmonica without generating FAQPage structured data markup.

* **Block Name:** `harmonica-list`
* **Element Name:** `harmonica-list`

#### Configuration Options

The configuration modal features two tabs:

##### Content Tab
Manage a dynamic list of collapsible harmonica items. For each item:
* **Icon (`mediaId` / `icon`):** Upload an image file (recommended size: `24x24 px`) or input a standard Shopware icon name (e.g., `regular-comments` or `regular-question-circle-s`).
* **Title (`title`):** The text displayed on the header button of the accordion item.
* **Content (`content`):** A rich-text area (utilizing the built-in `sw-text-editor`) containing the body content.

##### Settings Tab
* **Accordion Theme (`theme`):** Choose from 5 distinct visual styles:
  * **Minimal Clean Dividers (`clean`):** Sleek minimal list layout with hairline horizontal dividers.
  * **Floating Cards (`boxed`):** Floating card boxes with rounded corners, subtle drop shadows, and active primary border outlines.
  * **Accent Toggle Block (`pill-block`):** Elementor-inspired side block button featuring solid `$primary` or `$secondary` badge toggles (`+` / `-`).
  * **Modern Numbered (`editorial-numbered`):** High-impact editorial design with auto-formatted item numbers (`01`, `02`...), diagonal arrow toggles (`↗`), and solid color background row fills when active.
  * **Left Accent Border (`accent-line`):** Clean card rows highlighted with a bold 4px vertical accent bar on the left edge when expanded.

### 20. Related Products

A dedicated CMS block and element for Product Detail Page templates. It automatically retrieves all cross-selling product groups configured on the active product and presents each cross-selling category under each other with its category title (`H2`) and a responsive, smooth product carousel (utilizing the identical sleek layout, infinite loop wrapping, navigation controls, and card structure as the Custom Product Carousel).

* **Block Name:** `related-products`
* **Element Name:** `related-products`

#### Configuration Options

##### Content Tab
* **Cross-selling category to display (`carouselIndex`):**
  * **All cross-selling groups (default):** Displays every active cross-selling group assigned to the product under each other, each with its own heading (`[category title (H2)]`) and carousel (`[product carousel]`).
  * **1st - 5th cross-selling group only:** Restricts the block to only render that single cross-selling category. If the active product does not have that category or has no products assigned to it, the element remains empty.

##### Settings Tab
* **Show Navigation Arrows (`navigationArrows`):** Display left/right scroll buttons.
* **Show Navigation Dots (`navigationDots`):** Display slide indicator dots below or inside the carousel.
* **Dots Position (`navigationDotsPosition`):** Choose between `Inside Slider` or `Outside Slider`.
* **Autoplay (`autoplay`):** Automatically cycle through product slides.
* **Autoplay Speed (`autoplaySpeed`):** Duration in milliseconds each slide remains visible (default `5000` ms).
* **Max Height (`maxHeight`):** Optional maximum height limit in pixels.

---

### 21. Single Product

Configure up to two custom badges using the badge text and color fields. Each badge independently supports the Primary, Secondary, or Tertiary pill palette from the theme design tokens, with Bootstrap fallbacks. Enable **Show dark text** independently for either badge to use its palette’s pill text token instead of the default light-text token. Empty or whitespace-only labels are hidden. Custom badges appear at the top right and remain visible when switching variants; standard product-state badges are retained.

Add **Single product** from the **Ultimate CMS Tools** category, or use its element in a column. Search by product name or product number. Select a parent product to use Shopware's initial variant, or select a specific variant.

Cards show the image, product name, product number, rating, variant options, and button in that order. Theme-provided descriptions and prices remain above the button.

- **Show variant properties:** Optional (off by default). Displays property dropdowns and updates the entire card in place when a variant changes. Shopware resolves available combinations and may adjust other property selections.
- **Theme integration:** Extends the standard listing card, retaining product-card classes, badges, wishlist, prices, and theme overrides. The card fills its column and has a larger responsive image area.
- **Cart:** Purchasable products can be added directly using Shopware's cart form at the minimum purchase quantity, independently of the listing buy-button setting. Stock and purchase rules remain enforced by Shopware.
- Theme-owned price/action wrappers are preserved; direct-purchase button overrides apply only to this CMS element.
- **Button behavior:** A selected parent product with hidden variant options shows Details. A specifically selected variant, a product without variants, or a card showing variant options offers Add to shopping cart when purchasable. Image/name links still open the product detail page.
- **Button styling:** Both Details and Add to shopping cart use the theme's primary button styling (`btn-primary`).
- **Animation:** Variant images fade and slide into place; disabled when the visitor requests reduced motion.
- Products unavailable in the current sales channel are omitted. Failed variant requests retain the previous product and display a retry message.

### 22. Alert Message

Add **Alert message** from the **Ultimate CMS Tools** block category, or select the alert element in an existing slot.

- **Message:** Rich text with bold, italic, and links. Formatting and links are sanitized in both the editor preview and storefront; scripts, event handlers, and unsafe link URLs are removed. Empty messages produce no alert. Links open in the same tab.
- **Message type:** Success, warning, error, or info (default).
- **Show icon:** Disabled by default. Adds a matching outlined-circle icon before the message: check for success, exclamation for warning, cross for error, and “i” for info. The icon follows the message type and text color automatically.
- Icons and close buttons are vertically centered alongside the message, including multiline messages.
- **Allow visitors to close the message:** Disabled by default. When enabled, a keyboard-accessible close button removes only that alert until the next page load.
- **Colors:** Uses `--ecw-mapped-color-alerts-{type}-{border|background|text}` from `style/variables-shopware-legacy.css`. Falls back to Bootstrap `--bs-{type}-border-subtle`, `--bs-{type}-bg-subtle`, and `--bs-{type}-text-emphasis`, then fixed colors. Error maps to Bootstrap danger. Editor previews share these styles.

### 23. Page Structure Grid Blocks

See [Grid migration and coexistence](docs/GRID-MIGRATION.md) for rollout instructions and [Grid audit notes](docs/GRID-AUDIT.md) for verification.

Enable **Grid builder → Enable new Grid builder** in the plugin configuration with **All sales channels** selected. This global setting defaults to off and controls new block picker choices. Saved grids continue to render and can still be edited when it is off. Reopen the editor after changing it.

The **Page Structure** block category provides 11 flexible Bootstrap-based grid arrangements:

1. **1 Column:** Full width (`uct-grid-12`)
2. **2 Columns (50% / 50%):** Equal halves (`uct-grid-md-6-6`)
3. **2 Columns (33% / 67%):** One-third and two-thirds (`uct-grid-md-4-8`)
4. **2 Columns (67% / 33%):** Two-thirds and one-third (`uct-grid-md-8-4`)
5. **2 Columns (25% / 75%):** Narrow left and wide right (`uct-grid-md-3-9`)
6. **2 Columns (75% / 25%):** Wide left and narrow right (`uct-grid-md-9-3`)
7. **3 Columns (Equal):** Three equal thirds (`uct-grid-md-4-4-4`)
8. **3 Columns (25% / 50% / 25%):** Narrow sides with prominent center (`uct-grid-md-3-6-3`)
9. **3 Columns (17% / 66% / 17%):** Slim sidebars and wide center content (`uct-grid-md-2-8-2`)
10. **4 Columns (Equal):** Four equal quarters (`uct-grid-md-3-3-3-3`)
11. **6 Columns (Equal):** Six equal columns (`uct-grid-md-2-2-2-2-2-2`)

#### Key Capabilities

- **Dedicated "Page Structure" Category:** Easily discovered in the CMS block sidebar instead of mixed under Text.
- **Multi-Element Stacking Per Column:** Within any column, click **+ Add element** to stack multiple CMS elements vertically. Move elements up/down or remove elements with quick-action buttons directly on the canvas.
- **Editor controls:** Stacked-element move/delete controls appear on the left; Column Settings uses the same 25px bottom padding as Visibility settings.
- **Safe backgrounds:** A CMS subscriber resolves distinct media IDs in one DAL search per CMS load, prepares validated column styles and excludes invalid IDs, private or missing media and stale URL fallbacks. Twig does not query media. Padding supports CSS units and functions such as calc() and var(); image URLs must be HTTP(S) or root-relative.
- **Shared layouts:** All 11 arrangements are defined in `src/Resources/app/shared/grid-layouts.json`. Registration, canvas proportions, column labels, previews, sidebar detection and storefront columns read that catalog.
- **Keyboard support:** Focus a canvas column and press Enter or Space to select it. Add, move and remove buttons support normal keyboard activation.
- **Independent builders:** New grids use `uct-grid-*` types and components; Sschreier keeps `grid-*`. Each owns its templates and normal theme inheritance. Both can coexist, including on one layout.
- **Individual Column Properties:** Select any grid block and open the **Column Settings** accordion in the sidebar to configure per-column styling:
  - **Inner padding:** e.g. `20px` or `1rem 1.5rem`.
  - **Background color:** Colorpicker for solid background tint.
  - **Background image:** Upload or select from media with automatic URL resolution.
  - **Background image mode:** Choose between `Cover`, `Contain`, or `Auto`.
  - **CSS class:** Add custom class names to specific columns.
- **Equal height for sliders (row setting):** At the top of **Column Settings**, switch on **Equal height for sliders** to show Common Sliders placed side by side at the same height and always complete, also when the images contain text:
  - Every column whose only element is a Common Slider gets a width that follows the shape of that slider's first image, so all those sliders end up exactly as tall. Other columns keep their configured width.
  - Applies from tablet width (768px): between 768 and 991px the tablet image decides, from 992px the desktop image (each falling back like the slider itself). On mobile the columns stack and each slider shows its own shape.
  - Inside such a row every slider keeps the shape of its first slide, so it no longer changes height between slides; later slides with another shape are shown whole (Contain) unless an image fit is chosen in the slider. The slider's Max Height is ignored there.
  - The configured column sizes (e.g. 9/3) become approximate: the images decide the balance. Intro/outro text or dots placed outside the slider add height to that column only.
- **Modern Vector Preview Illustrations:** Sleek SVG previews in the sidebar showcasing accurate column proportions and content layout structures.
- **Explicit migration:** Convert selected legacy or early UltimateCmsTools blocks using `uct:grid:migrate`. The command previews changes by default and changes only block types when applied. Content, slot IDs and configuration remain intact. Existing shared names are never automatically taken over.

## Section Settings Enhancements

The plugin extends Shopware's native CMS Section configuration sidebar (`sw-cms-section-config`) with intelligent layout options:

### "Show section for" (`uct_login_status`)

Choose **All visitors** (default), **Logged-in users**, or **Not logged-in users**. Guest checkout customers count as not logged in. This setting combines with the empty-content setting below.

### "Show only for customer group" (`uct_customer_group_id`)

Available only when **Logged-in users** is selected. Leave empty to allow every logged-in customer group. Switching to another login option clears the group restriction. Existing group-restricted sections default to logged-in visibility; existing unrestricted sections continue to show to all visitors.

The HTTP cache cookie varies by customer group and login status. Production-like cache verification remains required as described in [AUDIT.md](AUDIT.md).

### "Do not show when there is no content" (`uct_hide_empty`)
* **Location:** CMS Layout Editor &rarr; Section Settings (Sidebar) &rarr; Settings
* **Functionality:** When this switch is enabled on a section, the storefront dynamically evaluates whether any blocks or elements inside that section produced visible content. If all blocks within the section are empty (such as a Related Products block configured for the 2nd cross-selling category when the product only has 1 category), the entire `<div class="cms-section ...">` container is completely omitted from the HTML output. This eliminates unwanted vertical gaps, margins, or padding.

---

## Design Token Color System

The plugin incorporates a 3-tier design token color system referenced in [`style/variables-shopware-legacy.css`](style/variables-shopware-legacy.css) and documented in [`style/COLOR_SYSTEM.md`](style/COLOR_SYSTEM.md) and [`AGENTS.md`](AGENTS.md).

All CMS block and element stylesheets strictly consume mapped tokens (`--ecw-mapped-color-*`) with a built-in 3-tier fallback chain:
1. **Tier 1 (Primary):** `--ecw-mapped-color-*` (Custom theme design token variable)
2. **Tier 2 (Secondary Fallback):** `--bs-*` (Bootstrap 5 standard variable)
3. **Tier 3 (Tertiary Fallback):** Fixed hex/RGB color fallback

```scss
/* Example fallback structure */
background-color: var(--ecw-mapped-color-background-container, var(--bs-card-bg, #ffffff));
border-color: var(--ecw-mapped-color-border-base, var(--bs-border-color, #e2e8f0));
color: var(--ecw-mapped-color-text-normal, var(--bs-body-color, #333333));
```

This guarantees seamless visual integration within bespoke client themes while ensuring that blocks display reliably with standard styling on any default Shopware installation.

---

## Development and Compilation


If you modify administration components (Vue 3 / Vite) or storefront scripts/styles:

### Build Administration
```bash
./bin/build-administration.sh
```

### Build Storefront
```bash
./bin/build-storefront.sh
```

### Compile Theme & Clear Cache
```bash
bin/console theme:compile
bin/console cache:clear
```

## Source and Security Audit

See [AUDIT.md](AUDIT.md) for the plugin architecture, current security status, and a focused checklist for future changes. The custom-code element intentionally runs CSS/JavaScript and should be available only to trusted CMS editors. Customer-group section visibility requires the production-like cache release test documented in the audit; hidden sections are not a way to protect confidential content.

### Common Slider accessibility and images

Each slide has one **Shared image alt text** for all three responsive image variants. Blank values retain the media-alt/title fallback for existing layouts. Enable **Decorative image** to output `alt=""` explicitly. Use concise descriptions and meaningful button labels. Desktop, tablet and mobile variants should convey the same content.

Set a descriptive **Carousel accessible name** and choose a **Slide title heading level** matching the page outline (H1–H6 or P; existing layouts default to H3). New-tab links include a translated screen-reader notice. Arrow controls have 44px minimum targets and controls have visible focus indicators; verify theme colors and image overlays in the actual page.

The first slide renders without JavaScript. Responsive thumbnails and image dimensions reserve space, including dimensions on art-directed sources. The first image loads eagerly; subsequent images load lazily. Image fallbacks support any available variant, including tablet-only media.

Autoplay pauses on hover and when the document is hidden, and stops when keyboard focus enters the carousel. Reduced-motion preferences disable autoplay and transitions. Inactive slides are inert and hidden from assistive technology; indicators expose the current slide. There is deliberately no Pause/Play button: disable autoplay in configuration when a persistent user-operated pause control is required. These changes alone do not establish WCAG conformance for autoplaying content.

All carousel blocks, including Common Slider, use the shared indicator stylesheet (`src/Resources/app/storefront/src/scss/base/_carousel-shared.scss`): 10px dots, a 24px active pill, matching spacing and colors, keyboard focus styling and reduced-motion handling. Indicator styling must be changed centrally to maintain consistency. The Common Slider title background uses the theme container color at 82% opacity.

### Flexible Image and Text image links

In the Content tab, use **Image link (optional)** with Shopware's standard dynamic URL selector to link the image in any theme. Choose a URL, product, category, media, email or phone destination. Leave it blank to keep the image unlinked. Relative paths and supported safe URLs use the existing URL validator; unsafe destinations are not rendered as links. The always-visible **Open image link in a new tab** switch opens in the current tab when off, or a new tab when on (with secure rel attributes and an accessible notice). Set **Image link accessible label** to describe the destination, especially when the image alt text does not describe it. Blank labels fall back to the image alt text, caption, or translated “View image”. Captions remain outside the link.

### Reliable Button and Icon List icons

Button and Icon List share a bundled catalog of 122 regular/solid Meteor SVG icons (Shopware AG, MIT, version 5.10.0). The same SVG data drives their icon options, Shopping Experiences previews and storefront markup. No CDN, icon font or runtime Meteor installation is needed. Existing selected names are retained; legacy arrow/chart/shop/thumb-up names map to matching Meteor assets. Unknown saved names display a help icon rather than silently disappearing. “None” renders no icon.

Icons inherit their surrounding color and are decorative to assistive technology; button/list text supplies the accessible name. The existing Icon List **Custom CSS class** option remains available for compatibility, but requires your theme to supply that external icon font/CSS. Use bundled selections for reliable rendering.

The single source is `src/Resources/app/shared/icons/catalog.json`; attribution, the MIT license and maintenance notes are stored beside it. Add reviewed SVG assets centrally so both previews and storefronts receive the same icons.

### Translatable intro and outro

Open an Ultimate CMS Tools element's settings popup in Shopping Experiences. The **Intro / Outro** tab contains two WYSIWYG editors, separate from the content and settings tabs. Elements without existing tabs now have **Content** and **Intro / Outro** tabs. Existing specialised tabs, such as the Image Text Quartet row tabs, remain available.

Both fields use translated CMS slot configuration, like other element content. Switch the layout editor language to enter a translation. Shopware's normal language inheritance applies until a translation is saved. No intro/outro fields are stored on the block or shown in the block sidebar.

In the storefront, sanitized intro text appears before the element content and outro text after it. Empty text, including empty editor paragraphs, adds no markup or spacing. Existing elements without these fields retain their output.

Configure **Distance between intro/outro and content (px)** in the plugin settings to use consistent spacing throughout the webshop. The default is **24 px**, with a range of **0–1000 px**; zero removes the gap. Sales-channel configuration overrides follow Shopware's standard behavior.

The Shopping Experiences layout preview also shows **Intro → Element → Outro**, updating as the translated text changes. Preview spacing uses the global plugin configuration (24 px if unset); storefront pages use the configured value for their sales channel. Empty editors add no preview markup or gap. After entering text, close the popup with **Done** and save the layout to publish it on pages using that layout.

### Shared category and manufacturer card themes

Subcategory Carousel, Subcategory Grid, Manufacturer Carousel and Manufacturer Grid share Classic, Badge, Basic, Playful and Modern themes. Choose the same theme to keep a page consistent. Existing elements default to Classic. Badge always shows names and hides images/descriptions; descriptions are available in Classic and Basic. Manufacturer logos remain contained.

Shared card styling lives in `src/Resources/app/storefront/src/scss/base/_directory-card.scss`, variants in `element/subcategory-themes.scss`, and editor options in `src/Resources/app/administration/src/module/sw-cms/shared/directory-themes.js`. Element styles own layout and media treatment only. Existing translated theme keys remain compatible.

### Tile description length

Subcategory Carousel, Subcategory Grid, Custom Carousel, Manufacturer Carousel and Manufacturer Grid offer a **Description lines** setting from 1 to 20, defaulting to **3**, including existing layouts without a saved value. Numeric counts give precise control compared with short/medium/large presets. Full plain-text descriptions are visually clamped with an ellipsis, without an 80-character cutoff. Short or empty descriptions reserve the same space, carousel cards stretch equally, and grid rows have equal heights. Directory descriptions remain available in Classic and Basic themes when enabled; other directory themes retain their presentation.

### Image proportions and sharpness

Image frames stay consistent across tiles while the image content retains its original proportions. Photos use proportional `cover` cropping in tile/hero designs; manufacturer logos use `contain` so the complete logo remains visible. Content images retain their natural proportions with contained rendering under height constraints.

Image quality is selected automatically from the theme and actual displayed frame, including device pixel density, source aspect ratio, and hover scaling. Shopware's `sw_thumbnails` rendering remains in use, with a scoped extension that removes unsuitable thumbnail candidates and includes the original at its actual pixel width. Small originals remain visible, but cannot gain detail through thumbnail selection. Use larger originals or SVG manufacturer logos when sharpness is insufficient. No media folder settings or uploaded files are modified.

See [Image rendering audit](IMAGE_AUDIT.md) for the element inventory, theme minimums and verification details.

### Accordion icons and shared themes

FAQ Harmonica and Harmonica List support uploading an icon, selecting from the shared icon catalog, a theme-provided CSS icon class, or no icon. Existing saved icons remain supported. Removing an upload clears the icon fallback. Both elements use `_accordion-shared.scss` as the single definition for all five storefront themes.

## Sales-channel Custom CSS + JS

Open **Content → Custom CSS + JS**. Load a storefront channel, edit CSS and JavaScript in the syntax-highlighted editors, select target channels, and click **Save + compile**. This replaces both fields for every selected channel and compiles their assigned themes. Empty fields remove the corresponding asset. Channels retain independent code even when sharing a theme.

Content-hashed external assets use Shopware’s public filesystem. CSS loads after theme styles: equal-specificity rules win, while inline styles, higher specificity and important declarations follow normal cascade rules. JavaScript loads with defer after theme scripts. Use plain CSS and classic JavaScript without HTML tags; SCSS and module imports are not compiled. Old hashed assets remain available to cached pages. Access is restricted to users with Shopware’s Administrator flag enabled, because JavaScript runs for storefront visitors. Delegated theme/configuration permissions, a role merely named Administrator, and API integrations do not grant access. This restriction is enforced for the screen, its API endpoints, and custom-code writes through the generic system configuration and DAL APIs. Fields are limited to 1 MB each, with up to 100 target channels.

The generated files can be lost when a deployment replaces `public/` (it is not a shared directory by default). The plugin then rewrites them from the stored code automatically: on every theme compile, plugin update or activation, Shopware update, and on the first storefront request after a cache clear. No theme compile is needed. To restore them explicitly, for example as a deployment step, run:

```sh
bin/console uct:custom-assets:restore
```

Alternatively add `public/uct-custom-assets` to your deployment's shared directories.
