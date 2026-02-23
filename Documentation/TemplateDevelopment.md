# Template-Entwicklung

Anleitung zur Erstellung und Anpassung von Templates fuer den EWS Template Hub.

## Template-Verzeichnisstruktur

Jedes Template liegt in `Resources/Private/Library/<template-key>/`:

```
<template-key>/
├── template.json                          # Template-Metadaten
├── Configuration/
│   ├── setup.typoscript                   # TypoScript PAGE-Objekt
│   ├── constants.typoscript               # Anpassbare Konstanten
│   └── PageTS/
│       └── BackendLayouts.tsconfig        # Backend-Layout-Definitionen
├── Layouts/
│   └── Default.html                       # Fluid-Layout (HTML-Shell)
├── Partials/
│   ├── Navigation/
│   │   ├── Standard.html                  # Standard-Navigation
│   │   ├── Sticky.html                    # Sticky-Navigation
│   │   ├── Transparent.html               # Transparente Navigation
│   │   ├── Centered.html                  # Zentrierte Navigation
│   │   ├── Hamburger.html                 # Hamburger-Navigation
│   │   └── Breadcrumb.html                # Breadcrumb-Trail
│   └── Footer/
│       ├── ThreeColumn.html               # 3-Spalten-Footer
│       ├── TwoColumn.html                 # 2-Spalten-Footer
│       ├── Minimal.html                   # Minimaler Footer
│       └── Centered.html                  # Zentrierter Footer
├── Templates/
│   ├── Default.html                       # 1-Spalten-Template
│   ├── TwoColumn.html                     # 2-Spalten-Template
│   ├── SidebarLeft.html                   # Sidebar links
│   ├── SidebarRight.html                  # Sidebar rechts
│   └── Error/
│       ├── 404.html                       # Fehlerseite
│       └── 500.html                       # Serverfehler
└── Assets/
    ├── Css/
    │   └── style.css                      # Eigene Styles (wird publiziert)
    ├── Js/
    │   └── main.js                        # Eigenes JavaScript
    └── Images/
        └── preview.svg                    # Vorschaubild
```

Oeffentliche Assets (CSS, JS, Fonts) liegen in `Resources/Public/Library/<template-key>/`:

```
<template-key>/
├── Css/
│   ├── <framework>.min.css               # Framework-CSS
│   ├── style.css                          # Custom Styles
│   └── content-elements.css              # TYPO3 CE-Styling
├── Js/
│   └── <framework>.min.js                # Framework-JS
└── preview.svg                            # Vorschau (Backend)
```

### Asset-Publishing

Beim ZIP-Import ueber `TemplateService::installFromZip()` werden Assets automatisch publiziert:

1. `Assets/Css/*` wird nach `Resources/Public/Library/<key>/Css/` kopiert
2. `Assets/Js/*` wird nach `Resources/Public/Library/<key>/Js/` kopiert
3. Fehlende Framework-Dateien (z.B. `bootstrap.min.css`) werden vom Basis-Template kopiert
4. Font-Verzeichnisse werden vom Basis-Template uebernommen

Manuelle Installation: Assets muessen selbst nach `Resources/Public/Library/<key>/` kopiert werden.

## template.json Schema

```json
{
    "key": "my-template",
    "name": "Mein Template",
    "description": "Beschreibung des Templates.",
    "version": "1.0.0",
    "author": "Name",
    "framework": "bootstrap5|tailwind|custom",
    "preview": "Library/my-template/preview.svg",
    "tags": ["tag1", "tag2"],
    "features": [
        "dynamic-navigation",
        "breadcrumbs",
        "4-backend-layouts",
        "content-element-styling"
    ],
    "assets": {
        "css": ["Css/bootstrap.min.css", "Css/bootstrap-icons.min.css", "Css/style.css"],
        "js": ["Js/bootstrap.bundle.min.js"]
    }
}
```

- **key**: Muss dem Verzeichnisnamen entsprechen. Erlaubt: `a-z`, `0-9`, `-`, `_`.
- **framework**: Bestimmt welches Basis-Template fuer fehlende Assets verwendet wird (`bootstrap5` → `bootstrap-business`, `tailwind` → `tailwind-starter`).
- **assets**: Dateien relativ zu `Resources/Public/Library/<key>/`. Werden bei ZIP-Import automatisch geprueft und ggf. vom Basis-Template kopiert.
- **preview**: Pfad relativ zu `Resources/Public/`.

## CSS Custom Properties

Alle Templates muessen die `--ews-*` CSS-Variablen in `:root` definieren:

```css
:root {
    /* Pflicht-Variablen */
    --ews-primary: #1a365d;
    --ews-primary-light: #2d4a7a;
    --ews-primary-dark: #0f2440;
    --ews-accent: #e53e3e;
    --ews-accent-hover: #c53030;
    --ews-bg-body: #ffffff;
    --ews-bg-footer: #1a365d;
    --ews-text-body: #1a202c;
    --ews-text-nav: #ffffff;
    --ews-font-family: 'Open Sans', system-ui, sans-serif;
    --ews-font-heading: 'Montserrat', system-ui, sans-serif;
    --ews-font-size-base: 1rem;
    --ews-line-height: 1.6;
    --ews-nav-height: 72px;
    --ews-container-max: 1200px;
    --ews-section-padding: 4rem;
    --ews-radius: 0.5rem;
    --ews-radius-lg: 1rem;
    --ews-logo-max-height: 48px;
}
```

Die 18 Custom Content Elements verwenden ausschliesslich diese Variablen und sind dadurch framework-agnostisch.

## TypoScript-Konventionen

### setup.typoscript

Jedes Template definiert ein eigenes `page = PAGE`-Objekt:

```typoscript
page = PAGE
page {
    typeNum = 0
    meta { ... }
    includeCSS { ... }
    includeJSFooter { ... }
    10 = FLUIDTEMPLATE
    10 {
        templateName = TEXT
        templateName.stdWrap.cObject = CASE
        templateName.stdWrap.cObject {
            key.data = pagelayout
            default = TEXT
            default.value = Default
            pagets__<layout_name> = TEXT
            pagets__<layout_name>.value = TemplateName
        }
        templateRootPaths.10 = EXT:ews_template_hub/Resources/Private/Library/<key>/Templates/
        layoutRootPaths.10 = EXT:ews_template_hub/Resources/Private/Library/<key>/Layouts/
        partialRootPaths.10 = EXT:ews_template_hub/Resources/Private/Library/<key>/Partials/
        dataProcessing { ... }
        variables {
            content < styles.content.get
            contentSidebar < styles.content.get
            contentSidebar.select.where = {#colPos}=1
            contentLeft < styles.content.get
            contentLeft.select.where = {#colPos}=2
        }
    }
    config { ... }
}
```

### BackendLayout-Mapping

Das `templateName` wird per `CASE` aus dem gewaehlten BackendLayout abgeleitet. Der Key-Wert ist `pagets__<backend_layout_key>`. Beispiel: BackendLayout `sidebar_right` wird zu `pagets__sidebar_right` und mappt auf Template `SidebarRight.html`.

### Content-Variablen

| Variable | colPos | Verwendung |
|----------|--------|------------|
| `content` | 0 | Hauptinhalt |
| `contentSidebar` | 1 | Rechte Sidebar / Zweite Spalte |
| `contentLeft` | 2 | Linke Sidebar |

## BackendLayout-Naming

Alle Templates teilen die gleichen BackendLayout-Keys:
- `default` - 1 Spalte
- `two_column` - 2 gleichmaessige Spalten
- `sidebar_left` - Sidebar links (colPos 2) + Inhalt (colPos 0)
- `sidebar_right` - Inhalt (colPos 0) + Sidebar rechts (colPos 1)

## Content Elements

### Architektur

Die 18 Custom CEs sind extension-level (nicht pro Template):
- **Fluid-Templates**: `Resources/Private/ContentElements/Templates/<Name>.html`
- **Layout**: `Resources/Private/ContentElements/Layouts/Default.html`
- **Partials**: `Resources/Private/ContentElements/Partials/Frame.html`
- **TypoScript**: `Configuration/ContentElements/<Name>.typoscript`
- **CSS**: `Resources/Public/Css/content-elements.css` (framework-agnostisch)
- **JavaScript**: `Resources/Public/JavaScript/content-elements.js` + `alpine.min.js`

### Naming

- **CType**: `ewstemplates_<name>` (z.B. `ewstemplates_accordion`)
- **IRRE-Table**: `tx_ewstemplatehub_<name>_item` (singular)
- **IRRE-Field**: `tx_ewstemplatehub_<name>_items` (plural, auf tt_content)
- **CSS-Klasse**: `.ews-<name>`, `.ews-<name>__<element>`, `.ews-<name>--<modifier>` (BEM)
- **CType-Gruppe**: `ews` (registriert via `addTcaSelectItemGroup`)

### Frame-System (ewsFrame)

Jedes CE verwendet die `ewsFrame`-Palette mit 3 Feldern:
- `tx_ewstemplatehub_frame_bg`: Hintergrundfarbe (none/light/dark/primary/accent)
- `tx_ewstemplatehub_frame_width`: Breite (container/full)
- `tx_ewstemplatehub_frame_spacing`: Abstand (none/sm/md/lg)

Die `Frame.html` Partial wrappt jeden CE mit den entsprechenden CSS-Klassen.

### TCA-Standards (TYPO3 v13)

- Select-Items verwenden assoziatives Format: `['label' => '...', 'value' => '...']`
- IRRE-Tabellen: `hideTable => true`, `security.ignorePageTypeRestriction => true`
- Foreign-Field: immer `tt_content_uid`
- Labels: immer `LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:...`

## Content-Element-Styling

### CSS-only-Ansatz (empfohlen)

TYPO3 fluid_styled_content rendert CEs mit vorhersagbaren CSS-Klassen. Templates stylen diese per CSS, ohne Fluid-Templates zu ueberschreiben:

- `.frame` - Container fuer jedes CE
- `.frame-type-text`, `.frame-type-image`, etc. - Typ-spezifisch
- `.frame-space-before-small`, `.frame-space-after-large` - Abstaende
- `.frame-background-primary`, `.frame-background-secondary` - Hintergruende
- `.ce-gallery`, `.ce-table`, `.ce-uploads` - Spezifische Elemente

Die `content-elements.css` muss alle 25 CE-Typen abdecken:
- 12 Core-Typen: text, header, image, textpic, textmedia, bullets, table, uploads, div, html, shortcut, list
- 12 Menue-Typen: menu_pages, menu_subpages, menu_section, menu_section_pages, menu_abstract, menu_categorized_content, menu_categorized_pages, menu_recently_updated, menu_related_pages, menu_sitemap, menu_sitemap_pages
- 1 Generisch: generic

### Fluid-Override-Ansatz (optional)

Fuer tiefgreifendere Anpassungen kann `lib.contentElement.templateRootPaths` ueberschrieben werden:

```typoscript
lib.contentElement.templateRootPaths.20 = EXT:ews_template_hub/Resources/Private/Library/<key>/Templates/ContentElements/
```

## Asset-Management

### GDPR-Compliance

Alle Framework-Dateien muessen lokal ausgeliefert werden. Keine CDN-Links in Templates erlaubt.

### Bootstrap-Template

Bootstrap CSS/JS wird lokal in `Resources/Public/Library/<key>/` abgelegt:
- `Css/bootstrap.min.css`
- `Css/bootstrap-icons.min.css` + `Css/fonts/` (woff2, woff)
- `Js/bootstrap.bundle.min.js`

### Tailwind-Template

Tailwind CSS wird mit dem CLI generiert:

```bash
npx tailwindcss@3 \
  --input input.css \
  --output Resources/Public/Library/tailwind-starter/Css/tailwind.css \
  --content "Resources/Private/Library/tailwind-starter/**/*.html" \
  --minify
```

Nach jeder Aenderung an HTML-Templates muss der Build-Prozess erneut ausgefuehrt werden.

### Google Fonts

Fonts werden per `@import url()` in `style.css` eingebunden. URL-Format:
```css
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');
```

Nur den Font-Namen verwenden, **nicht** die gesamte `font-family`-Deklaration. Leerzeichen werden mit `+` kodiert.

## Neues Template erstellen

### Manuell

1. Verzeichnis `Resources/Private/Library/<key>/` anlegen
2. `template.json` mit Metadaten erstellen (key muss Verzeichnisname entsprechen)
3. `Configuration/setup.typoscript` mit vollstaendigem PAGE-Objekt
4. `Configuration/constants.typoscript` fuer anpassbare Werte
5. `Configuration/PageTS/BackendLayouts.tsconfig` mit 4 Standard-Layouts
6. `Layouts/Default.html` als Fluid-Layout
7. 5 Navigation-Partials und mindestens 1 Footer-Partial
8. 4 Page-Templates (Default, TwoColumn, SidebarLeft, SidebarRight)
9. Error-Templates (404.html, 500.html)
10. CSS/JS-Assets in `Resources/Public/Library/<key>/`
11. `style.css` mit allen `--ews-*` CSS-Variablen in `:root`
12. Template im Backend aktivieren und testen

### Mit dem Template Designer

1. EWS Template Designer starten (`npm run dev` im `ews-template-designer/`)
2. Framework waehlen (Bootstrap 5 oder Tailwind CSS)
3. Alle Einstellungen konfigurieren (Farben, Fonts, Layout, Navigation, Footer, Hero)
4. ZIP exportieren
5. ZIP im TYPO3 Backend hochladen
6. Assets werden automatisch publiziert

## Tests ausfuehren

```bash
cd packages/ews_template_hub
composer install
./vendor/bin/phpunit
```

Die Test-Suite (404 Tests) validiert:
- **ContentElementTest**: Alle 18 CEs haben TypoScript, Fluid-Templates, IRRE-Konsistenz
- **TcaComplianceTest**: TCA-Dateien folgen TYPO3 v13 Standards
- **TemplateStructureTest**: Jedes installierte Template hat korrekte Verzeichnisstruktur
- **ExtensionConfigTest**: ext_emconf, composer.json, Services.yaml sind valide
- **TemplateServiceTest**: ZIP-Import, Discovery, Pfad-Traversal-Schutz

Nach Aenderungen an CEs, TCA oder Templates immer Tests ausfuehren um Konsistenz sicherzustellen.
