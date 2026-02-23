# Changelog

All notable changes to the EWS Template Hub extension will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.6.0] - 2026-02-22

### Added
- Comprehensive PHPUnit 11 test suite (404 tests, 832 assertions)
  - ContentElementTest: 180 tests validating all 18 CEs (TypoScript, Fluid, IRRE, SQL, TCA)
  - TcaComplianceTest: 108 tests for TYPO3 v13 TCA standards
  - TemplateStructureTest: 48 tests for template file structure and consistency
  - TemplateServiceTest: 24 tests for service logic (discovery, ZIP, path traversal)
  - ExtensionConfigTest: 44 tests for ext_emconf, composer.json, Services.yaml
- Asset auto-publishing in `TemplateService::installFromZip()`
  - New `publishAssets()` method copies CSS/JS from Private/Assets/ to Public/Library/
  - New `copyDirectory()` helper for recursive directory copying
  - Missing framework files (bootstrap.min.css etc.) auto-copied from base template
  - Font directories auto-copied from base template
- TODO.md roadmap with prioritized task list

### Fixed
- Google Fonts URL generation in Template Designer: `extractPrimaryFont()` now extracts
  only the font name from CSS font-family stacks instead of encoding the entire value
- `useFontLoader.ts`: spaces in font names now encoded as `+` instead of `%20`
- composer.json: replaced non-standard "company" author field with "homepage"

## [0.5.0] - 2026-02-22

### Added
- 8 Tier-2 Content Elements completing the full CE library (18 CEs total)
  - Timeline: Vertical timeline with alternating left/right items, date badges, images, connecting line
  - Pricing Table: Card-based pricing columns with featured/recommended badge, price display, features list, CTA buttons
  - Team Members: Grid of member cards with photo, name, role, bio, and profile link
  - Counter/Stats: Animated count-up numbers with IntersectionObserver trigger, prefix/suffix support (Alpine.js)
  - Logo Cloud: Responsive logo grid, grayscale-to-color hover effect, optional links
  - Text + Icon: Large icon/image + text with 4 layout variants (left/right/top/center)
  - Contact Box: Contact card with SVG icons for phone/email/address, 3 style variants (card/inline/sidebar)
  - Newsletter Signup: Email form shell with 3 styles (inline/stacked/minimal), configurable action URL
- Database tables for IRRE child records (timeline_item, pricing_item, team_item, counter_item, logo_item)
- `ewsCounter` Alpine.js component with scroll-triggered animation
- Extended content-elements.css (+1,190 lines) with responsive layouts, dark frame overrides, print styles
- Extended locallang_ce.xlf with labels for all new CEs

## [0.4.0] - 2026-02-22

### Added
- 6 additional Custom Content Elements (Carousel, Icon Group, CTA, Testimonials, Quote, Social Links)
  - Carousel/Slider: Alpine.js `ewsCarousel()`, auto-play with configurable interval, prev/next navigation, dot indicators, keyboard navigation, pause on hover, x-transition animations
  - Icon Group: Responsive grid layout, icon placeholder with `data-icon` attribute, customizable columns
  - Call to Action: 3 style variants (standard/highlight/banner), dual-button support, gradient background option
  - Testimonials: IRRE-based items with avatar image, blockquote cards, responsive grid
  - Quote: Semantic `<figure>`/`<blockquote>`/`<figcaption>` structure, 3 styles (default/bordered/highlighted), citation support
  - Social Links: 10 platform SVG icons (Facebook, Twitter/X, Instagram, LinkedIn, YouTube, TikTok, GitHub, Xing, Pinterest, WhatsApp), 3 display modes (icons-only/with-text/buttons)
- Database tables for IRRE child records (carousel_item, icon_item, testimonial_item, social_item)
- Platform-specific hover colors for social links
- Extended content-elements.css and content-elements.js for all new elements
- Extended locallang_ce.xlf with labels for all new CEs

## [0.3.0] - 2026-02-22

### Added
- 4 Custom Content Elements (Accordion, Tabs, Hero Section, Card Group)
  - Accordion: IRRE-based items, Alpine.js toggle, ARIA attributes, smooth transitions
  - Tabs: IRRE-based items, Alpine.js tab switching, ARIA roles (tablist, tab, tabpanel)
  - Hero Section: 3 styles (color/gradient/image), 3 heights, 3 alignments, overlay, CTA button
  - Card Group: IRRE-based cards with image, configurable columns (2/3/4), responsive CSS grid
- Frame/Wrapper system for all Content Elements
  - Background variants (none/light/dark/primary/accent)
  - Width variants (container/full-width)
  - Spacing variants (none/small/medium/large)
- Alpine.js integration (local bundle, 44KB) for interactive components
- Framework-agnostic content-elements.css using `--ews-*` CSS custom properties
- Database tables for IRRE child records (accordion_item, tab_item, card_item)
- TCA registration with CType group "EWS Template Hub" in New Content Element wizard
- XLF language file (locallang_ce.xlf) with 55 translation units
- Print styles (expand all collapsed content, remove decorative backgrounds)
- Dark frame overrides for cards, accordions, and tabs

## [0.2.0] - 2026-02-22

### Added
- Extended CSS Custom Properties system (`--ews-*`) for both templates
  - 9 color variables (primary, primaryLight, primaryDark, accent, accentHover, bgBody, bgFooter, textBody, textNav)
  - Typography variables (fontFamily, fontHeading, fontSize, lineHeight)
  - Layout variables (navHeight, containerMax, sectionPadding, radius)
  - Logo variable (logoMaxHeight)
- 5 Navigation variants per template (Standard, Sticky, Transparent, Centered, Hamburger)
- 4 Footer variants per template (ThreeColumn, TwoColumn, Minimal, Centered)
- Logo support with fallback to text brand
- Dynamic Fluid partial selection via TypoScript settings
- TypoScript Constants for navigation.style, footer.layout, logoFile

### Changed
- Tailwind template: standardized CSS variable naming from `--ews-brand`/`--ews-dark` to `--ews-primary`/`--ews-bg-footer`
- Default.html layouts now use dynamic partial names instead of hardcoded partials
- Extension state changed from `alpha` to `beta`

## [0.1.0] - 2026-02-21

### Added
- Initial release
- Backend module for template management (list, activate, upload)
- TemplateService with installFromZip() for ZIP-based template installation
- Bootstrap Business template (v1.0.0)
- Tailwind Starter template (v1.0.0)
- 4 Backend Layouts (Default, Two Column, Sidebar Left, Sidebar Right)
- Content element CSS for all 25 TYPO3 v13 CE types
- Dynamic TypoScript loading per active template
