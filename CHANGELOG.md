# Changelog

All notable changes to the EWS Template Hub extension will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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
