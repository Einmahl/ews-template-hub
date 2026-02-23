# Benutzerhandbuch

## Template aktivieren

1. Im TYPO3-Backend zum Modul **EWS Template Hub** navigieren
2. Aus der Liste der verfuegbaren Templates das gewuenschte auswaehlen
3. Auf **Aktivieren** klicken
4. Die Caches werden automatisch geleert - das Template ist sofort im Frontend aktiv

## BackendLayouts verwenden

Nach Aktivierung eines Templates stehen 4 BackendLayouts zur Verfuegung:

| Layout | Beschreibung | Spalten |
|--------|-------------|---------|
| Standard (1 Spalte) | Volle Breite | Inhalt |
| Zwei Spalten | Gleichmaessig aufgeteilt | Inhalt links + Inhalt rechts |
| Sidebar links | Schmale Sidebar links | Sidebar + Inhalt |
| Sidebar rechts | Schmale Sidebar rechts | Inhalt + Sidebar |

### Layout einer Seite zuweisen

1. Seiteneigenschaften oeffnen → Tab **Erscheinungsbild**
2. Unter **Backend-Layout (dieser Seite)** gewuenschtes Layout waehlen
3. Optional: **Backend-Layout (Unterseiten)** fuer die Vererbung auf Unterseiten
4. Speichern

Nach dem Speichern zeigt das Backend die entsprechenden Inhaltsbereiche (colPos) an.

## Farben und Branding anpassen

### Via CSS Custom Properties

Alle Templates verwenden einheitliche `--ews-*` CSS-Variablen. Bearbeite die `style.css` des aktiven Templates in `Resources/Public/Library/<key>/Css/style.css`:

```css
:root {
    /* Farben */
    --ews-primary: #1a365d;        /* Hauptfarbe (Navbar, Footer, Links) */
    --ews-primary-light: #2d4a7a;  /* Hellere Variante */
    --ews-primary-dark: #0f2440;   /* Dunklere Variante */
    --ews-accent: #e53e3e;         /* Akzentfarbe (CTAs, Highlights) */
    --ews-accent-hover: #c53030;   /* Akzent-Hover */
    --ews-bg-body: #ffffff;        /* Seiten-Hintergrund */
    --ews-bg-footer: #1a365d;      /* Footer-Hintergrund */
    --ews-text-body: #1a202c;      /* Textfarbe */
    --ews-text-nav: #ffffff;       /* Navigations-Textfarbe */

    /* Typografie */
    --ews-font-family: 'Open Sans', system-ui, sans-serif;
    --ews-font-heading: 'Montserrat', system-ui, sans-serif;
    --ews-font-size-base: 1rem;
    --ews-line-height: 1.6;

    /* Layout */
    --ews-nav-height: 72px;
    --ews-container-max: 1200px;
    --ews-section-padding: 4rem;
    --ews-radius: 0.5rem;
    --ews-radius-lg: 1rem;
    --ews-logo-max-height: 48px;
}
```

### Via TypoScript Constants

Im TYPO3-Backend unter **Template** → **Constant Editor** koennen folgende Werte angepasst werden:

- `meta.author` - Meta-Author-Tag
- `footerNavigationPid` - Page-ID fuer dynamische Footer-Navigation
- `siteName` - Name der Website (erscheint in Navigation und Footer)
- `navigation.style` - Navigations-Variante (Standard, Sticky, Transparent, Centered, Hamburger)
- `footer.layout` - Footer-Variante (ThreeColumn, TwoColumn, Minimal, Centered)
- `logoFile` - Pfad zum Logo (relativ zu fileadmin/)

## Navigation konfigurieren

Jedes Template bietet 5 Navigations-Varianten:

| Variante | Beschreibung |
|----------|-------------|
| Standard | Feste Navigation oben |
| Sticky | Klebt beim Scrollen am oberen Rand |
| Transparent | Transparenter Hintergrund, wird beim Scrollen sichtbar |
| Centered | Zentriertes Logo mit Navigation darunter |
| Hamburger | Immer als Hamburger-Menue (auch auf Desktop) |

Die Variante wird per TypoScript Constant `navigation.style` gesetzt.

## Footer konfigurieren

4 Footer-Varianten stehen zur Verfuegung:

| Variante | Beschreibung |
|----------|-------------|
| ThreeColumn | 3-Spalten-Layout mit Navigation, Kontakt, Social Links |
| TwoColumn | 2-Spalten-Layout |
| Minimal | Einzeilig mit Copyright |
| Centered | Zentrierter Inhalt |

Der Footer zeigt standardmaessig statische Links (Impressum, Datenschutz). Fuer eine dynamische Navigation aus dem TYPO3-Seitenbaum:

1. Eine Seite im Seitenbaum als Footer-Navigations-Wurzel festlegen
2. Die Page-ID dieser Seite notieren
3. Im TypoScript Constants `footerNavigationPid` auf diese ID setzen

## Content Elements verwenden

Die Extension stellt 18 Custom Content Elements bereit. Im TYPO3-Backend unter **Neues Inhaltselement** → Gruppe **EWS Template Hub** finden.

Jedes Element unterstuetzt das **Frame-System** (ewsFrame-Palette):
- **Hintergrund**: Keiner / Hell / Dunkel / Primaerfarbe / Akzentfarbe
- **Breite**: Container (zentriert) / Volle Breite
- **Abstand**: Keiner / Klein / Mittel / Gross

### Elemente mit wiederholbaren Items (IRRE)

Accordion, Tabs, Card Group, Carousel, Icon Group, Testimonials, Social Links, Timeline, Pricing, Team, Counter, Logo Cloud — diese Elemente haben einen "Items"-Tab wo beliebig viele Eintraege hinzugefuegt werden koennen. Reihenfolge per Drag & Drop aendern.

## Template per ZIP installieren

1. Template als ZIP-Datei vorbereiten (muss `template.json` im Root enthalten)
2. Im EWS Template Hub Modul auf **Template hochladen** klicken
3. ZIP-Datei auswaehlen und hochladen
4. CSS/JS-Assets werden automatisch nach `Resources/Public/` publiziert
5. Das Template erscheint in der Liste und kann aktiviert werden

### Template Designer verwenden

Mit dem EWS Template Designer (separates Web-Tool) koennen Templates visuell erstellt werden:

1. Designer starten (`npm run dev` im `ews-template-designer/` Verzeichnis)
2. Framework waehlen (Bootstrap 5 oder Tailwind CSS)
3. Farben, Typografie, Navigation, Footer, Hero etc. konfigurieren
4. Live-Preview im iframe pruefen
5. **Export** klicken → ZIP-Datei wird heruntergeladen
6. ZIP im TYPO3 Backend hochladen

## Troubleshooting

### Template wird nicht im Frontend angezeigt

1. **Caches leeren**: Backend → Admin Tools → Maintenance → Flush Caches
2. **TypoScript pruefen**: Template → Info/Modify → sicherstellen, dass das TypoScript geladen wird
3. **Dateipfade pruefen**: Die `setup.typoscript` des Templates muss in `Resources/Private/Library/<key>/Configuration/` liegen

### Navigation zeigt keine Seiten

- Sicherstellen, dass Seiten **nicht versteckt** und **nicht aus Menue ausgeschlossen** sind
- Pruefen, ob Seiten einen gueltigen **Seitentyp** haben (Standard)
- Der MenuProcessor verarbeitet 2 Ebenen - tiefere Verschachtelungen werden nicht angezeigt

### BackendLayouts werden nicht angezeigt

- Pruefen, ob die `BackendLayouts.tsconfig` korrekt in `Configuration/PageTS/` liegt
- Im Template-Tool pruefen, ob PageTSconfig geladen wird
- Caches leeren nach Aenderungen

### CSS/JS-Dateien werden nicht geladen

- Browser-DevTools → Network-Tab pruefen auf 404-Fehler
- Pfade in `setup.typoscript` muessen mit `EXT:ews_template_hub/Resources/Public/Library/<key>/` beginnen
- Dateien muessen im `Resources/Public/`-Verzeichnis liegen (nicht in `Resources/Private/`)
- Bei ZIP-Import: `installFromZip()` publiziert Assets automatisch; ggf. Caches leeren

### Tailwind-Klassen haben keine Wirkung

- Die `tailwind.css` muss nach jeder HTML-Aenderung neu generiert werden
- Build-Befehl: `npx tailwindcss@3 --input input.css --output .../Css/tailwind.css --content ".../tailwind-starter/**/*.html" --minify`
