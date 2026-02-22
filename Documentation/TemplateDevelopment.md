# Template-Entwicklung

Anleitung zur Erstellung und Anpassung von Templates für den EWS Template Hub.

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
│   │   ├── Main.html                      # Hauptnavigation
│   │   └── Breadcrumb.html                # Breadcrumb-Trail
│   └── Footer/
│       └── Main.html                      # Footer
├── Templates/
│   ├── Default.html                       # 1-Spalten-Template
│   ├── TwoColumn.html                     # 2-Spalten-Template
│   ├── SidebarLeft.html                   # Sidebar links
│   ├── SidebarRight.html                  # Sidebar rechts
│   └── Error/
│       ├── 404.html                       # Fehlerseite
│       └── 500.html                       # Serverfehler
└── Assets/
    └── Images/
        └── preview.svg                    # Vorschaubild
```

Öffentliche Assets (CSS, JS, Fonts) liegen in `Resources/Public/Library/<template-key>/`:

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
        "css": ["Css/style.css"],
        "js": ["Js/main.js"]
    }
}
```

- **key**: Muss dem Verzeichnisnamen entsprechen. Erlaubt: `a-z`, `0-9`, `-`, `_`.
- **preview**: Pfad relativ zu `Resources/Public/`.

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

Das `templateName` wird per `CASE` aus dem gewählten BackendLayout abgeleitet. Der Key-Wert ist `pagets__<backend_layout_key>`. Beispiel: BackendLayout `sidebar_right` wird zu `pagets__sidebar_right` und mappt auf Template `SidebarRight.html`.

### Content-Variablen

| Variable | colPos | Verwendung |
|----------|--------|------------|
| `content` | 0 | Hauptinhalt |
| `contentSidebar` | 1 | Rechte Sidebar / Zweite Spalte |
| `contentLeft` | 2 | Linke Sidebar |

## BackendLayout-Naming

Alle Templates teilen die gleichen BackendLayout-Keys:
- `default` - 1 Spalte
- `two_column` - 2 gleichmäßige Spalten
- `sidebar_left` - Sidebar links (colPos 2) + Inhalt (colPos 0)
- `sidebar_right` - Inhalt (colPos 0) + Sidebar rechts (colPos 1)

## Content-Element-Styling

### CSS-only-Ansatz (empfohlen)

TYPO3 fluid_styled_content rendert CEs mit vorhersagbaren CSS-Klassen. Templates stylen diese per CSS, ohne Fluid-Templates zu überschreiben:

- `.frame` - Container für jedes CE
- `.frame-type-text`, `.frame-type-image`, etc. - Typ-spezifisch
- `.frame-space-before-small`, `.frame-space-after-large` - Abstände
- `.frame-background-primary`, `.frame-background-secondary` - Hintergründe
- `.ce-gallery`, `.ce-table`, `.ce-uploads` - Spezifische Elemente

Die `content-elements.css` muss alle 25 CE-Typen abdecken:
- 12 Core-Typen: text, header, image, textpic, textmedia, bullets, table, uploads, div, html, shortcut, list
- 12 Menü-Typen: menu_pages, menu_subpages, menu_section, menu_section_pages, menu_abstract, menu_categorized_content, menu_categorized_pages, menu_recently_updated, menu_related_pages, menu_sitemap, menu_sitemap_pages
- 1 Generisch: generic

### Fluid-Override-Ansatz (optional)

Für tiefgreifendere Anpassungen kann `lib.contentElement.templateRootPaths` überschrieben werden:

```typoscript
lib.contentElement.templateRootPaths.20 = EXT:ews_template_hub/Resources/Private/Library/<key>/Templates/ContentElements/
```

## Asset-Management

### GDPR-Compliance

Alle Framework-Dateien müssen lokal ausgeliefert werden. Keine CDN-Links in Templates erlaubt.

### Bootstrap-Template

Bootstrap CSS/JS wird von jsdelivr heruntergeladen und in `Resources/Public/Library/<key>/` abgelegt:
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

Die `input.css` enthält:
```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

Nach jeder Änderung an HTML-Templates muss der Build-Prozess erneut ausgeführt werden.

## Neues Template erstellen

1. Verzeichnis `Resources/Private/Library/<key>/` anlegen
2. `template.json` mit Metadaten erstellen
3. `Configuration/setup.typoscript` mit vollständigem PAGE-Objekt
4. `Configuration/constants.typoscript` für anpassbare Werte
5. `Configuration/PageTS/BackendLayouts.tsconfig` mit 4 Standard-Layouts
6. `Layouts/Default.html` als Fluid-Layout
7. Navigation- und Footer-Partials erstellen
8. 4 Page-Templates (Default, TwoColumn, SidebarLeft, SidebarRight)
9. CSS/JS-Assets in `Resources/Public/Library/<key>/`
10. `content-elements.css` für alle 25 CE-Typen
11. Template im Backend aktivieren und testen
