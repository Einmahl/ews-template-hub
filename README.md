# EWS Template Hub

TYPO3 v13 Extension zur Verwaltung und Aktivierung von Site-Templates. Vergleichbar mit WordPress Themes - Templates koennen im Backend aktiviert, hochgeladen und gewechselt werden.

## Features

- Backend-Modul zur Template-Verwaltung (Aktivieren, Hochladen, Vorschau)
- Dynamisches Laden des aktiven Template-TypoScripts
- 4 BackendLayouts pro Template (1-Spalte, 2-Spalten, Sidebar links/rechts)
- Dynamische Navigation aus dem TYPO3-Seitenbaum (2 Ebenen + Dropdowns)
- 5 Navigations-Varianten (Standard, Sticky, Transparent, Centered, Hamburger)
- 4 Footer-Varianten (ThreeColumn, TwoColumn, Minimal, Centered)
- 18 Custom Content Elements mit Alpine.js-Interaktivitaet
- CSS Custom Properties (`--ews-*`) fuer durchgaengiges Theming
- Automatisches Asset-Publishing bei ZIP-Import (Private → Public)
- DSGVO-konform: Alle Assets lokal, keine CDN-Abhaengigkeiten
- Barrierefreiheit: Skip-to-content, ARIA-Labels, Fokus-Styles
- Fehlerseiten (404, 500) pro Template
- 404 Unit Tests mit PHPUnit 11

## Content Elements

18 Custom Content Elements, framework-agnostisch mit `--ews-*` CSS-Variablen:

| Element | Typ | IRRE |
|---------|-----|------|
| Accordion | Aufklappbare Panels | Items |
| Tabs | Tab-Navigation | Items |
| Hero Section | Header-Bereich mit 3 Stilen | - |
| Card Group | Karten-Grid mit Bildern | Items |
| Carousel | Slider mit Alpine.js | Items |
| Icon Group | Icon-Raster | Items |
| Call to Action | CTA-Banner | - |
| Testimonials | Kundenstimmen | Items |
| Quote | Zitat mit Quellenangabe | - |
| Social Links | 10 Plattform-Icons | Items |
| Timeline | Zeitstrahl | Items |
| Pricing Table | Preistabellen | Items |
| Team Members | Team-Raster mit Fotos | Items |
| Counter/Stats | Animierte Zaehler | Items |
| Logo Cloud | Logo-Raster mit Hover | Items |
| Text + Icon | Icon-Text-Kombination | - |
| Contact Box | Kontaktdaten mit Icons | - |
| Newsletter Signup | E-Mail-Formular | - |

Alle CEs nutzen das `ewsFrame`-System fuer Hintergrund, Breite und Abstaende.

## Enthaltene Templates

### Bootstrap Business
Professionelles Business-Template basierend auf Bootstrap 5.3. Ideal fuer Unternehmenswebsites mit Navigation-Dropdowns, Feature-Cards und modernem Footer.

### Tailwind Starter
Minimalistisches, modernes Template mit Tailwind CSS. Hamburger-Menue auf Mobile, Clean Design. Perfekter Startpunkt fuer individuelle Projekte.

### Designer-Templates
Mit dem EWS Template Designer (separates Nuxt 3 Tool) koennen weitere Templates visuell erstellt und per ZIP importiert werden.

## Installation

```bash
composer require ews/ews-template-hub
```

## Verwendung

1. Extension installieren und aktivieren
2. Im Backend zu **EWS Template Hub** navigieren
3. Template auswaehlen und **Aktivieren** klicken
4. Frontend zeigt das gewaehlte Template

## Template Designer

Der EWS Template Designer ist ein separates Nuxt 3 SPA zum visuellen Erstellen von Templates:

- Farben, Typografie, Layout per GUI konfigurieren
- Live-Preview im iframe
- ZIP-Export fuer direkten Import in die Extension
- Bootstrap 5 und Tailwind CSS unterstuetzt

Siehe [ews-template-designer/](../../ews-template-designer/) fuer Setup und Dokumentation.

## Tests

```bash
cd packages/ews_template_hub
composer install
./vendor/bin/phpunit
```

404 Tests validieren:
- Alle 18 Content Elements (TypoScript, Fluid, IRRE, TCA, SQL)
- Template-Strukturen (template.json, Verzeichnisse, Assets, CSS-Variablen)
- TCA TYPO3 v13 Compliance (Select-Format, IRRE-Konfiguration, Locallang)
- Extension-Konfiguration (ext_emconf, composer.json, Services.yaml)
- TemplateService-Logik (Discovery, ZIP-Import, Pfad-Traversal-Schutz)

## Dokumentation

- [Benutzerhandbuch](Documentation/UserGuide.md)
- [Template-Entwicklung](Documentation/TemplateDevelopment.md)
- [Changelog](CHANGELOG.md)
- [Roadmap](TODO.md)

## Anforderungen

- TYPO3 v13
- PHP 8.2+
- `fluid_styled_content` System-Extension
