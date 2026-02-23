# EWS Template Hub - Roadmap

## P1 — Kritische Bugs

- [ ] **Tailwind CSS Preview im Designer fixen**
  Der Tailwind-Preview funktioniert nicht korrekt. Preview-HTML und CSS-Generator
  muessen Tailwind-Variablen verarbeiten, Framework-Wechsel muss zuverlaessig sein.

## P2 — UX-Verbesserungen

- [ ] **Sidebar-Panel-Formulare im Designer ueberarbeiten**
  Alle 9 Panels (Color, Typography, Layout, Hero, Logo, Navigation, Footer,
  Framework, Metadata) redesignen: einheitliches Design, bessere Spacing,
  klare Labels, konsistente Inputs. (Blockiert durch P1)

## P3 — Fehlende Kernfunktionen

- [ ] **Template Update und Delete im TYPO3 Backend**
  Templates aktualisieren (erneut hochladen) und loeschen. TemplateService
  um `updateTemplate()` und `deleteTemplate()` erweitern. Backend-Controller
  und Fluid-Templates mit Bestaetigungsdialog anpassen.

## P4 — Quick Wins

- [ ] **Standard-Vorschaubild fuer Templates**
  SVG-Platzhalter erstellen der angezeigt wird wenn kein `preview.svg`
  vorhanden ist. Backend-Template und CSS fuer Bildanzeige in Template-Liste.

## P5 — Grosse Features

- [ ] **Template-Settings-Editor im TYPO3 Backend**
  CSS-Variablen, Navigation-Stil, Footer-Layout direkt im Backend editieren
  mit Live-Vorschau. Export-Button fuer ZIP-Download der aktuellen Konfiguration.
  (Blockiert durch P3)

- [ ] **Grid-System Content Element (1-4 Spalten)**
  IRRE-basiertes Grid CE fuer beide Frameworks.
  Bootstrap: Row/Col. Tailwind: CSS Grid/Flexbox. Responsiv. (Blockiert durch P1)

## P7 — Research

- [ ] **Weitere CSS-Frameworks evaluieren**
  Aufwand/Nutzen-Analyse fuer Bulma, Foundation, PicoCSS, DaisyUI etc.
  Community-Interesse und Architektur-Auswirkungen bewerten.

---

Letzte Aktualisierung: 2026-02-22
