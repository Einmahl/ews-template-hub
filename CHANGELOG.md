# Changelog

All notable changes to the EWS Template Hub extension will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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
