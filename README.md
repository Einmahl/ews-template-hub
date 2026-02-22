# EWS Template Hub

TYPO3 v13 Extension zur Verwaltung und Aktivierung von Site-Templates. Vergleichbar mit WordPress Themes - Templates können im Backend aktiviert, hochgeladen und gewechselt werden.

## Features

- Backend-Modul zur Template-Verwaltung (Aktivieren, Hochladen, Vorschau)
- Dynamisches Laden des aktiven Template-TypoScripts
- 4 BackendLayouts pro Template (1-Spalte, 2-Spalten, Sidebar links/rechts)
- Dynamische Navigation aus dem TYPO3-Seitenbaum (2 Ebenen + Dropdowns)
- Breadcrumb-Navigation
- Vollständiges Styling aller 25 TYPO3 Content-Element-Typen
- DSGVO-konform: Alle Assets lokal, keine CDN-Abhängigkeiten
- Barrierefreiheit: Skip-to-content, ARIA-Labels, Fokus-Styles
- Fehlerseiten (404, 500) pro Template

## Enthaltene Templates

### Bootstrap Business
Professionelles Business-Template basierend auf Bootstrap 5.3. Ideal für Unternehmenswebsites mit Navigation-Dropdowns, Feature-Cards und modernem Footer.

### Tailwind Starter
Minimalistisches, modernes Template mit Tailwind CSS. Hamburger-Menü auf Mobile, Clean Design. Perfekter Startpunkt für individuelle Projekte.

## Installation

```bash
composer require ews/ews-template-hub
```

## Verwendung

1. Extension installieren und aktivieren
2. Im Backend zu **EWS Template Hub** navigieren
3. Template auswählen und **Aktivieren** klicken
4. Frontend zeigt das gewählte Template

## Dokumentation

- [Benutzerhandbuch](Documentation/UserGuide.md)
- [Template-Entwicklung](Documentation/TemplateDevelopment.md)

## Anforderungen

- TYPO3 v13
- PHP 8.2+
- `fluid_styled_content` System-Extension
