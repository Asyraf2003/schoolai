# PPDB Interactive 3D Experience, Education TK/SD Form Links, and Compact Menu Social Bar

Status: OWNER_ACCEPTED
Updated: 2026-12-11

## 1. Metadata

```text
BLUEPRINT ID: PPDB-3D-NAV-2026-12-11
STATUS: OWNER_ACCEPTED
OWNER: Asyraf (explicit user directive 2026-12-11)
DATE: 2026-12-11
SOURCE MAIN SHA: f62fcd9375178cfdda0534299c16269055811247
ACTIVE ROUTE/SURFACE: /ppdb interactive 3D admissions surface + shared public header (PPDB link, Education TK/SD form links, compact burger social bar)
TARGET EXECUTION CHANNEL: Terminal Codex / local workspace
RELATED GAP/DECISION IDS: ENGINE-ADR-THREE-01 (resolved via installed three@^0.185.1)
```

## 2. Owner goal and reference

```text
Desired visible/interactive result:
1. Header PPDB item (and homepage Hero admission CTA) navigates to `/ppdb`.
2. `/ppdb` delivers a studio-grade interactive 3D admissions experience rooted in real Al-Mustaqbal data (`flyer SD.pdf` + `home_program.php` + R2 campus media), tailored for modern parents on mobile (HP) and desktop (PC), with clear direct CTAs to both TK and SD Google Forms.
3. Education (`Pendidikan` / `Education` / `التعليم`) submenu items `TK` and `SD` open their respective Google Form URLs directly in a new tab.
4. Compact/mobile burger drawer (`<=1180px` portrait / `<=1023px`) includes a bottom "Follow & Connect" footer displaying Facebook, Instagram, YouTube, WhatsApp, and Gmail brand icons.

School story or user need:
Modern parents (primarily browsing on smartphones, plus desktop) move from curiosity -> concrete institutional validation (4 Holistic Dimensions, QIII Values, 5 Quality Assurances, TK vs SDIT pathways) -> effortless one-tap registration for TK or SD.

What must remain unchanged:
- Disabled homepage `About` render contract and existing homepage sections (`Program`, `Values`, `Gallery`, `Testimonials`, `Stories`, `Footer`).
- Existing `.site-header__items > li:last-child > a.site-header__admission` DOM order and rainbow paper wash treatment.
- Admin PPDB settings CRUD (`/admin/ppdb`) and existing R2 immutable media objects.

Reference files:
- `/home/asyraf/projects/mustaqbal/flyer SD.pdf` (Visi, Misi, 4 Holistic Dimensions: Spiritual/Intellectual/Emotional/Physical, Values QIII, 7 Program Unggulan, 5 Quality Assurances, Campus address Jl. Mayjen Panjaitan No.19 Malang).
- `docs/architecture/UI_UX_LUSION_REFERENCE.md` and `UI_UX_AL_MUSTAQBAL_BRAND_INTERACTION_REFERENCE.md`.
- What must not be copied: Lusion code, assets, shaders, or generic cyberpunk/SaaS AI-slop wireframes.
- Al Mustaqbal translation: Architectural Islamic geometric sculpture ("Kompas Pertumbuhan Emas" — chamfered 8-point Rub el Hizb core, 4 holistic astrolabe gimbal rings, and 6 morphing pathway satellites in brushed sun gold, warm limestone ivory, botanical emerald, amber, and royal cobalt).
```

## 3. FACT and GAP

```text
FACT:
- `package.json` already ships `"three": "^0.185.1"`.
- Working tree on `f62fcd93` had uncommitted edits pointing header/hero PPDB directly to Google Form; owner directive supersedes this so PPDB routes to `/ppdb`, while Education submenu `TK` and `SD` link directly to the Google Form URLs.
- Official channels verified from `lang/*/home.php`, `flyer SD.pdf`, and official search:
  - Facebook: `https://www.facebook.com/almustaqbal.School19/`
  - Instagram: `https://www.instagram.com/sdit.almustaqbal`
  - YouTube: `https://www.youtube.com/@AlMustaqbalSchoolMalang`
  - WhatsApp: `https://wa.me/6288991128060`
  - Gmail: `mailto:almustaqbal010@gmail.com`
- TK & SD Google Form URLs supplied by owner (currently identical; stored as separate `TK_FORM_URL` and `SD_FORM_URL` constants in `PpdbAccess` for future independent update).

GAP ID: NONE blocking implementation. Native Apple hardware Safari and post-deploy production PageSpeed/CrUX remain runtime evidence boundaries reported accurately per `UI_UX_DOD.md`.
```

## 4. Scope

```text
SCOPE IN:
- `/ppdb` controller, presenter, localized content (`id`, `en`, `ar`), semantic Blade views, modular CSS, UI controller, and deferred Three.js WebGL interactive scene.
- `PpdbAccess`, `SiteNavbarMenuPresenter`, `LandingHeroPresenter`, `header.blade.php`, `header-social.blade.php`, `header.css`, and `header-social.css`.
- `vite.config.js` entries for `resources/css/ppdb.css` and `resources/js/ppdb.js`.
- Focused Feature and JS/Browser proof tests.

SCOPE OUT:
- Homepage section choreography (`Program`, `Values`, `Gallery`, `Testimonials`, `Stories`).
- `/galeri`, `/artikel`, `/login` Coming Soon routes.
- Database schema or external package dependencies.

READ-ONLY FILES:
- `docs/architecture/source-module-equivalence.json`
- `resources/css/foundation/*`, `resources/js/sections/header.js`, `resources/js/sections/cursor.js`

EDITABLE FILES:
- `app/Services/PpdbAccess.php`
- `app/Http/Controllers/PublicPpdbController.php`
- `app/View/Presenters/PpdbPagePresenter.php`
- `app/View/Presenters/SiteNavbarMenuPresenter.php`
- `app/View/Presenters/LandingHeroPresenter.php`
- `routes/web/public.php`
- `vite.config.js`
- `lang/{id,en,ar}/shared.php`, `lang/{id,en,ar}/ppdb_v2.php`
- `resources/views/landing/header.blade.php`, `resources/views/landing/header-social.blade.php`, `resources/views/landing/hero-copy.blade.php`
- `resources/views/ppdb/{index,hero,pathways,holistic,assurance}.blade.php`
- `resources/css/sections/header.css`, `resources/css/sections/header-social.css`
- `resources/css/ppdb.css`, `resources/css/ppdb/{stage,sections,responsive-rtl}.css`
- `resources/js/ppdb.js`, `resources/js/ppdb/{ui-controller,scene-controller,scene-lighting,scene-sculpture}.js`
- Focused tests in `tests/Feature/*` and `tests/Unit/*`
- `docs/architecture/UI_UX_CURRENT_STATE.md`

FORBIDDEN FILES:
- Any checksum-locked file listed in `docs/architecture/source-module-equivalence.json`
- `package.json`, `composer.json`
```

## 5. Semantic experience

```text
Primary heading/content: Server-rendered `<h1>`, TK & SD pathway comparison, 4 Holistic Dimensions, 4 QIII Values, 5 Quality Assurance graduate outcomes, and 4 admission steps.
Primary navigation/CTA: Shared `landing.header`, direct `Daftar PPDB TK` and `Daftar PPDB SD` anchor CTAs (`target="_blank" rel="noopener noreferrer"`), mobile quick-apply floating dock, and WhatsApp consultation link.
DOM reading/focus order: Skip link -> Header (nav items + compact social bar) -> Hero copy & mode switcher & TK/SD CTAs -> Pathways (TK, SDIT) -> Holistic Dimensions & QIII -> Quality Assurance & 4-Step Flow & Final CTAs -> Mobile Quick Dock -> Footer (`#kontak`).
Media alternative: Geometric architectural SVG emblem fallback inside `.ppdb-stage__poster` (`aria-hidden="true"`), descriptive headings/copy in DOM, R2 campus images with responsive `srcset` and reserved `aspect-ratio`.
No-JS result: All chapters, all 4 holistic dimension cards, both TK & SD Google Form CTAs, and header navigation/language switch render readably with zero hidden content.
No-WebGL/static result: Poster SVG architectural astrolabe + CSS subtle glow; zero layout shift or broken container.
Reduced-motion result: No continuous WebGL RAF loop or CSS spin; instant state transitions; static poster or single-frame render.
Failure/context-loss result: `webglcontextlost` cancels RAF, releases state, removes `data-webgl-ready`, and cleanly reveals the static geometric SVG poster without losing scroll or CTA access.
```

## 6. Ownership map

| Concern | Existing owner | Target owner | Change reason |
|---|---|---|---|
| Blade/content | `pages.coming-soon` on `/ppdb` | `resources/views/ppdb/*.blade.php` + `lang/*/ppdb_v2.php` | Replace temporary Coming Soon on `/ppdb` with real 3D admissions page |
| Header nav & Edu links | `SiteNavbarMenuPresenter` | `SiteNavbarMenuPresenter` + `PpdbAccess` | Route PPDB to `/ppdb`; route Edu `TK` & `SD` to Google Forms |
| Compact social bar | None in header | `landing/header-social.blade.php` + `sections/header-social.css` | Owner-requested FB/IG/YT/WA/Gmail block at bottom of mobile burger drawer |
| Typography | `foundation/fonts.css`, `Inter` / `Cairo` | Shared `foundation/fonts.css` + `ppdb/responsive-rtl.css` | Preserve Latin Inter and Arabic Cairo type contracts |
| Layout/responsive | `coming-soon.css` | `resources/css/ppdb.css` + `ppdb/*.css` | Six-tier spatial & editorial layout |
| Interaction state | `coming-soon.js` | `resources/js/ppdb.js` + `ppdb/ui-controller.js` | Coordinate pathway mode, dimension focus, scroll chapters, and mobile dock |
| WebGL 3D scene | None on `/ppdb` | `resources/js/ppdb/scene-{controller,lighting,sculpture}.js` | Single deferred Three.js renderer, procedural PMREM lighting, morphing Rub el Hizb astrolabe |

## 7. Storyboard/state machine

| State | Trigger | DOM/CSS | Motion/camera | Interruption/reverse | Cleanup |
|---|---|---|---|---|---|
| `idle` | Initial HTML paint | Poster visible, semantic copy & CTAs live | No WebGL bytes blocking LCP | Immediate CTA click works | None needed |
| `loading` | Post-paint idle & WebGL2/1 eligible & not reduced-motion | `data-scene-state="loading"` | Dynamic import of `scene-controller.js` & `three` | Aborts cleanly on `pagehide` | Abort flag checked after import |
| `active` (`overview` / `tk` / `sd` / `holistic` / `assurance`) | Scroll chapter, pathway pill tap, dimension pill tap, or horizontal drag/pointer move | `data-webgl-ready="true"`, active pill `aria-pressed="true"` | Spring-damped morph between 5 formations; RTL mirrors camera X offset | Instant retargeting without queue buildup | Single RAF scheduler |
| `suspended` | `document.hidden`, burger modal open, or off-focus | DOM remains interactive | RAF cancelled (`frame = 0`), zero GPU draws | Resumes cleanly on visibility/modal close | Timer/RAF cleared |
| `failed/static` | Reduced motion, WebGL unavailable, or `webglcontextlost` | `data-scene-state="fallback"`, SVG poster shown | Zero continuous animation | Bounded restoration on `webglcontextrestored` | Geometries, materials, PMREM, renderer disposed |

## 8. Six-tier contract

| Tier | Layout/content | Media/crop | Controls/input | Motion | WebGL camera/quality/fallback |
|---|---|---|---|---|---|
| XS 360–639 | Single column; 3D stage framed above/behind hero top (`min-height: 17.5rem`), stacked/2-up thumb CTAs + floating quick dock | 16:10 R2 campus cards | 48px+ touch targets; `touch-action: pan-y` horizontal 3D spin; burger social footer active | Concise spring morphs | Centered framing (`offsetX: 0`), Tier 2 DPR `<=1.5`, 120 motes |
| SM 640–767 | Wide single column, 2-up CTA row & 2-up dimension pills, floating quick dock | 16:10 R2 cards | Touch drag + tap raycast; burger social footer active | Same shared spring states | Centered framing, Tier 2 DPR `<=1.5` |
| MD 768–1023 | 2-column pathway & holistic grid; quick dock hidden (CTAs spacious) | 4:3 / 16:10 cards | Touch/pointer parity; burger social footer active (portrait & `<=1023`) | Balanced parallax | Centered upper framing, Tier 2/3 DPR cap |
| LG 1024–1279 | 2-column asymmetric split (`52%` copy / `48%` spatial stage); nav switches at `1180/1181` (and `1024` landscape) | Crisp 4:3 R2 cards | Pointer magnetic tilt + drag + keyboard | Scroll-linked chapter camera | Inline-end camera offset (`±1.15 * --inline-sign`), DPR `<=2` |
| XL 1280–1535 | Editorial split with sticky spatial viewport | Full desktop framing | Fine pointer + two-state custom cursor + keyboard | Full 5-formation choreography | Inline-end offset (`±1.45 * --inline-sign`), Tier 3 DPR `<=2`, 240 motes |
| 2XL >=1536 | Max-width `92rem` content container over full-bleed spatial canvas | Bounded readable copy `<=60ch` | Fine pointer + keyboard | Clamped travel distances | Inline-end offset (`±1.6 * --inline-sign`), Tier 3 DPR `<=2` |

## 9. Locale/direction contract

| Locale | Copy source | Line composition | Alignment | Directional motion/camera | Proof risk |
|---|---|---|---|---|---|
| ID/LTR | `lang/id/ppdb_v2.php` & `shared.php` | `Inter`, tight display tracking `-0.04em` | `start` (left) | `--ppdb-inline-sign: 1`; sculpture offset inline-end (right on LG+) | Longer Indonesian compound words at 360px |
| EN/LTR | `lang/en/ppdb_v2.php` & `shared.php` | `Inter`, `-0.04em` display tracking | `start` (left) | `--ppdb-inline-sign: 1`; sculpture offset right on LG+ | Balanced wrapping across 2-up buttons |
| AR/RTL | `lang/ar/ppdb_v2.php` & `shared.php` | `Cairo`, `letter-spacing: normal`, `line-height: 1.38–1.65` | `start` (right) | `--ppdb-inline-sign: -1`; sculpture mirrors to inline-end (left on LG+); neutral orbit direction preserved | Arabic diacritics/glyph height & RTL arrow mirroring |

## 10. Cinematic scene contract

```text
Scene ID and school purpose: `ppdb-golden-astrolabe` — visualizes Al-Mustaqbal's holistic growth compass (Rub el Hizb Islamic core + 4 Holistic Dimensions + TK/SD ascending milestones).
Owning semantic surface: `/ppdb` (`main[data-ppdb-page]`).
DOM/poster fallback: Crisp architectural Rub el Hizb & astrolabe inline SVG poster inside `[data-ppdb-poster]`.
Shared runtime/assets: Installed `three@^0.185.1` (dynamically imported), procedural `PMREMGenerator` studio environment (0 external model/HDR bytes).
Unique assets: Procedural extruded Rub el Hizb star, 4 torus gimbal rings with instanced brass beads, 6 morphing pathway satellites, instanced light motes.
Suspend/failure/dispose: Pauses RAF on hidden tab or open header modal; disposes all geometries, materials, instanced meshes, PMREM target, listeners, and WebGLRenderer on `pagehide` / context failure.
```

## 11. Capability/browser contract

```text
Tier 0 static: No-JS or no-WebGL -> semantic HTML + SVG astrolabe poster + full R2 campus cards + direct Google Form links.
Tier 1 DOM motion: `prefers-reduced-motion: reduce` -> WebGL continuous loop disabled; instant tab switching without motion.
Tier 2 efficient WebGL: Mobile/coarse pointer or `<=4` cores -> `min(DPR, 1.5)`, 120 instanced motes, `powerPreference: 'default'`.
Tier 3 high fidelity: Desktop/fine pointer -> `min(DPR, 2)`, 240 instanced motes, pointer parallax + raycast ring selection.
Chromium & WebKit parity: `100vh` fallback before `100svh`/`100dvh`; `rgba(...)` fallback before `color-mix(...)`; `-webkit-backdrop-filter` prefix; `touch-action: pan-y` passive-safe touch handling.
```

## 12. Asset and performance budget

| Group | Format | Critical/deferred | Transfer | Decoded/GPU | Activation | LOD | Dispose |
|---|---|---|---|---:|---:|---|---|---|
| Semantic HTML + CSS | Blade + CSS | Critical | ~14 KB gz | Minimal DOM | Immediate | Fluid CSS | Native |
| Poster fallback | Inline SVG | Critical | ~1.5 KB | Vector | Immediate | Scales to any DPR | Native |
| UI Controller + Header/Cursor | ES Module | Deferred module | ~8 KB gz | <2 MB | DOMContentLoaded | Shared | `pagehide` |
| Three.js + Scene | Dynamic ES chunk | Post-paint idle | ~125 KB gz | <24 MB GPU | Idle + WebGL + no-reduced-motion | Tier 2 (120 motes, DPR 1.5) / Tier 3 (240 motes, DPR 2) | Full `dispose()` |
| Campus R2 photos | Existing immutable WebP `srcset` | `loading="lazy"` below fold | Existing R2 | Responsive `480w/800w` | Scroll proximity | `srcset` + `sizes` | Native |

## 13. Accessibility

```text
- Landmarks: `header`, `nav`, `main#main-content`, semantic `<section aria-labelledby="...">`, `footer#kontak`.
- Canvas: `aria-hidden="true"`, `tabindex="-1"`, `pointer-events: none` on background canvas with dedicated `[data-ppdb-stage-hit]` interactive zone accompanied by keyboard-accessible pathway & dimension buttons (`aria-pressed`).
- Touch & Focus: All interactive buttons/links >= 44x44px (CTAs >= 48px), visible `:focus-visible` 3px outline, 200% zoom reflow without horizontal overflow, contrast >= 4.5:1 across dark emerald and warm ivory surfaces.
```

## 14. Execution plan

```text
1. ACTIVE: Implement `PpdbAccess` TK/SD URLs, header PPDB `/ppdb` routing, Education `TK`/`SD` Google Form links, compact burger social bar (FB/IG/YT/WA/Gmail), and `/ppdb` interactive 3D page across ID/EN/AR and all six tiers.
2. PENDING: Run `vendor/bin/pint`, `git diff --check`, `npm run check:structure`, `npm run build`, `php artisan test`, Node unit tests, and headless Chromium responsive/locale/WebGL/burger-social runtime verification; update `UI_UX_CURRENT_STATE.md`.
```

## 15. Proof and acceptance

```text
- `git diff --check`
- `npm run check:structure` (all files <= 200 lines, zero orphan JS/CSS)
- `npm run build` (confirm separate deferred Three.js chunk for `/ppdb`, zero Three.js leakage into homepage initial entry)
- `php artisan test` (updated and new feature tests for `/ppdb`, Education TK/SD links, burger social links, and ID/EN/AR locales)
- Headless Chromium CDP/Playwright matrix across `360, 390, 640, 768, 1024, 1180, 1181, 1280, 1440, 1536, 1920` in `id`, `en`, `ar` (normal + reduced motion + no-JS + touch drag + 200% zoom).
```
