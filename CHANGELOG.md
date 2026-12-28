# Changelog

## [0.9.24] - 2026-12-28

### Behoben
- **Unterseiten wieder bearbeitbar:** Nach „Hauptseite anlegen“ ließen sich Unterseiten nicht mehr öffnen, weil die Vorgabe „Hauptebene“ in allen Bearbeiten-Links der Liste hängen blieb. Sie gilt jetzt nur noch beim Anlegen; „Unterseite anlegen“ belegt die übergeordnete Seite weiter vor.

## [0.9.23] - 2026-12-28

### Neu
- **Bereit für Builder 2:** Kapitelanker, Inhaltsverzeichnis, Kapitel-Links und Suche lesen das neue Datenformat von Builder 2 (`module`, `uid`, `tunes`). Builder 1.x wird weiter unterstützt.

### Verbessert
- **Kapitelanker im Editor gut lesbar:** getönter Kopf mit oranger Kante und die Bezeichnung als orange Pille statt dunklem Balken. Im Kompaktmodus von Builder 2 erscheinen die Werkzeuge der Kapitelanker als orange Leiste mit orangem Rahmen ums Element.

## [0.9.22] - 2026-12-16

### Neu
- **Untertitel für Wissensbasen** (neues Feld unter dem Titel):
  - Der Untertitel steht in allen Layouts unter dem Titel, im Layout „Kompakt“ etwas kleiner.
  - Bei bestehenden Installationen setzt das Update das Feld einmalig direkt hinter Titel und Slug, die übrige Reihenfolge der Felder bleibt.
- **Element „KB Tipp-Kasten“:** nummerierte Tipps, mit Symbol statt Emoji.

### Verbessert
- **Beschreibung** steht unter Titel und Untertitel, in allen Layouts außer „Kompakt“ (wie bisher). Der Hinweis im Formular sagt das jetzt.
- **Keine doppelten Texte im Kopf:**
  - Die Überzeile (Frontend-Texte, „Wissensbasis“) entfällt, wenn Untertitel oder Beschreibung genau denselben Text tragen.
  - Eine Beschreibung, die dem Untertitel entspricht, wird nur einmal ausgegeben.
- **Kopf des Beitrags:** „Kapitel N“, wenn das Badge des Beitrags eine Kapitelnummer ist.
- **Überschriften-Ebenen** im Beitrag sind deutlicher unterschieden: Nur Ebene 2 trägt die Linie, Ebene 3/4 sind kleiner und halbfett, auch im Fließtext.

## [0.9.21] - 2026-11-09

### Neu
- **Übersicht: „Meine Wissensbasen“.** Oben in der Übersicht stehen alle Wissensbasen, die die angemeldete Person bearbeiten darf, jeweils mit Status und Anzahl der Beiträge. Direkte Links:
  - „Beiträge bearbeiten“ öffnet die Beitragsliste, die Wissensbasis ist schon ausgewählt.
  - „Im Frontend öffnen“ führt zur Standard-Seite oder zur Adresse aus dem URL-Profil.
  - „Einstellungen“ erscheint nur mit dem Recht `knowledgebase[bases]`.
  - Offline-Wissensbasen sind als solche gekennzeichnet.
- **Extension Point `KNOWLEDGEBASE_CAN_EDIT`** (Parameter `knowledgebase_id` und `user`):
  - Damit lässt sich einschränken, wer welche Wissensbasis bearbeitet.
  - Wirkt auf „Meine Wissensbasen“ und auf die Auswahl unter „Beiträge“.
  - Standard: Admins und alle mit `knowledgebase[articles]` dürfen jede Wissensbasis bearbeiten.

- **Einstellung „Kapitelüberschriften“** (Einstellungen → Kapitelüberschriften):
  - „Balken links“ ist der Standard und entspricht der bisherigen Darstellung.
  - „Feine Linie darunter, Nummer hinterlegt“: Eine durchgezogene feine Linie unter der Überschrift trennt die Abschnitte, mit und ohne Nummer gleich.
  - Eine Kapitelnummer steht dabei als hinterlegte Plakette vor dem Titel, wie in der Seitennavigation.
  - Das Element „Kapitel“ bekommt dafür die Klasse `kb-chapter-nav--heading-line`.
  - Die Backend-Vorschau im Builder zeigt die gewählte Darstellung ebenfalls, im hellen und im dunklen Thema.

### Verbessert
- **Farbe der Überschriften im Beitrag kommt von der Website:**
  - Bisher war sie fest auf `#1c3e4c` gesetzt, wie zuvor schon die Schrift.
  - Die Variable `--kb-heading-color` entfällt.
  - Eine eigene Farbe lässt sich per CSS setzen: `.kb-app__article-body :is(h1, h2, h3, h4) { color: … }`.
- **Kapitelüberschriften mit Nummer:** Mehrzeilige Titel laufen jetzt bündig zum Titel und nicht mehr unter die Kapitelnummer (hängender Einzug). Betrifft das Element „Kapitel“ mit der Option „Nummer auch in der Überschrift zeigen“, in allen drei Vorlagen (UIkit, Bootstrap, schlicht).

## [0.9.20] - 2026-11-08

### Behoben (Barrierefreiheit)
- **Doppelte IDs:** Die Navigation steht zweimal im DOM (Seitenleiste und mobile Navigation). Die mobile Kopie bekommt jetzt eigene IDs (`-offcanvas`), `for`/`aria-controls` werden mit angepasst. Vorher zeigte das Label des Kapitelfilters in der mobilen Navigation auf das falsche Feld.
- **Label der Suche:** `uk-hidden-visually` statt `uk-hidden`. Das Label bleibt unsichtbar, wird aber zuverlässig vorgelesen; `display: none` werten nicht alle Browser als Beschriftung.
- **Tag-Auswahl:** Die Kästchen in der Tag-Navigation waren echte, nicht bedienbare Checkboxen ohne Label innerhalb von Links (Sa11y: „Eingabe ohne Label“). Jetzt ist es ein dekoratives Kästchen (`aria-hidden`), und der ausgewählte Tag-Link trägt `aria-current="true"`. Aussehen und Bedienung bleiben gleich.
- **Kontrast:** Der Platzhaltertext der Suchfelder ist jetzt `#6b7280` (vorher `#9aa3ad`, 2,6:1), ebenso das Lupen-Symbol im Suchfeld (vorher `#8b97a5`, unter 3:1).

## [0.9.19] - 2026-11-08

### Neu
- **Links im Beitrag kennzeichnen** (Einstellungen → „Links im Beitrag“, beides standardmäßig aus):
  - **PDF-Links auszeichnen:** Dateien aus dem Medienpool bekommen „(PDF, 1,2 MB)“, externe PDF-Dateien „(PDF)“. Die Größe externer Dateien wird nicht abgefragt.
  - **Externe Links kennzeichnen:** Symbol hinter dem Link, für Screenreader „(externer Link)“, bei `target="_blank"` zusätzlich „öffnet in neuem Fenster“. Externe PDF-Links bekommen außerdem „(PDF)“.
  - Gilt für Anreißer und Beitragsinhalt.
  - **Nicht gekennzeichnet werden:** verlinkte Bilder und Grafiken, Links ohne Text, Sprungmarken, E-Mail- und Telefon-Links, Glossar-Links und Links, deren Text „PDF“ schon nennt.
  - Links auf andere Domains dieser Installation gelten als intern.
  - Die Texte sind unter „Frontend-Texte“ anpassbar (`knowledgebase_link_pdf`, `knowledgebase_link_external`, `knowledgebase_link_new_window`).

## [0.9.18] - 2026-11-08

### Behoben
- Tastatur und Screenreader in der Seitennavigation: Die Zeile „Tags“ ist kein zweiter Tab-Stopp mehr (bisher `div` mit `role="button"` neben dem eigentlichen Knopf, vorgelesen als „Untermenü umschalten“). Die Umschalt-Knöpfe nennen jetzt den Eintrag, z. B. „Untermenü umschalten: Organisationsentwicklung in Kitas“.
- Kapitelnummern in der mobilen Navigation (Offcanvas): Schrift in `--kb-accent-text` statt `--kb-accent-2`. Vorher 4,22:1 auf dem getönten Hintergrund, jetzt über 4,5:1 (Sa11y-Fehler „Kontrast“).

## [0.9.17] - 2026-11-08

### Geändert
- Überschriften übernehmen standardmäßig die Schrift der Website (`--kb-heading-font: inherit` statt Georgia); eigene Schrift weiter über die Variable.
- Glossar-Links nicht mehr fett, nur gepunktet unterstrichen mit Info-Zeichen.

### Behoben
- Kapitelnummern und markierte Einträge in der Navigation: deckende statt halbtransparente Hintergründe. Prüfwerkzeuge wie Sa11y meldeten sonst fälschlich Kontrast 1:1.
- Telefon: Suchfeld mit 16px Schrift, damit iOS beim Antippen nicht hineinzoomt (Seite wurde breiter als der Bildschirm).
- Geöffnete Suche ragte auf schmalen Telefonen (320px) über den Rand (box-sizing der Suchleiste).

## [0.9.16] - 2026-11-08

### Geändert
- **„Ähnliche Artikel“ als zugeklappter Bereich am Ende** („Ähnliche Artikel (3)“ zum Aufklappen). Bereits gelesene Beiträge werden nicht mehr ausgeblendet, sondern ans Ende sortiert – vorher verschwand der Bereich, sobald man fast alles gelesen hatte. Beiträge aus „Zurück / Weiter“ bleiben ausgenommen.

### Behoben
- **„Ins Glossar“ → „Eintrag bearbeiten“**: Der Link öffnete den Eintrag mit „CSRF-Token ungültig“. Jetzt mit dem Token der Glossar-Tabelle (wie `rex_yform_manager::url()`), weiter auf der Glossar-Seite der Knowledgebase.

## [0.9.15] - 2026-11-08

### Neu
- **Glossar: Weitere Schreibweisen**: Neues Feld je Begriff (kommagetrennt oder eine pro Zeile), z. B. Mehrzahl oder gebeugte Formen. Alle Schreibweisen werden im Text wie der Begriff verlinkt und zeigen dieselbe Erklärung; auf der Glossarseite stehen sie klein unter dem Begriff („auch: …“). Bisher brauchte jede Form einen eigenen Eintrag.
- **„Ins Glossar“ in der Builder-Ansicht**: Text in der Vorschau eines Beitrags markieren → Leiste „Ins Glossar“. Steht der Begriff schon im Glossar (als Begriff oder Schreibweise), kommt ein Hinweis mit Link zum Eintrag; sonst lässt er sich direkt anlegen oder einem vorhandenen Begriff als Schreibweise zuordnen. Braucht builder ≥ 1.4.0 (`BuilderSelectionActions`); ohne bleibt alles wie bisher. Schnittstelle `rex_api_knowledgebase_glossary` (Lesen: Recht „Beiträge“ oder „Glossar“, Schreiben: „Glossar“, mit CSRF-Schutz).

### Geändert
- TinyMCE-Plugin „Knowledgebase-Link“ lädt mit der Version der Knowledgebase als Cache-Buster, damit Browser nach Updates die neue Fassung holen.

## [0.9.14] - 2026-11-08

### Behoben
- **Zurück / Weiter führte ins Leere**: Die Links hingen die Adresse des Ziels an die aktuelle Adresse an (`/kb/personalmanagement///hage.de/kb/gesetzliche_grundlagen/`). Jetzt dieselbe Adressauflösung wie die Navigation (`KnowledgebaseUrl::getArticleUrl()`).

### Geändert
- **Zurück / Weiter zurückhaltender**: schmale Textzeile mit Pfeil statt zwei Kästen, damit es sich von „Ähnliche Artikel“ absetzt.
- **Keine Dopplung**: „Ähnliche Artikel“ zeigt keine Beiträge, die schon unter „Zurück / Weiter“ stehen.

## [0.9.13] - 2026-11-08

### Neu
- **Zurück / Weiter am Ende eines Beitrags**: Links zum vorherigen und nächsten Beitrag in der Reihenfolge der Navigation (Eltern vor Kindern). Texte unter „Frontend-Texte“ änderbar (`knowledgebase_pager_*`).
- **Meta-Beschreibung der Beitragsseiten**: Das URL-Profil lieferte als Beschreibung nur den Titel. Jetzt die Kurzbeschreibung, sonst der erste Absatz des Inhalts mit mind. 60 Zeichen (max. 160 Zeichen, Offline-Elemente übersprungen) – auch für Open Graph und Twitter (`SeoService`, EP `URL_SEO_TAGS`).

### Geändert
- **Barrierefreiheit**: Akzentfarbe als Schriftfarbe dunkler (`--kb-accent-text`, mind. 4.5:1) – Glossar-Abzeichen, „Ähnliche Artikel“, Treffer- und Kapitelnummern. Links im Fließtext sind unterstrichen, nicht nur farbig.
- **Lesehistorie**: Symbol „↺“ durch das UIkit-Symbol „history“ ersetzt.
- **Telefon**: Kein Kartenrahmen um die Wissensbasis, der Text nutzt die volle Breite.

## [0.9.12] - 2026-11-07

### Behoben
- **Kursiv war rot**: UIkit färbt `<em>` rot-pink (#f0506e) und setzt das nur in Kästen mit dunklem Hintergrund zurück – in hellen Kästen und im Fließtext erschien Kursives rot. Im Inhalt der Wissensbasis übernimmt Kursiv jetzt die Textfarbe der Umgebung.
- **Slug-Skript war nie aktiv**: `knowledgebase_backend_slug.js` wurde nicht eingebunden und hätte die Felder in YForm 5 (numerische Feldnamen) auch nicht gefunden. Jetzt auf „Beiträge“ und „Wissensbasen“ geladen, Felder über die ID der Feldgruppe erkannt.
- **Umlaute im Slug**: Browser und Server schreiben jetzt gleich um (ä → ae, ö → oe, ü → ue, ß → ss); vorher machte das Skript aus „ü“ ein „u“. Quelle ist auf beiden Seiten zuerst der Navigationstitel.
- **TinyMCE-Plugin „Knowledgebase-Link“: Abschnitts-Links sprangen nicht**: Das Plugin baute die Anker anders als die Ausgabe – ohne das Präfix `kb-chapter-` automatisch erzeugter Anker und ohne Nummerierung bei gleichen Titeln. Auf hage.de passte keiner der 89 Anker zur Seite; innerhalb der Wissensbasis fing das Skript es teilweise ab, von außen und bei gleichen Titeln nicht. Jetzt nutzt das Plugin dieselbe Logik wie die Ausgabe (`FrontendRenderer::chapterAnchorFor()`): alle Anker der Online-Beiträge passen. Bereits eingefügte Links funktionieren innerhalb der Wissensbasis weiter.

### Neu
- **Slug-Generator**: Am Slug-Feld (Beiträge, Wissensbasen) erzeugt „Aus Navigationstitel erzeugen“ den Slug aus dem Navigationstitel (sonst Titel). Bei bestehenden Beiträgen erscheint ein Hinweis, dass sich die Adresse ändert. Neue Einträge füllen den Slug beim Tippen automatisch; ein vorhandener Slug wird nie von selbst überschrieben.
- **Selbstreparierende Links aus dem Plugin**: Das Plugin fügt keinen festen Link mehr ein, sondern einen Verweis auf Beitrag und Kapitelanker per ID (`data-kb-article`, `data-kb-chapter`). Bei der Ausgabe wird daraus die aktuelle Adresse über das URL-Profil (Einstellungen → URL-Profile; ohne Profil die Fallback-Adresse) samt aktuellem Anker – auf derselben Domain als Pfad (`/kb/…/#…` statt `//hage.de/kb/…`). Links stimmen damit auch nach Umbenennen von Beitrag (Slug) oder Kapitel und nach Ändern des Profil-Artikels. Unabhängig vom URL-AddOn (`KnowledgebaseLinkService::rewriteContentLinks()`, `KnowledgebaseUrl::resolveContentLink()`).

### Verbessert
- Im Plugin-Menü „Abschnitt im Artikel“ (vorher „Anker im Artikel“) stehen die Kapitelnummern vor dem Titel, Unterabschnitte (H3/H4) sind eingerückt.

## [0.9.11] - 2026-11-07

### Neu
- **Layout „Handbuch kompakt“**: wie „Handbuch“ (links nur die Kapitel), die Abschnitte aber immer als aufklappbares Menü „In diesem Kapitel“ unter der Überschrift – auch auf dem Desktop, ohne Spalte rechts. Mehr Platz für den Text.

### Verbessert
- **Beiträge**: In der Leiste „Beiträge nach Wissensbasis“ öffnet „Wissensbasis im Frontend“ die Standard-Seite der gewählten Wissensbasis (sonst die Basis-Adresse des URL-Profils).
- **Handbuch-Layouts**: Die Suche in der Sidebar heißt „Kapitel suchen“ statt „Titel oder Unterkapitel“ (dort stehen nur Kapitel; Frontend-Text `knowledgebase_nav_filter_placeholder_pages`). „Alle aufklappen“ erscheint nur noch, wenn es aufklappbare Kapitel gibt.
- Die Auswahl der Wissensbasis nutzt den Selectpicker des Backends und wechselt beim Auswählen direkt; Label und Knöpfe stehen auf einer Linie.

## [0.9.10] - 2026-11-07

### Neu
- **Wissensbasen: Feld „Standard-Seite (Vorschau)“** (Artikelauswahl aus der Struktur). Nur eine Bearbeitungshilfe für die Vorschau – die Wissensbasis kann weiterhin auf beliebigen Artikeln ausgegeben werden. Leer = Artikel aus „URL-Profile“.
- **Vorschau-Buttons**: In der Beitragsliste „Vorschau“ (Aktionen) und beim Bearbeiten „Vorschau im Frontend“ in der oberen Leiste neben „Hauptseite anlegen“. Beide öffnen die echte Adresse des Beitrags in einem neuen Tab (URL-Profil, sonst Standard-Seite mit Parameter) – auch für Unterseiten. Weiterleitung über die Backend-API `knowledgebase_preview` (Recht `knowledgebase[articles]`).

### Geändert
- **Reiter neu geordnet** (passen in eine Zeile): Übersicht · Beiträge · Glossar · Interaktive Bilder · Wissensbasen · Einstellungen, rechts „Hilfe“ (vorher „Redakteurs-Guide“). Unter „Einstellungen“: Allgemein · URL-Profile & Sitemap · Frontend-Texte (neue Adressen `knowledgebase/settings/…`; Rechte unverändert).
- Der bisherige Button „Frontend öffnen“ baute die Adresse aus einer Vorlage (nur oberste Ebene, nur mit URL-Profil) und ist durch „Vorschau“ ersetzt.

## [0.9.9] - 2026-11-07

### Behoben
- **Update überschrieb Feldeinstellungen**: Der Tableset-Import bei Installation/Update setzte alle Feldeinstellungen der Wissensbasis-Tabellen auf die Vorgaben zurück, u. a. die im Projekt angepasste Auswahl „Erlaubte Elemente“ im Inhaltsfeld. Jetzt:
  - Das Tabellenschema wird nur noch bei Neuinstallation importiert oder wenn es sich im AddOn geändert hat (Prüfsumme in der Konfiguration, `tableset_hash`). Normale Updates lassen die Felder unberührt.
  - Muss importiert werden, bleiben bei bestehenden Feldern die Projekt-Einstellungen erhalten: „Erlaubte Elemente“, „In Liste ausblenden“, „Durchsuchbar“.
  - `kb_text` wird nur noch einmalig (Umstieg auf 0.9.7+) ergänzt; wer es danach abwählt, behält das.

## [0.9.8] - 2026-11-07

### Neu
- **Layout „Handbuch“** (Einstellung Layout-Modus): für lange Handreichungen mit vielen Abschnitten. Links nur die Kapitel (Beiträge), die Abschnitte eines Beitrags stehen in einer eigenen Übersicht „In diesem Kapitel“ – ab 1200 px als mitlaufende Spalte rechts, darunter als aufklappbarer Kasten unter der Überschrift. Der aktuelle Abschnitt ist markiert und bleibt sichtbar. Text der Überschrift: Frontend-Texte → `knowledgebase_toc_heading`.
- **Element „KB Kapitel / Überschrift“**: Option „Nummer auch in der Überschrift zeigen“ – die gewählte Kapitelnummer (Freitext wie „2.1“ oder Zahl) steht dann auch vor dem Titel im Inhalt (`.kb-chapter-nav__number`).
- **Element „KB Kapitel / Überschrift“**: Auswahl „Abstand davor“ (Standard / Mehr Abstand / Viel Abstand) für mehr Luft vor einem neuen Themenblock (`.kb-chapter-nav--space-medium|large`).

### Verbessert
- **Navigation links (Desktop)**: bleibt beim Lesen sichtbar (CSS `position: sticky` statt UIkit-Sticky) und hat eine eigene Scrollfläche (höchstens Fensterhöhe). Das Mausrad scrollt in der Navigation, nicht die ganze Seite; der aktuelle Abschnitt wird darin automatisch sichtbar gehalten.
- **Aktiver Eintrag**: ohne Fettschrift (die bisher Umbrüche verursachte), stattdessen Akzentfarbe, Hintergrund und Balken links. Einträge brechen nur an Wortgrenzen bzw. mit Silbentrennung um, nicht mehr mitten im Wort.
- **Layout „Fokus“ auf dem Desktop**: Die Navigation öffnet als Schublade vom Rand des Inhaltsbereichs (max. 360 px) statt als Off-Canvas über die ganze Bildschirmbreite. Schließen per Knopf, Esc oder Klick daneben; der Fokus springt in die Navigation und zurück zum Menü-Knopf. Auf dem Handy bleibt das Off-Canvas.
- **Off-Canvas (mobil)**: zeigt beim Öffnen den aktuellen Eintrag.

### Behoben
- **Aktiver Abschnitt folgte nicht dem Text**: Stand ein Kapitel-Anker in der Adresse, blieb dieses Kapitel markiert, egal wohin gescrollt wurde. Die Markierung folgt jetzt immer der Leseposition (am Seitenende: letzter Abschnitt).
- **Mobil lief der Inhalt rechts aus dem Bild** (Spalte `1fr` gab breiten Inhalten nach) – jetzt `minmax(0, 1fr)`.
- **Mobil überlappten Titel und Knöpfe im Kopf** – eine Regel für „bis 1280 px“ erzwang zwei gleich breite Spalten. Jetzt Titel links, Knöpfe rechts.

## [0.9.7] - 2026-10-11

### Neu
- **Element `kb_text`**: Fließtext eines Beitrags (TinyMCE) ohne eigene Section/Container. Bisher gab es im Inhaltsfeld kein reines Textelement – das Builder-Element `text` wird vom Content Builder nicht ausgegeben (keine `templates/*.php`). Wird bei Installation/Update im Inhaltsfeld erlaubt, auch bei angepasster Elementliste.
- **Farben komplett über CSS-Variablen**: alle ~40 fest eingetragenen Blautöne (Hintergründe, Rahmen, Links, Markierungen, Schatten) folgen jetzt `--kb-accent` / `--kb-accent-2` (abgeleitet per `color-mix`: `--kb-accent-soft`, `--kb-accent-line`, `--kb-accent-muted`), dunkle Navigationsschrift `--kb-ink`, das Orange der Hervorhebungen `--kb-highlight` / `--kb-highlight-soft`. Dazu `--kb-heading-font` und `--kb-heading-color` statt fester Georgia-Schrift. Wer nur `--kb-accent` setzt, bekommt eine einheitlich eingefärbte Ausgabe; der Standard sieht (bis auf minimal andere Zwischentöne) aus wie bisher.

### Behoben
- **AI Chat**: Der Content-Provider implementierte nur `FriendsOfRedaxo\KlxmChat\…\ContentProviderInterface`. Mit AI Chat führte das beim Speichern jedes YForm-Datensatzes zu einem Fatal Error („Interface … not found“), weil AI Chat den Provider lädt. Er implementiert jetzt die Schnittstelle des installierten Chat-AddOns (AI Chat oder KLXM Chat).
- **Beiträge per API anlegen** (`$dataset->save()`): Der Suchindex fragte im Event `YFORM_DATA_ADDED` die ID des noch nicht gespeicherten Datensatzes ab („Calling getId() on new, non-existing datasets“). Jetzt über die ID des Events; ebenso der Glossar-Cache.

### Verbessert
- **Glossar**: Ein Begriff wird je Beitrag nur beim ersten Vorkommen verlinkt (statt bei jedem). Alle Vorkommen: Config `glossary_link_all`.

## [0.9.6-dev] - 2026-06-08

### Behoben
- **Element „Neueste Beiträge“**: Datumsanzeige nutzt jetzt zuerst `updatedate` und fällt bei leerem/ungültigem Wert auf `createdate` zurück.
- **Datumsvalidierung**: Ungültige Werte wie leere Timestamps, `0000-00-00` oder unbrauchbare Datumswerte werden abgefangen.
- **Anzeigeproblem**: Verhindert falsche Ausgaben wie `30.11.-0001` im Frontend.

### Verbessert
- **Sortierung im Element**: Bei Sortierfeld `updatedate` wird `createdate` als Fallback-Sortierung genutzt.
- **Volltextsuche optional erweitert**: Neue Einstellung für mehrere Fundstellen-Kontexte pro Treffer statt nur eines einzelnen Teasers.
