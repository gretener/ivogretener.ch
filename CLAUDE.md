# CLAUDE.md – notes for Claude working on ivogretener.ch

This is the website of **Ivo Gretener, architectural photographer** (Swiss, works
in the whole of Switzerland; German, English, French). The site is aimed at
architects. Live at https://ivogretener.ch. His separate real-estate site is
immobilien-fotograf.ch (not this repo).

## How to talk to Ivo
- Ivo is a photographer, not a programmer. **Use plain English and explain every
  technical term** the first time you use it.
- Keep replies short: say what changed and where to see it. No step recaps.
- He often sends photos plus a few facts and expects the whole project page done.

## How the site works
- **Next.js 15, exported as a plain static website** (`output: "export"` in
  `next.config.mjs`). `npm run build` writes the finished site to `out/`.
- **Publishing is automatic:** every push to `main` on GitHub
  (`gretener/ivogretener.ch`) runs `.github/workflows/deploy.yml`, which builds the
  site and uploads `out/` to the hosting by FTP. Takes ~2–8 min. Check with
  `gh run list -L1`. FTP login is in GitHub Secrets – never in files.
- Commit as Ivo: `git -c user.name="Ivo Gretener" -c user.email="gretener@users.noreply.github.com" commit …`
- Three languages: German (main, no prefix), `/en/`, `/fr/`. Route folders:
  `app/(de)`, `app/(en)/en`, `app/(fr)/fr`. Page paths per language are in
  `paths` in `lib/content.js`.

## Where things are
- `lib/content.js` – **all text and data**: `site` (contact, address), `projects`
  (list, in display order), `paths`, and `t.de / t.en / t.fr` (all page text,
  services, process, client list).
- `components/Pages.js` – page layouts (home, projects, project, about, legal).
- `components/Frame.js` – header with language switch, footer, contact band,
  business data for Google.
- `components/Photo.js` – every photo; serves WebP with JPG fallback.
- `lib/seo.js` – titles, descriptions, language links, share images, and the
  hidden project data for Google (`projectMeta`, `projectLd`).
- `lib/privacy.js` – privacy policy text (from Legally ok). `app/sitemap.js`,
  `app/robots.js`.
- `scripts/fotos.mjs` – runs before every build: makes `-1280` phone copies and
  `.webp` copies of every photo. WebP files are not in git (made on GitHub).
- Contact form: `components/ContactForm.js` (About page, `#kontakt`) posts to
  `public/kontakt.php` (PHP `mail()` to ivo@ivogretener.ch; honeypot + 3-second
  spam check). Host is Infomaniak: `mail()` must be switched on for the site
  (Manager → site → Advanced settings → PHP/Apache) and "Sender Email" set to an
  existing mailbox, else it answers `{"ok":false}` / 500. Local preview can't run PHP.
- Privacy text: from Legally ok HTML exports (in `_inbox`); drop the h1 and the
  "external web services / Legally ok" section, replace gretener@gmail.com with
  ivo@ivogretener.ch, keep the credit line. Current: scan of 6.12.2026.
- `ANLEITUNG.md` – older manual for Ivo (manual upload parts are outdated).

## Adding a project (the most common task)
1. **Photos:** resize to 2560 px on the long side, sRGB, JPG quality ~86
   (Python/PIL or sharp). Save to `public/fotos/<slug>/` with descriptive German
   file names (`<slug>-fassade-strasse.jpg`). Record each photo's real `w`/`h`.
2. **Entry in `projects`** (copy an existing one). Fields:
   `slug`, `name` (e.g. "Dufourstrasse, Zollikon"), optional `architect`,
   `architectUrl`, `developer`, `client`, `year` (completion), then
   `location`, `use`, `shot` (year photographed), `text` – each as
   `{ de, en, fr }` – and `photos` (`file`, `w`, `h`, `alt: {de,en,fr}`).
   Leave out fields you don't know; the page simply hides them.
3. **First photo = cover** (shown on cards at 3:2, so pick a landscape shot).
   `rows` sets the gallery under it: one file per row = full width, two = side
   by side. An upright + a wide photo in one row is fine (both shown uncropped).
4. **Text:** ~80–120 words per language, describing what the photos show and
   who it was photographed for. **Write all three languages.**
5. **Client list:** if the client is new, add it to `clients` in all three
   languages (`t.de`, `t.en`, `t.fr`). Four columns: Architektur /
   Bauherrschaft / Immobilien / Kultur & Publikationen.
6. `npm run build`, check the page (serve `out/` locally and screenshot, or
   `npm run dev`), then commit and push. The home page shows **all** projects.

## Rules for facts (important)
- **Only state what Ivo said or what a source confirms.** Never guess
  architects, years, numbers of flats, materials. If unsure, leave it out and
  tell Ivo what you couldn't confirm.
- Check architect credits online (architect's site, client's project page) –
  the client is often not the architect (e.g. W. Kuhn AG = client,
  ERP Architekten AG = architect).
- Ivo does **not** use tilt-shift lenses – never claim it.
- Write company names as the company does officially (e.g. "W. Kuhn AG").

## Design conventions
- Calm, architectural layout: Inter Tight + IBM Plex Mono, light background.
- Sections Services / Process / Clients share one layout: small grey label left,
  four columns right.
- About-page portrait is 360 px wide on desktop.

## SEO (done Dec 2026)
- Search Console verified (file `public/googlee3b2d854793d7084.html` – keep it);
  sitemap submitted. Imprint and privacy are `noindex`.
- Project titles stay under ~60 characters; descriptions are full sentences
  (generated in `lib/seo.js`).
- Biggest remaining levers are Ivo's: links/credits from architects'
  websites ("Fotos: Ivo Gretener" + link) and a Google Business Profile.

## Open points
- **Pandion Midtown, Berlin:** architects not credited – the quarter has several
  firms (Bollinger + Fehlig; DMSW + Tchoban Voss; Zanderroth for phase 4). Add
  once Ivo knows which buildings he shot.
- **New_Topia, Berlin:** architect unknown; INCEPT GmbH shown as developer only.
- **Betonhaus, Davos Monstein:** no website found for architect Georg Flury.
- **Im Chern, Niederrohrdorf:** completion year left out (source covers only one
  of six buildings).
- Uncertain clients deliberately left off the list: Durach, TEMBI AG,
  Property Partners AG, mann Objecta, D.i.i.
