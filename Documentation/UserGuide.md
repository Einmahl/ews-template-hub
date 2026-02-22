# Benutzerhandbuch

## Template aktivieren

1. Im TYPO3-Backend zum Modul **EWS Template Hub** navigieren
2. Aus der Liste der verfügbaren Templates das gewünschte auswählen
3. Auf **Aktivieren** klicken
4. Die Caches werden automatisch geleert - das Template ist sofort im Frontend aktiv

## BackendLayouts verwenden

Nach Aktivierung eines Templates stehen 4 BackendLayouts zur Verfügung:

| Layout | Beschreibung | Spalten |
|--------|-------------|---------|
| Standard (1 Spalte) | Volle Breite | Inhalt |
| Zwei Spalten | Gleichmäßig aufgeteilt | Inhalt links + Inhalt rechts |
| Sidebar links | Schmale Sidebar links | Sidebar + Inhalt |
| Sidebar rechts | Schmale Sidebar rechts | Inhalt + Sidebar |

### Layout einer Seite zuweisen

1. Seiteneigenschaften öffnen → Tab **Erscheinungsbild**
2. Unter **Backend-Layout (dieser Seite)** gewünschtes Layout wählen
3. Optional: **Backend-Layout (Unterseiten)** für die Vererbung auf Unterseiten
4. Speichern

Nach dem Speichern zeigt das Backend die entsprechenden Inhaltsbereiche (colPos) an.

## Farben und Branding anpassen

### Via TypoScript Constants

Im TYPO3-Backend unter **Template** → **Constant Editor** können folgende Werte angepasst werden:

- `meta.author` - Meta-Author-Tag
- `footerNavigationPid` - Page-ID für dynamische Footer-Navigation
- `siteName` - Name der Website (erscheint in Navigation und Footer)

### Via CSS Custom Properties

Für Farbanpassungen die `style.css` des aktiven Templates bearbeiten:

**Bootstrap Business:**
```css
:root {
    --ews-primary: #1a365d;     /* Hauptfarbe (Navbar, Footer, Links) */
    --ews-primary-light: #2d4a7a;
    --ews-accent: #e53e3e;       /* Akzentfarbe (CTAs) */
    --ews-accent-hover: #c53030;
}
```

**Tailwind Starter:**
```css
:root {
    --ews-brand: #22c55e;       /* Markenfarbe (Links, Highlights) */
    --ews-brand-hover: #16a34a;
    --ews-dark: #0f172a;        /* Dunkelton (Navbar, Footer) */
    --ews-dark-light: #1e293b;
}
```

## Footer-Navigation konfigurieren

Der Footer zeigt standardmäßig statische Links (Impressum, Datenschutz). Für eine dynamische Navigation aus dem TYPO3-Seitenbaum:

1. Eine Seite im Seitenbaum als Footer-Navigations-Wurzel festlegen
2. Die Page-ID dieser Seite notieren
3. Im TypoScript Constants `footerNavigationPid` auf diese ID setzen

## Template per ZIP installieren

1. Template als ZIP-Datei vorbereiten (muss `template.json` im Root enthalten)
2. Im EWS Template Hub Modul auf **Template hochladen** klicken
3. ZIP-Datei auswählen und hochladen
4. Das Template erscheint in der Liste und kann aktiviert werden

## Troubleshooting

### Template wird nicht im Frontend angezeigt

1. **Caches leeren**: Backend → Admin Tools → Maintenance → Flush Caches
2. **TypoScript prüfen**: Template → Info/Modify → sicherstellen, dass das TypoScript geladen wird
3. **Dateipfade prüfen**: Die `setup.typoscript` des Templates muss in `Resources/Private/Library/<key>/Configuration/` liegen

### Navigation zeigt keine Seiten

- Sicherstellen, dass Seiten **nicht versteckt** und **nicht aus Menü ausgeschlossen** sind
- Prüfen, ob Seiten einen gültigen **Seitentyp** haben (Standard)
- Der MenuProcessor verarbeitet 2 Ebenen - tiefere Verschachtelungen werden nicht angezeigt

### BackendLayouts werden nicht angezeigt

- Prüfen, ob die `BackendLayouts.tsconfig` korrekt in `Configuration/PageTS/` liegt
- Im Template-Tool prüfen, ob PageTSconfig geladen wird
- Caches leeren nach Änderungen

### CSS/JS-Dateien werden nicht geladen

- Browser-DevTools → Network-Tab prüfen auf 404-Fehler
- Pfade in `setup.typoscript` müssen mit `EXT:ews_template_hub/Resources/Public/Library/<key>/` beginnen
- Dateien müssen im `Resources/Public/`-Verzeichnis liegen (nicht in `Resources/Private/`)

### Tailwind-Klassen haben keine Wirkung

- Die `tailwind.css` muss nach jeder HTML-Änderung neu generiert werden
- Build-Befehl: `npx tailwindcss@3 --input input.css --output .../Css/tailwind.css --content ".../tailwind-starter/**/*.html" --minify`
