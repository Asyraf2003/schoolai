## Admin panel refresh and deployment source — 2026-10-23

FACT: main 1854df8901a24402f19fc79beb78cf0fdd8b87ac contained a horizontal admin menu,
unstructured UI actions, placeholder article/gallery listings and a packager reading development .env.
User authorized a direct main push, admin components, and retirement of resources_old from the
active tree while keeping Git history.
DECISION: a single accessible sidebar DOM, reusable Blade UI primitives, real paginated
article/gallery listings, and .env.production as the only deployment source.
SCOPE: admin layout/components/CSS/views, index queries, targeted tests, cPanel
builder/verifier, removing resources_old and tracked generated deploy ZIP.
PROGRESS: source changes prepared remotely; local build, runtime browser and live hosting
are not certified from this channel. Secret environment files were not committed.
STATUS: BLOCKED_BY_MISSING_EVIDENCE for runtime; changes have not been deployed.
NEXT: owner pulls latest main and runs npm structure/build, PHP tests and make deploy with
their existing ignored .env.production. Verify cPanel backup/database before uploading.

# UI/UX Engineering — Current State and Progress Ledger

## PPDB brochure and CTA hover — 2026-12-11

The owner selected a black hole centered on the tap or click as the brochure transition in [issue #147](https://github.com/Asyraf2003/schoolai/issues/147). The three actions use the homepage hero's dark green, light type, eyebrow and directional arrow. TK, SD and Brochure preview distinct poses of the existing astrolabe. The actual page layers rotate at different speeds and shrink into the point over 740 ms while the brochure stays centered behind them at its original aspect ratio. Keyboard activation uses the button center. The compact header owns the back arrow. Registration links and translated labels remain semantic across all six tiers. Reduced motion opens the reader immediately.

Local proof on the change based on `5a1feab3`: structure, build, Pint and diff checks passed. PHP reported 282 passed and one skipped. Chromium exercised reader open/close and focus at 11 widths from 360 to 1920px, a touch at 390px and mouse clicks on desktop, the GSAP vortex at 390 and 1280px, reduced motion, and CTA color, direction and horizontal overflow across six tiers in ID, EN and AR. WebKitGTK exercised the three preview modes, GSAP entrance and close/focus at 390px in ID. Physical Safari and production performance evidence remain outstanding (`BLOCKED_BY_MISSING_EVIDENCE`). Next visual review is on the published revision.

## PPDB paper and rainbow hover — 2026-11-29

OWNER DECISION: [Issue #125](https://github.com/Asyraf2003/schoolai/issues/125) selects Paper & Pencil with a rainbow wash strongest near PPDB, fading toward the logo. Supersedes the permanent underline/bold treatment: ordinary menu link, red text only, still last. White header only, inline decorative pencil sketch and paper grain, CSS mask mirrored in RTL (bottom-to-top in compact mode), opacity transition on hover/focus-visible; reduced motion is static, touch follows the existing link. No new requests, JS, dependencies or layout changes.

PROOF / STATUS: source and navigation regression assertions updated; runtime/build/PHP/visual proof pending (`BLOCKED_BY_MISSING_EVIDENCE`). Owner requests merge for visual review. Rollback: revert the scoped PR.


## PPDB minimal menu correction — 2026-11-29

OWNER DECISION: [Issue #123](https://github.com/Asyraf2003/schoolai/issues/123) supersedes the previous PPDB pill treatment. PPDB is the last menu item after language; bold yellow text, persistent black underline, transparent background, no arrow. Gold is darker on the white surface for text contrast. Existing responsive/RTL menu layout, route, localization and motion remain unchanged.

PROOF / STATUS: source and focused regression assertions updated; runtime/build/PHP verification pending (`BLOCKED_BY_MISSING_EVIDENCE`). Rollback: revert correction PR.


## PPDB menu CTA — 2026-11-29

FACT / OWNER GOAL: PPDB was a plain navigation link alongside other links. Owner requested a more prominent menu treatment.

DECISION: [Issue #121](https://github.com/Asyraf2003/schoolai/issues/121). The existing semantic PPDB item receives a rounded gold fill with dark text, clear hover/focus styling and an aria-hidden forward arrow mirrored for RTL. Keep arrow hidden in tighter desktop widths (1024–1279 landscape or 1181–1279 portrait); keep the same CTA in all six tiers, ID/EN/AR, light/hero, no-JS and reduced-motion. Do not change registration availability, destination, label, menu order, motion owners or dependencies.

PROOF / STATUS: source and regression assertions committed. Full browser/visual, structure/build and PHP suite proof pending; `BLOCKED_BY_MISSING_EVIDENCE` until measured. Rollback: revert the CTA patch.



## PageSpeed homepage — R2 media, Best Practices 100, forced reflow, dan animasi — 2026-12-08

FACT: Laporan PageSpeed produksi 2026-12-08 (`vpiov279qd832gz8f2dz24`) mencatat Mobile Performance 89 (LCP 3,8 dtk, SI 2,6 dtk, TBT 0 ms, CLS 0), Accessibility 100, Best Practices 92, SEO 100, Agentic Browsing 2/2, serta Desktop Best Practices 96. Audit langsung terhadap produksi dan R2 menemukan: `homepage-opening-v2.mp4` berukuran 94,9 MB (memicu unduhan awal ~8 MB dan `net::ERR_CONNECTION_FAILED`), `logo-nav-v1.webp` 64×64 di bawah kebutuhan 72×72, `gallery-ornament-32-v3.webp` 65,9 KB dan `mission-poster-672-v1.webp` 69,2 KB (total peluang gambar 73 KB), 4 poster `<video poster="...">` Stories mengunduh ~430 KB secara eager, 3 bendera bahasa header tanpa `loading="lazy"`, 10 forced reflow lintas `header-sound.js` (61 ms) dan `index.js`, serta 3 animasi non-composited `filter: blur()` di `stories-sequence.css` mobile.

DECISION / EXECUTION: Publikasi enam kunci R2 immutable baru ke bucket `almustaqbal` (`logo-nav-v3.webp` 144×144 5,6 KB dari master 1920×1080 pemilik; `gallery-ornament-32-v4.webp` 192×192 5,8 KB untuk blend `multiply`; `mission-poster-672-v2.webp` 39,5 KB; `hero-school-640-v1.webp` 19,0 KB & `hero-school-1080-v1.webp` 34,1 KB; `homepage-opening-v3.mp4` 1280×720 H.264 `+faststart` 27,8 MB). Pembaruan `config/media.php`, `LandingHeroPresenter`, `hero.blade.php` (`srcset` poster + hapus `poster` ganda pada `<video>`), `index.blade.php` (`preconnect`/`dns-prefetch` ke `media.almustaqbal.sch.id`), `stories.blade.php` (`data-poster` lazy), `header.blade.php` (`loading="lazy"` bendera bahasa), `stories-sequence.css` (hapus transisi `filter` mobile), dan penjadwalan rAF/batching baca-tulis di `header-sound.js`, `hero-media.js`, `hero-title.js`, `scroll-indicator.js`, `section-heading.js`, `values.js`, `values-cards.js`, `gallery.js`, `testimonials-wall.js`, `testimonials-loop.js`, `testimonials-rotation.js`, `stories-media.js`, `stories-edge-heading.js`.

PROOF: Seluruh 6 objek R2 terverifikasi `HTTP/2 200` `immutable` byte-exact di `media.almustaqbal.sch.id`. Pint, `git diff --check`, `npm run check:structure` (281 file, ≤ 200 baris), `npm run build`, dan 51 tes unit JS lulus (0 gagal). Suite PHP mencatat 280 lulus, 1 dilewati (`r2-write`), dan 2 gagal pre-existing di `PublicAuthAndPpdbAccessTest` akibat perubahan label `Login` → `Masuk` dari commit `91ff8fe1`. Lighthouse 13.7.0 Mobile lokal (Brotli + R2 produksi langsung) mencatat Accessibility 100, Best Practices 100 (0 console error, 0 low-res image), SEO 100, LCP 1,1 dtk (skor 1,00), FCP 1,1 dtk, CLS 0, 0 image delivery savings (`wastedBytes: 0`), dan 0 non-composited animations.

STATUS: `PASS` untuk aset R2 dan pembuktian lokal; sertifikasi skor PageSpeed produksi `100/100/100/100` tetap `BLOCKED_BY_MISSING_EVIDENCE` sampai paket cPanel (`make deploy`) diunggah ke produksi, toggle Cloudflare (Email Address Obfuscation / Web Analytics sesuai keputusan pemilik) diterapkan, dan PageSpeed Mobile produksi dijalankan ulang.

## PageSpeed homepage dan media responsif — 2026-12-01

Pemilik memprioritaskan logo header dan varian kecil poster About. Cloudflare
Web Analytics tetap aktif. Investigasi LCP ditunda sampai pembahasan data
mentah PageSpeed. Baseline, percobaan yang tidak menunjukkan perbaikan LCP,
ukuran file, dan trade-off tersedia di [catatan uji PageSpeed](UI_UX_PAGESPEED_TRIALS_2026-12-01.md).
Varian About, Program, dan Gallery tersedia di R2. Chromium lokal
memilih poster responsif di profil yang didokumentasikan. Kandidat logo
belum memenuhi ketajaman visual, sehingga batch ini mempertahankan logo
produksi. Verifikasi pascadeploy `PASS` untuk batch poster. Laporan mobile
menunjukkan peluang penghematan gambar turun dari 958 ke 72 KiB dan LCP
tetap 3,8 detik. Data laporan mengonfirmasi paragraf Hero sebagai elemen LCP
dan jeda render 1.143 ms di trace asli. Uji HTTP terkontrol mendukung
pengiriman inline untuk bundle CSS homepage. Median LCP kunjungan pertama
turun 232 ms. CSS memakai nonce CSP, dan mode HMR tetap memakai tag Vite.
Build, tes PHP, Chromium, dan WebKitGTK lulus untuk cakupan CSS. Hasil LCP
produksi `BLOCKED_BY_MISSING_EVIDENCE` hingga PageSpeed Mobile pascadeploy.

## Testimonials touch translation and quote layout — 2026-12-01

FACT: Chromium 158 at 1024 px kept the touched rail hovered for 6.2 seconds after EN/AR translation released focus. EN text clipped at 390 px and 1024 px.

DECISION / EXECUTION: Actual mouse pointer events own the loop hover pause. Focus and drag retain their own pause conditions. The translated quote bypasses the preview clamp and rotation measures its slots again. One DOM and the existing mode and direction rules serve all six tiers. See [WebKit touch hover behavior](https://bugs.webkit.org/show_bug.cgi?id=245571#c1) and [W3C Pointer Events](https://www.w3.org/TR/pointerevents3/#dom-pointerevent-pointertype).

PROOF / STATUS: Chromium 158 touch at 390 px and 1024 px showed EN/AR translation after a single tap, full sampled text, correct direction, and continued motion without another touch. The PHP suite passed 278 tests with one opt-in skip. Native Safari remains `BLOCKED_BY_MISSING_EVIDENCE`.

## Testimonials translation motion — 2026-11-29

FACT: On EN/AR inline translation, `testimonials.js` unconditionally focused the translated quote. Desktop loop pauses on `:focus-within`; phone rotation clears its timers on focus-in and re-arms on focus-out.

DECISION: [Issue #119](https://github.com/Asyraf2003/schoolai/issues/119). Pointer activation releases focus before hiding the translation button; keyboard/assistive activation keeps focus on the translated quote. Existing hover, drag, reduced-motion, source navigation and locale behavior remain owned by the existing controllers.

PROOF / STATUS: regression coverage added for pointer versus keyboard and EN/AR desktop/phone motion. Pointer/keyboard unit assertions passed in both PR jobs. Browser checks failed with missing avatar fixtures (ENOENT); other Gallery and Simple Admin jobs also failed. Merged PR #120 at owner direction, with runtime proof still `BLOCKED_BY_MISSING_EVIDENCE`. Do not treat merge as verification.


## Avatar Testimoni — 2026-11-29

Sembilan foto yang cocok dengan nama testimoni tersedia di R2 pada `site/testimonials/`. Tiga testimoni Wali Santri memakai avatar bawaan `cwe-v1.webp`. Kartu yang diulang memakai foto yang sama, termasuk pada ID, EN, dan AR.

`PASS` untuk verifikasi CDN dan HTML lokal. Kesembilan respons CDN identik dengan file WebP yang diunggah. Build dan pemeriksaan struktur lulus. Suite PHP mencatat 278 lulus dan satu dilewati. Verifikasi visual dan penerapan perubahan aplikasi di produksi masih `BLOCKED_BY_MISSING_EVIDENCE`.

## Terjemahan inline Testimoni dan Admission sementara — 2026-11-29

FACT: Testimoni memakai 12 sumber Instagram. Sebelum perubahan, sumber kutipan berbeda menurut locale dan Admission dapat langsung membuka Google Form.
DECISION / EXECUTION: semua locale memakai kutipan ID asli. EN dan AR memakai satu baris cuplikan dengan aksi terjemahan inline. Aktivasi mengganti isi kartu itu dan memperbarui bahasa, arah teks, serta fokus. Refresh kembali ke kutipan asli. ID dan mode tanpa JS memakai kutipan asli. Enam tier memakai Blade, CSS, dan controller yang sama. Menu, tautan Admission dalam artikel, dan hero mengarah ke Coming Soon di `/ppdb`. Setelan Google Form tetap tersedia di admin.
PROOF: Pint, diff, struktur, build, 275 tes PHP, dan tujuh tes JS Testimoni lulus pada checkout rilis. Satu tes tulis R2 opsional dilewati. Chromium 158 lokal memverifikasi matriks 14 lebar per locale dan perpindahan locale, tap AR, keyboard EN, fokus, reset setelah refresh, no-JS, serta rute Admission dari ponsel, desktop, dan hero.
STATUS: `PASS` untuk perilaku yang diuji secara lokal. Safari pada perangkat Apple dan performa produksi masih `BLOCKED_BY_MISSING_EVIDENCE`.
NEXT VALID STEP: tinjau hasil pemeriksaan browser CI dan tampilannya pada perangkat pemilik.

## Testimonials inward rainbow glow — 2026-11-28

FACT: main `b54da2c5` used narrow side gradients. The local working copy used a masked rainbow outline.
OWNER DECISION / BLUEPRINT: the Testimonials sides wash inward on hover or tap, fading toward a clear center. One CSS treatment covers all six width tiers and ID/EN/AR. The decorative layer sits behind the content and uses the existing hover/tap state, reduced-motion fallback, and forced-colors fallback.
EXECUTION: widened the radial gradient layers from 12% to 23% (clamped to 2.5–7.5rem), adjusted overlap and tint, and made the browser regression test hover a fully visible card.
PROOF: `git diff --check`, `npm run check:structure` (281 files), `npm run build`, and `php artisan test --compact` (273 passed, 1 opt-in skip) passed. Chromium 158 on Arch Linux passed all 3 Testimonials browser tests using avatar fixtures. The layout test covered 14 widths per locale plus four switch-back profiles, along with hover, keyboard, increased text size, and reduced motion. Tap lifecycle and no-JS content passed.
STATUS: implementation and Chromium proof PASS. Full release certification is `BLOCKED_BY_MISSING_EVIDENCE` for Safari/WebKit parity, production performance, and owner visual review.
NEXT VALID STEP: owner reviews the glow on the published source.


## Header Beranda path parity, Pendidikan items (TK/SD/Kursus Bahasa/Tahfidzh) & 3-row desktop grid — 2026-11-28

FACT: `SiteNavbarMenuPresenter` forced `Beranda` (`home` route pattern) to `#` instead of matching `logoHref` (`#beranda` on `/`, `route('home')` on subpages). `Pendidikan` dropdown still listed `Visi & Misi`, `Nilai QIII`, `Program Unggulan`, and `.site-header__links` used `repeat(4, minmax(0, 1fr))` unconditionally rather than a 3-row multi-column desktop grid matching the `3:2` media height.
DECISION / EXECUTION: restored `Beranda` href parity with `logoHref` in `app/View/Presenters/SiteNavbarMenuPresenter.php`; updated `Pendidikan` links across `lang/id/home.php`, `lang/en/home.php`, and `lang/ar/home.php` to `TK`, `SD`, `Kursus Bahasa` / `Language Course` / `دورات اللغات`, and `Tahfidzh`; updated `resources/css/sections/header.css` so `.site-header__links` uses `grid-template-rows: repeat(3, minmax(0, 1fr))` with `grid-auto-flow: column` and `block-size: var(--menu-frame-height)` exclusively inside the non-burger desktop/landscape media query while keeping compact/burger menus in vertical row flow. Updated `tests/Feature/PortalScaffoldTest.php`.
PROOF: `vendor/bin/pint --dirty --format agent`, `npm run check:structure` (`281` files, max `200` lines), `npm run build`, `php artisan test --compact` (`273` passed, `1` skipped opt-in R2 write test, `2319` assertions), and `node --test tests/Unit/*.test.mjs tests/Js/*.test.mjs` (`48` passed, `0` failed, `200` Playwright-env skipped) all passed. Headless `/usr/bin/chromium` CDP check verified `Beranda` matches `logoHref` on `/` (`#beranda`) and `/galeri` (`route('home')`), desktop `Pendidikan` panel height equals media height (`230.4px`) with 3 symmetrical `76.8px` rows (`TK` at `0px`, `SD` at `76.8px`, `Kursus Bahasa` at `153.6px`) plus `Tahfidzh` continuing in column 2 (`0px`, `gridAutoFlow: column`), and tablet burger (`768x1024`) stays single-column `row`.
STATUS: `PASS`. Ready for fast-forward push to `origin/main`; hardcoded Instagram Testimonials links deferred until operator initiates that next task.

## Coming Soon /galeri and /artikel with landing header & Stories link/underscore fix — 2026-11-28

FACT: `/galeri` and `/artikel` previously rendered the minimal `portal.shell` navbar and empty/card templates, while landing `#artikel` Stories headings rendered `text-decoration: underline` across spaces between `inline-block` word spans (`_`) and linked directly to individual `/artikel/{slug}` pages.
DECISION / EXECUTION: uploaded user-provided transparent Coming Soon PNG (`1448x1086`) as WebP (`site/status/coming-soon-v1.webp`, `262986` bytes) to Cloudflare R2 bucket `almustaqbal` (`config/media.php`), replaced public `PublicGalleryController` and `PublicArticleController@index` responses with `pages.coming-soon` sharing `landing.header` (`SiteNavbarPresenter` `siteNavMode => 'public'`), pastel blurred `.coming-soon__aurora` backdrop, dark light-surface header tokens (`coming-soon.css` / `coming-soon.js`), and Vite bundle entries (`vite.config.js`), while preserving `/artikel/{article:slug}` and admin CRUD/storage. Temporarily pointed Stories links in `resources/views/landing/stories.blade.php` to `route('artikel')` and removed `text-decoration` on `.stories__feature-copy h3 a` in `resources/css/sections/stories.css`. Updated aligned Pest & browser test suites (`PortalScaffoldTest`, `PublicContentTest`, `InstagramGalleryTest`, `LandingGalleryV2Test`, `LandingStoriesHeadingV2Test`, `SimpleArticleCrudTest`, `SimpleGalleryCrudTest`, `XssBoundaryTest`, `PublicContentBrowser.test.mjs`).
PROOF: `curl -fsSI https://media.almustaqbal.sch.id/site/status/coming-soon-v1.webp` returned `HTTP/2 200` (`image/webp`, `262986` bytes). `vendor/bin/pint --dirty --format agent`, `npm run check:structure` (`281` files, max `200` lines), `npm run build`, `php artisan test --compact` (`273` passed, `1` skipped opt-in R2 write test, `2298` assertions), and `node --test tests/Unit/*.test.mjs tests/Js/*.test.mjs` (`48` passed, `0` failed, `200` Playwright-env skipped) all passed. Live headless `/usr/bin/chromium` CDP check passed on `/galeri`, `/artikel`, and `/` at `1440x900` and `390x844` (`overflow: false`, `h1Count: 1`, decoded `coming-soon-v1.webp` `1448x1086`, landing header dropdown & mobile drawer `rgb(17, 17, 17)` ink, `#artikel` Stories `href` `/artikel` with `textDecorationLine: none`, `0` JS errors).
STATUS: `PASS`. Ready for fast-forward push to `origin/main` as requested by operator.

## Two-state SchoolAI cursor runtime — 2026-11-28

FACT: `main` (`5ea845f0`, matching `origin/main`) loaded a single closed-eyes asset (`cwo1.webp` / `cwe1.webp` per character via `cursor.js` from `f05eda55`) while `cursor.css` applied `body[data-custom-cursor], body[data-custom-cursor] * { cursor: none !important; }`, masking underlying native `cursor: pointer` targets. CSS audit across `resources/` established public pointer-intent owners: UA `:any-link`, `resources/css/foundation/base.css` (`button`, `button:disabled`), `resources/css/sections/header.css` (`.site-header summary`), and `resources/css/sections/program-field.css` (`.program__trigger`), while `testimonials-wall.css` sets `grab`/`grabbing` (non-pointer) with nested `.testimonials__link`.
DECISION / EXECUTION: restored two-state cursor behavior in `resources/js/sections/cursor.js` and `resources/css/sections/cursor.css` (`cwo`: `cwo1.webp` default / `cwo.webp` pointer; `cwe`: `cwe.webp` default / `cwe1.webp` pointer) using CSS inherited custom property `--cursor-intent` paired with `base.css` disabled parity (`button:disabled, :is(a, button)[aria-disabled="true"] { cursor: default; }`) and inline `[style*="cursor"]` bottom-up resolution inside `cursorState()`. Preserved 96px overlay, per-character hotspots (`cwo` `15px`/`48px`, `cwe` `11px`/`40px`), single DOM `<img>`, RAF scheduler, two-asset-only preload for selected identity, state-transition-only `src` updates, dialog/fullscreen host movement, BFCache `pagehide`/`pageshow`, and coarse/touch exclusion without DOM scans or global `body[data-custom-cursor]` toggles. Updated `tests/Unit/CursorRuntime.test.mjs` for the two-state contract.
PROOF: `git diff --check`, `npm run check:structure` (278 files, max <=200 lines), `npm run build`, and `php artisan test` (278 passed, 1 skipped optional R2 test) passed after the last code edit. Focused Playwright `node --test tests/Unit/CursorRuntime.test.mjs` with `PROGRAM_ENGINES=chromium,webkit` (isolated `playwright@1.63.0` + WebKit 26.6 in `/tmp/pw-isolated` / `/tmp/pw-browsers` + system Chromium `158.0.8127.88`) passed all **6/6** tests (`0` failures, `0` skips: 2 Node unit + 4 browser lifecycle tests across both Chromium and WebKit for `cwo`/`cwe`, pointer/disabled/nested/dialog/BFCache, asset abort fallback, and touch/coarse exclusion). Live CDN asset verification (`verify-cursor-real-cdn.mjs`, unmocked `https://media.almustaqbal.sch.id/ui/cursor/*`) passed on both `chromium` and `webkit` (`cwo`: `cwo1.webp` `96x96` default + `cwo.webp` `886x886` pointer; `cwe`: `cwe.webp` `887x887` default + `cwe1.webp` `96x96` pointer; strictly `2` HTTP 200 requests per character, real `<img>` decode `naturalWidth > 1`, `default`/`pointer` switches across nested/disabled targets, `0` page errors). Previously completed headless Chromium 158 CDP check also covered fullscreen and `.site-header`/`.program__trigger`/`.testimonials__link` transitions.
GAP / STATUS: `PASS` for implementation, structure, build, PHP suite, and focused Chromium 158 + Playwright WebKit 26.6 + live CDN cursor verification. Real macOS/iOS Safari hardware testing on Apple devices remains unmeasured locally.
NEXT VALID STEP: review `git diff` locally and commit/push when owner authorizes publication.

## Uniform scroll, white 34-tile Gallery, 3-row Testimonials, vertical Stories edge heading, crossfade mobile & clean white Footer — 2026-11-27

FACT: after `dafca25d`, the landing page used black Gallery, per-section scroll brakes, Stories before Testimonials, a two-row Testimonials desktop rail, upward slide-in Stories mobile media, and a blue auto-navigating `/galeri` gate below the footer.
DECISION / BLUEPRINT: [Uniform scroll white Gallery, Testimonials and Stories](blueprints/2026-11-27-uniform-scroll-white-gallery-testimonials-stories.md). Uniform `0.85x` exponential wheel inertia (`TAU = 180ms`); white 34-tile Gallery (`11/12/11` with 4 random bottom tiles) releasing pin at `80%` blur while Testimonials rises from below; `3` counter-scrolling Testimonials rows on desktop (`[7,7,7]`) with `75vh` white spacer before `#stories-title` and `2×3` card pool rotation on phone; vertical `Stories & Insights` edge heading (`aria-hidden`) in Stories sticky viewport (LTR top-left reading upward from center, RTL top-right mirrored, blur-to-sharp entrance, dynamically shifts down when header reveals); instant opacity+blur mobile crossfade on Stories (`280ms`); clean white Footer end with no `/galeri` strip or auto-navigation; Safari fallbacks (`vh` before `svh`, `overflow: hidden` before `overflow: clip`, `-webkit-writing-mode`, `-webkit-mask-image`, fallback colors before `color-mix`, `translate3d`).
PROOF: `git diff --check`, `npm run check:structure` (278 source files <= 200 lines), `npm run build` (61 Vite modules), `vendor/bin/pint --dirty`, `php artisan test --compact` (278 passed, 2277 assertions, 1 skipped optional R2 test), and `node --test tests/Unit/*.test.mjs tests/Js/*.test.mjs` (47 passed, 0 failed, 200 browser-env skipped) all passed after the final code edit. Headless Chromium 158 CDP browser verification (`verify-latest-cdp.mjs` and `verify-cdp.mjs`) passed at `1440x900` and `390x844` across ID/AR/reduced-motion (uniform `170px` move / spread `0`, `1:1` Gallery rise `1684px`, `80%` blur `11.2px`, Testimonials `[7,7,7]` with `675px` (`75vh`) gap, mobile 6-slot rotation with zero horizontal overflow, LTR/RTL vertical edge heading + `72px` header reveal tracking, mobile Stories crossfade without `translateY`, zero `[data-footer-next-shell]` below Footer, and zero runtime JS errors).
STATUS: PASS for implementation, PHP/Node unit checks, build, and headless Chromium CDP verification. Real macOS/iOS Safari hardware testing remains `BLOCKED_BY_MISSING_EVIDENCE` until verified on an Apple device.

## Gallery repeats and recovered Testimonials preview — 2026-11-26

FACT: the current main Gallery used a blue-to-black entry, original word
reveal and black fade. The newer Testimonials preview was uncommitted on
`c2921f36` in `/tmp/schoolai-testimonials-work`. The `make on` checkout was
serving the earlier published testimonial wall.

OWNER DECISION: retain the original Gallery presentation with ten assets
shown three times, a center-anchored lead shrink and 3:4:3 lane widths across
devices. Use the existing local Testimonials preview. It provides the editorial
heading, counter-moving desktop tracks and six rotating phone cards.
Enhanced short landscape bounds the lane width so the lead still shrinks.
Reduced motion and no JS keep the static semantic media and card layouts.

EXECUTION: restored the original Gallery styling, timing, statement and
prior Stories-to-Testimonials order from main. Group placements extend through
the existing Gallery rise. Reused the local Testimonials preview sources and
kept the WebKit touch event fix. The preview is built in the checkout used by
`http://127.0.0.1:8001/`.

PROOF: the live preview passed Gallery opening, centered shrink, 30 tiles,
3:4:3 formation, original word timing, exit and reverse at 390, 768 and 1440px
in Chromium 158 and WebKit 26.6. Node geometry also covers tier boundaries,
RTL and short landscape. Chromium and WebKit passed the Testimonials modes,
locale layout, keyboard, drag, tap, rotation, reduced/no-JS and adjoining
section checks. Chromium Gallery lifecycle passed with real MP4 fixtures and
at most two active sources. Build, structure (284 files), changed-test Pint,
diff, 47 Node tests and 278 PHP tests pass. The optional R2 write test skipped.
STATUS: PASS for the corrected local preview.
NEXT VALID STEP: Claude di terminal lokal merekonsiliasi checkout preview
dan memakai tambahan terbaru pemilik sebagai scope aktif.
[Handoff](handoffs/2026-11-26-gallery-testimonials-handoff.md) · [Prompt](handoffs/2026-11-26-gallery-testimonials-claude-prompt.md).

## Continuous white Gallery and Testimonials — 2026-11-26

Historical scope. Superseded by the later owner correction above.

FACT: fetched main `dafca25dd91fbc915c655c99467a7a5af289f37f` rendered 10
Gallery tiles on a black 700/1000svh track, with Stories between Gallery
and Testimonials. WebKit 26.6 reproduced the existing touch sequence
`pointerdown(touch) → click(mouse)`, which skipped the card glow and link delay.
GOAL / DECISION: owner-approved 30 tiles in three permutations of the same 10
assets, with 9/12/9 tiles at 30:40:30 available width. Preserve the opening
media. Blend Values blue into white. Center the lead before scaling it, keep
the heading in natural flow, and translate the assembled lanes one pixel per
native scroll pixel. Native sticky release overlaps the visible media tail
with the coming Testimonials heading. Stories follows Testimonials.
BLUEPRINT: [Gallery and Testimonials](blueprints/2026-11-26-gallery-testimonials-choreography.md).
EXECUTION: the Gallery trigger supplies measured phase endpoints to the
existing pacing cache. Only GSAP's lead, follower-group and composition
transforms move. The video observer permits two hydrated sources and releases
them offscreen or during suspension. Testimonials retains its existing wall,
with touch recognition following the originating pointer.
PROOF: 84 geometry profiles on headless Linux (14 widths × 3 locales ×
Chromium 158.0.8127.88 and WebKit 26.6). Max midpoint error during shrink was
0.607 CSS px. At 900px height, rise and release together used 1,495px at 390px
width and 4,269px at 1440px, 1:1 with the measured visual tail. At the midpoint
of release about 450px remained visible and the Testimonials title was already
visible below it. The matrix used the real posters; separate tests used the
actual MP4s for playback, failure, release, visibility and BFCache events.
Three Chromium 158 headless runs per version at 1440×900 started at formation
on each build and used the same 24 wheel packets. Frame interval p95 median
was 33.4→16.7ms and worst case 33.4→16.8ms. No long tasks or idle section writes
were observed in those samples. Structure, Vite build, Pint and diff pass.
PHP passed 278 tests and 2,283 assertions with one optional R2 test skipped.
The Node run without browser configuration passed 48 tests. Focused browser
checks passed for cursor, pacing cache, Values flip, the footer gate, extreme
and reverse wheel, keyboard, resize, touch profiles, reduced motion, and
Testimonials interaction. The WebKit footer passed on a dedicated rerun
after timing failures in the mixed run and the baseline run.
PROGRESS / STATUS: local implementation and focused proof PASS. Device and
release certification is `BLOCKED_BY_MISSING_EVIDENCE`. Native Safari on
Apple hardware and production Lighthouse/CWV are unmeasured.
NEXT VALID STEP: review the local patch and run native Safari device proof
before release certification.

## Homepage scroll pacing and single-image cursor — 2026-11-26

FACT: base main c2921f36 remeasured pacing geometry and enumerated animation
subtrees every active frame. The cursor loaded two images for its selected
character and queried open dialogs while painting.
BLUEPRINT / DECISION: retain native scrollY, the current wheel and footer
contracts, live Values pose budgets, same-turn Gallery updates, and existing
ID/EN/AR layouts. Cache stable ranges and observe layout invalidation. Read
active heading clocks and CSS transitions from their owners. Reuse wheel-path
overflow styles across a burst and check current nested overflow before pacing.
Use one randomly selected existing 96px cursor image. Fine pointers retain the
image across hover, modal, fullscreen and BFCache lifecycle. Native input stays
available on touch, unsupported pointers, and image failure.
PROOF: structure281, Vite63 modules and PHP278 passed (2239 assertions, 1 opt-in
skip), and 46 Node tests passed. Chromium pacing and Gallery CI and the new Chromium/WebKit cursor and
cache tests passed. Gallery and Testimonials keep the current main structure.
CDP Chromium158 headless Linux, 1440x900, three matched pairs, five repeated
Program/Values bursts each. Median script time 234.7→194.3 ms, frame p95
50.0→50.0 ms (worst 50.0→50.1), style 235.2→237.3 ms and layout 19.1→19.4 ms.
Final median heap 2.67→2.71 MB, nodes 5469→5467 and listeners 257→259. Both
profiles ended with one cursor and two ScrollTriggers, with no long tasks in
this sample. Gallery-inclusive 4× CPU proof could not finish after a renderer
crash. Field CWV and memory-leak diagnosis require separate evidence.
GAP: current-main WebKit Testimonials already fails its decode/interaction
checks. Composer audit reports 23 advisories in ten locked packages. Full
WebKit and release certification remain FAIL. See issue #111 and PR #112.
NEXT VALID STEP: revalidate outstanding WebKit coverage and the inherited
Composer audit under their own scope before full release certification.

## Testimonials brick layout and edge light — 2026-11-26

FACT: base main e66af1c0 served the same 21 samples in a static masonry wall.
GOAL / BLUEPRINT: owner-approved two staggered desktop rows with about 2.5
cards visible per row, two downward phone columns, and the supplied narrow
rainbow reference with a clear center.
DECISION: one localized Blade tree with balanced groups of 11 and 10 cards.
XS/SM and MD use two vertical columns. LG/XL/2XL with fine-pointer capability
use opposing native horizontal offsets while the wall is sticky. Insufficient
height, reduced motion, and no JS retain the vertical columns. Phone blur fades
inward through a narrow, non-interactive edge mask. CSS clips the colored
light inside each card. The 700 ms source-tap behavior remains available.
EXECUTION: the Testimonials section owns its scroll progress and lifecycle.
Stories and the footer retain their native document placement and behavior.
PROOF: Brave 1.100.59 passed 42 unique width/locale combinations, opposite and
reversible desktop travel in ID and AR, keyboard browsing, phone blur, hover,
touch, reduced/no-JS fallbacks, and both adjoining transitions. Four
Testimonials tests and five Gallery/Stories/Footer regressions passed with
zero browser skips. PHPUnit had 278 passes and one opt-in R2 write test skip.
JS 43, build, structure, Pint and diff passed.
PROGRESS / STATUS: PASS for the scoped Brave visual and interaction revision.
GAP: Instagram source data still awaits verification. Safari/WebKit and
site-wide Lighthouse/CWV remain outside this Brave proof.
NEXT VALID STEP: owner reviews the updated local Brave preview.

## Testimonials social cards — 2026-11-26

FACT: base main 8ca97044. The old Testimonials intro overlapped the Gallery
blackout and its three tracks used the homepage scroll pacer.
GAP: the 21 samples have no verified Instagram identity, type, or permalink.
GOAL: an owner-approved light masonry wall between Stories and the footer.
IMPACT: the old Gallery overlap and testimonial pacing ranges are retired.
DECISION / BLUEPRINT: owner-accepted Testimonials contract. Existing localized
quotes, disclosure, and lazy R2 avatars render in one Blade tree. CSS columns
are XS/SM 1, MD 2, LG/XL/2XL 3 with logical ID/EN and AR direction. CSS owns the
clipped light. A single delegated controller handles touch and the 700 ms
source delay. Linked cards use native anchors for keyboard and reduced motion.
ACTIVE STEP / EXECUTION: replace the wall, move its include, and verify the
Gallery–Stories–Testimonials–Footer sequence in the owner's Brave profile.
PROOF: Brave 1.100.59 on Linux passed 42 unique locale/width combinations
(360–1920), hover, touch, keyboard focus, reduced motion, 200% text expansion,
short landscape, no JS, and forward/reverse section seams. Four focused browser
tests, five Gallery/Stories regressions, Footer input, and compact Values pacing
passed. PHPUnit 278 passed with one opt-in live R2 write test skipped. JS 43
passed. Structure, build, diff, and Pint passed. Two legacy wheel timing
assertions failed at the same locations on base main and the candidate in Brave.
PROGRESS / STATUS: PASS for the scoped Brave visual and interaction delivery.
Safari/WebKit and Lighthouse/CWV certification remain outside this session.
NEXT VALID STEP: owner/local Brave reviews the rendered Testimonials section.

## First release checkpoint — 2026-10-13

FACT: fetched main268cde30; active feat/public-content-integration / PR106.
Owner authorizes local SEO integration, R2 finalization, branch inventory,
validated commit/push/merge to main and tag v0.1.0-rc.1; deployment is forbidden.
BLUEPRINT RELEASE-R2-01: OWNER_ACCEPTED; IMPLEMENTING in Terminal Codex.
GOAL: existing R2 adapter owns all first-party public media; private application
files remain local and Vite assets remain build output. CRUD already suffices.
GAP: footer map preview remains local; cPanel runner requires a storage symlink;
local SEO still marks the real Gallery page noindex. R2 GetBucketCors is denied
by the object token; actual HTTPS, origin headers and playback need fresh proof.
DECISION: correct these existing owners, validate production R2 configuration,
retain established object namespaces, Gallery catalog and all motion sources.
Scope: media configuration/storage/resolver, SEO head/shell, footer media URL,
cPanel templates/scripts, focused tests and one compact branch inventory.
Protected: locale copy/type/layout, Gallery presenter/geometry/timeline, private
files, dependencies, branch history and existing R2 objects. No new file manager.
TIERS: XS/SM/MD/LG/XL/2XL preserve all current layouts; public grid1/2/2/2/3/3;
navigation remains1180/1181. ID/EN share Inter/LTR, AR retains Cairo/RTL.
SEO is server-rendered; native media/no-JS/reduced-motion fallbacks remain.
Media migration changes transport only, with identical footer map bytes; no new
critical preload, media loop, controller, listener or art-direction decision.
ACTIVE: finalize the existing public-media and SEO capability, prove focused PHP,
full PHP/JS, structure/build/diff, Chromium/WebKit responsive/locale behavior,
R2 upload/read/range/CORS/playback and secret-free cPanel source/preflight.
PROOF: PHP270tests/2176assertions PASS; opt-in real R2 upload test1/40 PASS.
Four real CRUD objects retain MIME/cache metadata and survive soft-delete/restore;
the test blocks all S3 delete commands. Footer map223348bytes copied without
replacing objects; downloaded binary is identical. No R2 object was deleted.
All94distinct configured/active/proof media URLs return200 and exact production
CORS. Range reads206/32bytes; preflight204; untrusted origin gets no allow-origin.
GetBucketCors control-plane read remains AccessDenied with the object token;
actual public behavior is proven without changing the Cloudflare policy.
Chromium154/WebKit26.6 public576cells + admin/landing300cells PASS, including
16widths,3locales, reduced/normal motion, focus,200%zoom,landscape,no-JS.
Additional SEO24cells and6actual MP4 playbacks/range reads PASS in both engines,
including newly uploaded Gallery/Article videos. WebKit initially lacked audio
plugin/decoder paths; corrected test environment, not product source, resolves it.
JS46pure/runtime tests PASS;185browser cases skip in the generic no-server run,
with scoped browser suites run explicitly above. Composer/npm audit PASS.
Diff/Pint/structure262files/200line/build60modules PASS. Isolated cPanel runner
executes migrations/optimize and self-deletes without a public storage symlink.
Gallery catalog/presenter, CSS/JS animation owners are byte-unchanged from PR106.
Production cPanel ZIP002 PASS with no public/media or public/storage binaries,
Vite manifest present, private files0600 and original private credentials retained.
The production path-style R2 client also returns signed HEAD200 for existing MP4.
Inventory:127remote branches;ACTIVE2,COVERED79,SUPERSEDED35,UNUSED11; none deleted.
STATUS: PASS scoped pre-deployment R2/SEO proof. PageSpeed100, physical devices,
screen-reader, field CWV and actual cPanel hosting runtime remain unclaimed.
NEXT CHANNEL: Terminal Codex; publish the verified branch, require affected CI
PASS, merge without deleting branches, then tag v0.1.0-rc.1. Deployment forbidden.
PUBLICATION PROOF: head8b7c95aa passes all11PR checks, including both engines'
content/SEO/R2, Hero, Values and Gallery matrices. WebKit hosted direct streaming
stalled after0.10s while decoded/playing; local direct URL playback passes. CI
separately proves live CDN range206, complete MP4 download200 and playback from
that complete response buffer; no product media, timing or format was changed.
PR106 merged as525687a31ea8823b338f8c47196a2f31786884e2 on2026-10-12T23:34:49Z.
The RC tag points to the subsequent proof/inventory-only commit, with identical
application tree. Branches and R2 objects retained; no hosting deployment run.
A new remote branch feat/instagram-r2-public-gallery-107 / PR108 appeared during
finalization. ACTIVE separate work, unreviewed and excluded from this checkpoint.
Original working tree's new config/services.php edit is preserved and uncommitted.
STATUS: PASS scoped release checkpoint; actual hosting runtime and full release
performance/accessibility/field certification remain BLOCKED_BY_MISSING_EVIDENCE.
NEXT CHANNEL: owner/local terminal; decide when to open deployment, or separately
review PR108. No deployment or integration of PR108 is authorized by this batch.

## Public content integration — 2026-10-12

FACT: fetched main268cde30; /galeri was a placeholder and video articles lacked
their own posters. OWNER: retain built-in landing Gallery; database-backed
Gallery page; four initial Stories using original video/poster pairs; unlimited
admin articles, newest four on landing and all active articles in listing.
BLUEPRINT PUBLIC-CONTENT-05: OWNER_ACCEPTED; implemented in existing controllers,
Blade and portal CSS. One DOM ID/EN/AR; native controls/no-JS, no new JS runtime.
Grid: XS1, SM/MD/LG2, XL/2XL3; same layout in RTL. PPDB uses validated saved URL.
PROOF: Chromium154/WebKit26.6 public288cells each across16widths,3locales,
normal/reduced motion, plus keyboard/focus,200%zoom,landscape,no-JS/touch PASS.
Admin/landing regression in both engines PASS; build/structure/diff PASS.
Local DB backup precedes migration:4active articles,10archived; gallery17intact.
STATUS: PASS scoped functional integration. Full release certification remains
BLOCKED_BY_MISSING_EVIDENCE for native-device, PageSpeed and field CWV evidence.
NEXT CHANNEL: Terminal Codex; publish PR and merge only after affected CI passes.

## Phone article side shading correction — 2026-10-12

OWNER: remove side darkness from article sections on HP. Earlier requests for
native-feeling Latin phone scroll and shared1+3/3/3 Gallery remain pending.
FACT: main017465df freshly fetched; existing local desktop/footer work retained.
Stories desktop has horizontal25% edge gradient; <=767 CSS chooses a bottom
gradient, but RTL .stories__feature::after has higher specificity and wins on HP.
BLUEPRINT PHONE-STORIES-03: OWNER_ACCEPTED from exact request; IMPLEMENTING.
DECISION: existing Stories owner exposes desktop edge direction through a token;
remove conflicting RTL background selector. Phone bottom gradient then wins for
ID/EN/AR; no horizontal edge shading. Retain existing overall media tone,
readability, dummy content, desktop direction, videos and scroll queue.
Scope: stories.css, focused browser proof and this ledger; other sources protected.
TIERS: XS/SM <=767 bottom shading; MD/LG/XL/2XL existing directional edge.
One DOM/controller across locales; no-JS/reduced motion same readable content;
no assets/dependencies/input changes. Prove360/390/639/640/767/768/1440 in
ID/EN/AR, Chromium/WebKit computed gradient, unchanged desktop and overflow.
PROOF: Chromium155/WebKit26.6 computed-gradient42cells PASS across declared
widths/locales. Phone has vertical bottom shading, no lateral gradient; desktop
direction preserved. Focused PHP6/168, build57modules, structure329/diff PASS.
STATUS: PASS scoped article correction; broader release proof remains pending.
NEXT CHANNEL: Terminal Codex; shared Gallery composition requested by owner.

## Shared Gallery composition within landing hardening — 2026-10-12

OWNER: one opening media then nine in3/3/3, same dynamic style across Gallery;
tablet already accepted; harden landing across engines and real HP versus PC
inspection. Preserve accepted tablet/desktop, four dummy Stories and local work.
FACT: enhanced Gallery currently forks width<768 into2columns/5rows; desktop
uses three columns, leading media plus3/3/3 secondary cards. Static fallback is
1column phone/2tablet/3desktop without a full-width lead. Gallery scrub:true reads
native scroll, no smooth scroller. Touch has no preventDefault owner; all-width
wheel pacer adds momentum. Actual HP/profile/URL and perceived Latin difference
remain unanswered, so native-device certification cannot be inferred.
BLUEPRINT GALLERY-SHARED-04: OWNER_ACCEPTED current request; IMPLEMENTING.
Editable: gallery-geometry.js, gallery.css, minimal gallery-timeline.js geometry
travel correction, meaningful geometry/browser tests and ledger.
Protected: tablet/desktop enhanced coordinates/curves, media/Blade/content/
controls/scroll ownership, no engine/dependencies/assets/DB/remote changes.
DECISION: use existing approved desktop column math at every width, remove phone
coordinate fork. Static fallback becomes full-width first plus nine3column cards.
If a compact assembly fits the viewport, its rise distance floors at0 rather
than moving down; larger matrices keep existing native upward travel.
TIERS: XS360–639/SM640–767 now3columns; MD/LG/XL/2XL existing3columns retained;
fluid widths/gaps and same semantic10media. RTL mirrors positions, not media.
Normal: existing one sticky timeline; reduced/no-JS/failure: semantic CSS grid.
Performance/media/lifecycle budgets unchanged, no new listeners or asset loads.
ACTIVE: unify Gallery only, prove all tiers/locales/engines before scroll hardening.
PROOF: geometry56profiles PASS all widths/directions/heights; focused PHP and
build/structure PASS. Chromium AR9widths journey PASS; WebKit27locale/width
visual journey cells pass but suite FAIL from ResizeObserver notifications.
Chromium combined journey FAIL blue reverse33/57/255 versus32/56/255, despite
standalone exact seam audit returning100%morph/0%dark. Do not weaken assertion.
Static/no-JS/media failure/lifecycle6tests PASS; resize Chromium PASS, WebKit
FAIL from same notification. Full correction is not certified yet.
STATUS: PASS scoped shared geometry; FAIL full browser integration above.
NEXT CHANNEL: Terminal Codex; owner-authorized hardening resolves proven
runtime conflicts before rerunning full Gallery integration.

## Landing browser/input hardening — 2026-10-12

OWNER: tablet accepted; mature landing, consistent UI across browsers and Redmi12
phone matching PC inspection. Local only; no deploy/push/merge authorization.
FACT: current main017465df, HEAD190ead4d and preceding local patches retained.
Actual source uses one semantic DOM and native touch. Wheel pacer is currently
all-width/all-pointer, allowing artificial coast during narrow PC inspection.
Local Lighthouse13.5 desktop baseline96/96/96/100; prohibited paragraph labels,
Sound/campaign accessible names differing from visible copy, distorted Hero
poster and CLS. Native Redmi12/browser connection absent; no adb installed.
BLUEPRINT LANDING-HARDEN-05: OWNER_ACCEPTED exact hardening request; IMPLEMENTING.
Scope: fix reproduced component lifecycle, accessibility and browser/input
inconsistencies, add meaningful cross-engine responsive/touch/fallback proof.
Keep tablet/desktop art direction, DB/dummy sources, media and chronology.
Forbidden: dependency changes, publication/main writes, unrelated admin/legacy
repair, device/locale component forks or invented performance certification.
Atomic steps: input and accessibility/media corrections implemented; ACTIVE
ResizeObserver ownership; pending full cross-engine matrix/performance comparison.
DECISION input: cinematic wheel pacing only >=1024 with primary fine pointer
and hover, normal motion. Phone/touch/tablet retains native scrolling across all
locales; media query change cancels debt. No touch scroll preventDefault added.
TIERS: XS/SM phone native; MD tablet native; LG/XL/2XL fine pointer keeps existing
curve. Wide coarse pointer native, narrow fine pointer native; keyboard direct.
ID/EN/AR same policy, AR typography/direction retained. Reduced/no-JS native.
Proof: three engines six tiers/boundaries, phone touch/DPR/text metrics versus
PC same width, native wheel exemption, wide coast, locale switch and lifecycle.
Accessibility fixes follow inspected semantics; images reserve geometry/crop;
observer fixes follow attributed callbacks, never swallow browser errors.
Budget: no new dependencies/fonts/media, current JS/CSS transfer compared;
3comparable local Lighthouse samples/profile, p75field/native-device unproven.
PROOF input: Chromium30locale-width cases PASS, normal desktop coast preserved,
phone resize cancels queued travel. Other-engine run continues; touch/native
Redmi12 proof remains outstanding. Source never had a locale-specific pacer.
ACCESSIBILITY DECISION: Lighthouse names exact paragraph/controls as failures.
Use paragraph text alternative in semantic child, inherit Hero action name from
visible heading/description/CTA, combine Sound visible label with action label.
MEDIA DECISION: Hero poster joins existing absolute cover geometry used by video;
reserve image/canvas bounds before decode. No visual redesign or media change.
FONT FACT: Lighthouse CLS.053333 identifies Inter load on Hero content. Manifest
already exports exact local Inter/Cairo font assets. DECISION: preload only the
active locale's opening faces (Inter variable; AR Cairo400/700) via existing Vite
asset paths; no new font files, weights or typography sizes. Prove localized
preload HTTP contract and repeat comparable Lighthouse/rendered layout.
BOOT GEOMETRY FACT: Header begins in normal flow then enhanced fixed positioning
removes its height; Hero/entire main can shift during startup. Header static
fallback must remain usable. DECISION: tiny CSP-nonced composition preflight
sets temporary pending state before paint; existing Header CSS gives pending
the same fixed geometry, compact nav waits for its existing controller. Native
DOMContentLoaded removes pending regardless of enhancement success, exposing
original static navigation if the module fails. No timer, copied menu, scroll
lock or second Header controller. JS-disabled never enters pending state.
Editable: landing/index Blade and Header's existing geometry CSS; test real
delayed/failed module requests and post-boot same coordinates, no-JS semantics.
Editable now: hero.css, hero-copy/header/stories Blade, header.js and semantic
HTTP/browser tests. Existing typography/motion/controllers otherwise protected.
PROOF observer: instrumented WebKit resize audit3notifications. Test-only
counterfactual suppressing only Stories ResizeObserver callback produces0 with
same Gallery journey. Stories observer calls measure synchronously; measure
writes sequence travel and renders transforms during observation delivery.
DECISION: defer that existing measurement to one cancellable RAF, coalesce
resize callbacks and cancel on suspend/dispose; no swallowed exceptions or timer.
Editable: stories-media.js and dedicated resize/lifecycle browser contracts.
PROOF: exact-source WebKit observer repeat0notifications after deferral.
Lighthouse after1desktop99/100/100/100; focused landing PHP53tests978assertions
PASS. Previous absent-footer assertion migrated to accepted single footer.
GALLERY DIAGNOSTIC: CSS at reverse is exact color(srgb32/255,56/255,1),100%morph
and0%dark; scratch20CPU/default canvas readbacks both produce33/57/255 due local
canvas quantization. Style test now reads computed channels directly, retaining
exact blue assertion; no product color changed or assertion tolerance added.
STATUS: BLOCKED_BY_MISSING_EVIDENCE final hardening/runtime/owner proof pending.
NEXT CHANNEL: Terminal Codex; execute one hardening capability at a time.

## Footer Maps and finger-proportional next-page progress — 2026-10-12

FACT: owner review requests Arabic Maps preview on the opposite side, fully
opaque/unblurred; progress follows input distance, replacing the two-gesture
charge rule. Released progress returns at half its measured rise speed.
FACT: main freshly fetched017465df; working branch feat/natural-scroll-testimonials
HEAD190ead4d, preceding local Arabic patch retained. Maps owner currently fixes
physical right50%, blur1px, opacity.9 and gradient mask. Footer gate currently
forces .5–.55 progress per meaningful packet and caps each gesture at.55;
idle decay is fixed .00032/ms. Sole wheel owner delivers raw normalized deltas
to footer BEFORE applying the unrelated document-wide2x gain.
GAP/GOAL: replace those proven owners with logical-side, clear Maps and
distance-proportional progress with measured2x release time.
BLUEPRINT FOOTER-INPUT-02: OWNER_ACCEPTED matching current request; IMPLEMENTING.
Editable: footer.css/footer-next.css, footer-gate.js, focused footer JS/browser
tests and this ledger. Read-only: footer-next.js adapter, scroll-pacing wheel
owner, shared CSS/DOM/locales/media. Forbidden: DB/articles/admin, other surfaces,
new input controller/listener, main/remote changes, tablet/phone redesign.
DECISION: Maps occupies existing inline-end half (LTR right/AR left), opacity1,
filter/mask none; photos remain unmirrored. Keep existing narrow layout sizing.
Progress += normalized positive input /840CSSpx (prior footer input budget);
remove per-packet floor/per-gesture cap and accept tiny packets once armed.
Preserve white/blue arrival checkpoints and fresh-input arming, direct link,
reverse reset, reduced-motion native scrolling and existing lifecycle cleanup.
Measure average rise speed within an input burst; decay at half that speed after
120ms without input. A lone packet uses100ms minimum measurement to avoid an
undefined/infinite rate. Resumed input measures a new burst from remaining fill.
CSS fill tracks the gate directly; RAF owns the release without a second ease.
TIERS: LG desktop/XL/2XL active proof; XS/SM/MD existing layouts retained,
no tablet/phone design step. Same state/DOM in ID/EN/AR; RTL fill remains right
origin. Chromium/WebKit, keyboard hover/focus, no-JS/direct-link and reduced
motion remain usable; no new asset, dependency or offscreen continuous loop.
ACTIVE STEP: implement this footer-only correction and prove Maps geometry,
input proportionality, exact half-speed decay, fresh arming and navigation.
EXECUTION: logical Maps half, opacity1/filter none; removed old gradient mask.
Gate consumes raw wheel/trackpad distance before document gain, without50%
floor,55% cap or minimum packet threshold at blue; tiny fresh movements arm it.
Return speed is half the active burst's measured average fill speed. Existing
adapter/RAF/pacer/white-blue stops are retained; CSS no longer adds a second
100ms progress transition. Duplicate completion navigates once; reset/reverse
clear rate, zero/invalid packets cannot postpone release.
PROOF: Node23PASS including proportional packets, one long gesture, exact
200ms rise/400ms return, cadence independence, reverse and stage regressions.
Chromium155/WebKit26.6,1440x900,ID/EN/AR:2browser tests PASS; decoded Maps fills
LTR right/AR left50% at opacity1 with no filter/mask. Keyboard focus/reduced
preview intact. Actual wheel42px fills5%,84px adds10%,2.1px adds.25%; computed
CSS fill equals delivered gate progress. Idle returns to0 without navigation;
long input sends existing /galeri destination. Local raw proof/captures:
/tmp/schoolai-desktop-rtl/footer-input-{unit,browser,build,php}.log and JSON/PNG.
Diff/check:structure PASS329sources<=200; build PASS57modules. Full PHP355:
207PASS/73FAIL/75ERROR,2203assertions; identical prior failure/error identity sets.
GAP FOOTER-TARGET-01: actual /galeri HTTP500 locally, unchanged controller calls
missing pages.galeri view. URL navigation passes; destination rendering does
not. Controller/view migration is outside this correction, retained for later
owner scope. No target availability, native Safari, touch-device or PSI claim.
STATUS: PASS declared footer input/Maps proof; FAIL pre-existing full PHP and
Galeri destination rendering; BLOCKED_BY_MISSING_EVIDENCE owner visual review.
Blueprint IMPLEMENTING pending owner review. No publication/main mutation.
NEXT CHANNEL: owner/local terminal; review corrected desktop footer behavior.

## Desktop Arabic/RTL polish; Stories remain dummy — 2026-10-12

FACT: owner accepts current desktop UI, requests Arabic/RTL polish and keeps
homepage articles dummy until a later explicit integration. Working branch
feat/natural-scroll-testimonials, starting HEAD 190ead4d; freshly fetched main
017465df016a9fdff887fcefe5fdadf7396ddd2a. Tree started clean. No publication.
FACT: landing/stories renders four lang-owned features and configured media,
without Article queries. V2 index.css imports foundation/fonts, locale/ar then
component owners. Named legacy typography files exist only in resources_old,
outside the live graph. No .ai/rules directory exists.
GAP: runtime1440x900 shows Hero/skip-link inheriting Inter, Hero Arabic tracking
-2.044px/eyebrow1.69px; Program decoration leading .75; footer partner tracking
-.914px; next arrow points physically right despite RTL travel toward left.
GOAL: coherent Cairo, joined/readable Arabic, mirrored directional controls,
same accepted composition and four localized dummy articles.
IMPACT/DECISION: narrow typography/direction corrections at existing owners;
no parallel DOM, new engine, content rewriting, DB binding or redesign.
BLUEPRINT DESKTOP-AR-01: OWNER_ACCEPTED from current owner request; IMPLEMENTING.
Editable: foundation/fonts.css, locale/ar.css, footer.css/footer-next.css,
focused Stories feature test, one desktop browser contract, this ledger.
Read-only: Blade, lang, JS controllers, Vite, assets and presenters.
Forbidden: main/remote mutation, DB/schema/admin, legacy resources, scroll
choreography, asset replacement, tablet/phone layout changes.
SEMANTIC: shared DOM/source/order, native links/locale forms; no-JS and reduced
motion remain readable. Videos/photographs/logos/play meaning stay unmirrored.
OWNERS: fonts.css owns real Cairo faces; ar.css owns narrow shared typography;
footer owners retain local type/directional arrow treatment. Existing motion,
media hydration, lifecycle and Vite entry remain read-only.
TIERS: XS360–639/SM640–767/MD768–1023 deferred for owner review; retain their
existing layouts. LG desktop1181–1279, XL1280–1535, 2XL1536+ retain fluid
composition. Shared Arabic glyph correction inherits without new tier forks.
LOCALES: ID/EN Inter/LTR unchanged; AR Cairo/RTL, normal tracking and adequate
leading. POST+redirect rebuilds lang/dir/font geometry, existing state owners.
CAPABILITY: CSS/semantic fallback, Chromium and WebKit desktop proof; no graphics
changes. Budget: only necessary local Cairo weights, no dependency/JS/media delta.
ACCESS: keyboard/focus/Escape, Arabic joining, arrows, text expansion, reduced
motion and no-JS; no control removals or changes to real-world media orientation.
ACTIVE STEP: desktop Arabic typography/directional capability, then focused
browser/feature proof and diff/structure/build/full PHP gates.
PROGRESS: source/runtime audit captured in /tmp/schoolai-desktop-rtl.
PROOF GAP: desktop keyboard gate reproduces RTL hover specificity overriding
reduced-motion label stillness in both engines. Migrate directional translation
to existing footer-inline-sign and remove conflicting RTL hover selectors;
retain arrow centering and mirrored glyph even in the static focus state.
EXECUTION: homepage Arabic inherits Cairo; Hero/eyebrow and submenu leading are
Arabic-safe; existing decorative Program lines no longer use .75 leading.
Cairo500/600 faces reuse binaries already emitted for Values, with no new font
asset/dependency. Footer partner/social copy uses normal tracking/1.45 leading;
social and next arrows mirror, progress fills from right. Reduced focus remains
still with centered/mirrored arrows; losing RTL hover selectors were removed.
Stories Blade/lang/media/controllers and all four dummy features remain intact.
PROOF: diff/check:structure PASS329 sources<=200; build PASS57 modules, JS hash
Bco6LRiK unchanged, CSS68.69->69.64kB (gzip13.81->13.95kB). Pint PASS.
Focused PHP14tests/316assertions PASS, including three DB-independence cases.
Node regression16PASS/3browser-only SKIP. Desktop browser4executed tests PASS:
Brave/Chromium155 and Playwright WPE/WebKit26.6, Linux, localhost8000,
48 locale/width cells across1180/1181/1279/1280/1440/1535/1536/1920 at900h;
AR short1440x500, footer200% text, mirrored menu, focus/Escape, static arrows,
normal/reduced focus, language-modal submission and no-JS semantic fallback.
Initial WebKit media-active process exit retained in browser-final.log;
restoring existing local GStreamer library/plugin paths allows the identical
test/source to PASS, browser-webkit-restored.log. No product workaround.
Full PHP355:207PASS/73FAIL/75ERROR,2203assertions. Baseline352:204PASS/73FAIL/
75ERROR,2194assertions. Failure/error identity sets unchanged; full gate FAIL.
Local raw logs, JSON and reviewed desktop captures: /tmp/schoolai-desktop-rtl.
STATUS: PASS declared desktop checks; FAIL pre-existing full PHP gate;
BLOCKED_BY_MISSING_EVIDENCE owner visual review and full release certification.
Native Safari, speech/native zoom, tablet/phone, PSI and field CWV not certified.
Blueprint remains IMPLEMENTING until owner review; no push/merge/main write.
NEXT CHANNEL: owner/local terminal; review current desktop Arabic UI before
authorizing tablet/phone work. No further implementation step is active.

## Footer fluid three-thirds responsive sizing — 2026-10-12

OWNER_CORRECTION: No rigid width or font sizes. Footer white still follows
the upper-third blank and lower-two-thirds content design, but all three
LOWER columns must share the AVAILABLE container width equally, so the
design looks full without a 70rem fixed width cap. Text, logos, gaps, and
line wrapping must scale with the actual canvas width. Description remains
visually larger; social/partners share the same fluid typography.
DECISION: use inline-size 100% and repeat(3, minmax(0,1fr)) on desktop,
container-size-based cqi values bounded only for legibility, intrinsic 1:2
white track proportions, and responsive tablet/mobile collapse for overflow.
Remove 22ch/32ch/24ch hard caps on description; let text use one-third
of available width and wrap naturally. Maps still uses 50% physical RIGHT
background; sharpen to 1px blur and 90% opacity per owner request.
Do not touch global scroll controller, Stories, footer stage logic, links,
or dummy content.
PROOF: source patch written; actual build and desktop/tablet/HP browser
confirmation remain required.
STATUS: BLOCKED_BY_MISSING_EVIDENCE runtime proof.


## Footer spacing/hover and decaying scroll-to-Gallery progress — 2026-10-12

OWNER_VISUAL_REFERENCE: local and Lusion screenshots show too-wide horizontal
gaps among the footer three lower groups and a left arrow displaced outside
its hover target. The blue section should have no auxiliary Artikel link.
When user stops wheel scrolling over the blue next-page strip, the yellow
progress line must slowly return toward zero instead of staying charged.
Target: approximately two intentional scroll gestures to fill and then
navigate to Galeri, not an immediate one-wheel redirect.
DECISION: keep top 1/3 white void and bottom 2/3 three-column layout;
constrain lower grid width to 70rem and reduce gaps. Put social hover arrow
INSIDE each anchor at logical start, center vertically, shift label right
(LTR)/left (RTL); no out-of-column arrow offset. Remove alternate Artikel
from blue only; page navigation elsewhere remains unchanged.
Footer gate keeps existing two stage stops and sole scroll-pacing wheel
owner; on the blue-held state a fresh gesture is required before accepting
charge. Each wheel gesture is capped at 55% progress. After 450ms without
input the charge eases downward at 0.32 progress/sec via component-local RAF,
not a second wheel listener. Direct Galeri link remains accessible.
Tests cover white stop, blue rearm, per-gesture cap, idle decay, refill,
reverse navigation and tiny tail packets.
PROOF: source patch and tests authored; local build, node, PHP and browser
visual proof still require execution.
STATUS: BLOCKED_BY_MISSING_EVIDENCE final runtime proof.
NEXT: pull feature; run structural check/build/unit/feature tests;
inspect spacing, arrows and decaying yellow line on desktop and mobile.


## Footer Lusion visual parity / scroll-fill / map preview — 2026-10-12

OWNER_REFERENCE: 5 screenshots compare actual SchoolAI footer and Lusion.
GOAL: equal social + partner text sizes; description slightly larger only;
left-of-text arrow hidden until focus/hover, label slides modestly; Maps photo
fills physical RIGHT HALF of WHITE background with soft blur. Other social
previews appear near deliberate left/right canvas edges, at limited rotations,
not arbitrary random overlays on link text. On blue 1/3 NEXT PAGE strip:
small Gallery title, two-line eyebrow copy, NEXT PAGE followed by thin line
whose yellow fill grows with continued wheel input. Only when complete navigate
to the existing real /galeri route (after separate white/blue scroll stops).
DECISION: separate footer-specific styles and hover adapter; preserve existing
global scroll-pacing owner and stage separation. Blue-held stage accumulates up
to 840px of fresh wheel input, at most 140px per event; never redirect on the
first impulse. A local /media/footer/school-map.webp image overrides Maps
preview when installed using scripts/set-footer-map.sh; existing R2 maps-v1.webp
remains fallback. No R2 overwrite, DB or gallery/story changes.
PROOF: code and dedicated tests prepared, remote GitHub commit pending;
local frontend/browser/PHP/JS tests pending.
NEXT: pull feature, run check/build/test, install screenshot with CLI path,
hover Maps and inspect blue progress in browser.


## Footer three distinct scroll gestures — 2026-10-12

OWNER CORRECTION: (1) after final Story leaves naturally, the complete white
footer rises and rests fully in viewport with ZERO blue visible; (2) only a NEW
intentional wheel gesture can reveal the bottom blue NEXT PAGE strip occupying
33.333svh; (3) after blue is entirely displayed and stopped, only ANOTHER
separate intentional wheel gesture can redirect to /galeri. Long coasting
or one continuous wheel gesture must never auto-skip phases.
FACT: old next-shell was 160svh and its auto navigation listened for scroll
progress >= .985; existing global scroll-pacing owns all wheel delivery,
including coasting, so a single impulse could skip the white and blue stages.
DECISION: remove extra scroll runway and sticky blue placement; normal 33.333svh
blue strip follows full white canvas. Create pure, tested footer gate policy.
Use existing scroll-pacing controller as SOLE wheel owner: bound delivered travel
at real white-complete and blue-complete document offsets, reset kinetic debt
at each checkpoint, and allow unlock/navigation only after a fresh wheel
gesture separated by >=280ms and delta >=14px. Negative scroll remains possible
at every stage; fullscreen/tall mobile whites use white bottom stop, not
assumed 100vh. Direct Gallery/Article links remain functional; reduced motion
uses native scroll and disables automatic routing as before.
PROOF: authored src and node unit tests; local build / node / php / browser
proof required. Avoid claiming browser PASS before owner sees it.
STATUS: BLOCKED_BY_MISSING_EVIDENCE local/browser proof.
NEXT: owner local pull, npm build, node --test, inspect 3 pauses and RTL.


## Footer canvas horizontal thirds and Gallery scroll handoff — 2026-10-12

OWNER_CORRECTION: white footer is divided into THREE HORIZONTAL HEIGHT BANDS,
not into a desktop grid with an empty FIRST COLUMN. Top ONE-THIRD of white
viewport intentionally blank; BOTTOM TWO-THIRDS holds three SIDE-BY-SIDE
groups: left large school description, middle large text list of all FIVE
channels (WhatsApp, Maps, Instagram, Gmail, Facebook), right text-and-logo
partner list. No newsletter, giant black footer or extra content panels.
Blue bottom NEXT PAGE strip is only ONE-THIRD viewport height, full width;
not another 100svh page. Use Lusion-style "keep scrolling", huge GALLERY
primary link, NEXT PAGE arrow, ARTIKEL smaller alternate destination.
A native-scroll runway (no global wheel controller or preventDefault)
arms Gallery navigation when user continues scrolling through the blue
strip; direct link always remains clickable, reduced-motion disables
automatic navigation. White contact-image hover and partner scale retained.
Desktop has three lower columns, tablet two, mobile one; RTL mirrored.
FACT: prior implementation incorrectly positioned empty space in COLUMN 1
and allocated 100svh to the blue panel. Canonical home.footer locale contracts
already provide all contact URLs, labels, and 5 partner assets.
DECISION: no Stories/video/controller change, no new DB/remote images,
only footer markup/CSS, local next-page trigger and scoped test.
PROOF: authored GitHub source patch, local build/Pest/visual pending.
STATUS: BLOCKED_BY_MISSING_EVIDENCE local browser proof.
NEXT: pull feature; verify 1/3 vertical whitespace and 1/3 blue strip.


## Footer white/blue after final Story — 2026-10-12

OWNER_ACCEPTED: once article 04 h3 reaches the viewport center, unpin the
final 100svh video and caption together. A full white footer rises into view
from below, then a single bright-blue next-pages navigation stage.
Desktop white stage splits into 3 columns; first intentionally blank, columns
2–3 contain existing localized school description, Maps/WhatsApp, textual
Instagram/Gmail/Facebook, five real partner logos. Contact hover/focus reveals
blurred Maps half-screen or varying rotated social-media assets (max 45deg)
behind foreground links. Partners scale slightly. Blue stage links to real
/article and /galeri routes with photographic hover previews.
FACT: all contact/partner labels and links already exist in home.footer
locale contracts, and all media in config('media.static.footer').
DECISION: reuse old canonical contact data without DB or invented links.
Only Stories' sticky end checkpoint changes, from last caption clearing top
to caption 04 reaching center; no global wheel-owner edits.
Styling/hover local to footer; no-JS readable, keyboard-focus preview and
reduced-motion transitions disabled. Phone stacks cols 2–3 naturally.
PROOF: source, targeted test and geometry test prepared, local build/browser
proof pending.
STATUS: BLOCKED_BY_MISSING_EVIDENCE full runtime visual proof.
NEXT: pull feature; run build, scoped Pest and JS test; inspect 3 locales and
responsive footer/handoff.


## Stories title queue / word entrance / title-driven media — 2026-10-12

OWNER_ACCEPTED: captions A→B→C→D form a vertical scroll queue, not timed
opacity slides. Previous caption scrolls naturally OFF TOP, next comes from
below; when previous copy bottom clears the viewport, next title/copy is
centered and its video switches. Only ENTRY is word-blurred/revealed like
Gallery/Testimonial titles. No blur or fade when leaving above.
FACT: old desktop Stories animation faded copy out by a fixed timing phase,
and changed background before the next title center. Mobile previously
slid the whole background panel with its caption tied to the same motion.
DECISION: measure real caption heights; derive viewport-centered checkpoints
where next caption arrives at the exact previous top-exit boundary.
A single native-scroll read drives all caption translations, enter-only word
opacity/blur, and media cutover. Desktop crossfades media only AFTER the
center checkpoint. Phone retains upward-covering VIDEO planes; caption
translation remains independent and first caption begins near phone bottom.
Reduced motion/no JS are static stacked posters with readable text.
Preserve all 4 dummy localized features, RTL direction, 25svh section gap,
media loading policy and global scroll controller ownership.
PROOF: source patch and test assertions; local/browser runtime pending.
STATUS: BLOCKED_BY_MISSING_EVIDENCE local/build/browser.
NEXT: pull and inspect exact title-center ↔ video-switch alignment.


## Stories & Insights 4-video dummy scroll sequence — 2026-10-12

OWNER_ACCEPTED: extend existing approved article 01 with three dummy videos:
02 musala, 03 renang, 04 taekwondo, no database/admin binding.
FACT: videos and poster keys already exist in the Gallery catalog/media config;
current section only displayed one 100svh video and localized overlaid copy.
DECISION: ID/EN/AR localized content in lang/*/stories.php, sources in Blade
local media array. Four full-width 100svh layers within a 500svh sequence.
Enhanced desktop: one sticky stage, crossfade sequential media as text gently
rises (all driven by native scroll progress, no additional wheel controller).
Enhanced phone: incoming FULL article layer rises from viewport bottom and
covers previous stationary layer; no horizontal carousel.
No-JS or reduced motion: four articles as normal stacked poster sections.
Videos muted/loop/playsinline, hydrated only near their active scroll range,
paused outside the viewport and during BFCache suspension.
Preserve title-only heading, 25svh Testimonials gap, approved editorial
copy positioning and end-of-page treatment. No admin/DB/gallery/Testimonials
or global scroll-state owner changes.
PROOF: source patch and focused four-card locale assertions prepared.
STATUS: BLOCKED_BY_MISSING_EVIDENCE local build, PHPUnit and browser proof.
NEXT: local pull, build, tests, inspect desktop/mobile/RTL scrolling.


## First Stories video visual parity correction — 2026-10-12

OWNER_ACCEPTED: Fantasy-like treatment of first dummy media; Latin copy in
RIGHT visual half, Arabic copy in LEFT half (newest owner correction).
FACT: owner screenshots showed default large Inter title (~72px), copy on
wrong edge, bright footage and exposed trailing white after video. Reference
shows a small 01 marker, bold condensed editorial title (~44px), short quieter
description and darkened media.
DECISION: keep single 100svh stage and dummy video; shift copy toward physical
right/left via logical margin-inline-start:auto. Mirror 25% side gradient
to right for LTR / left for RTL; darken backdrop video/poster; condensed Latin
display stack with ~44px sizing, restrained description and 01 eyebrow.
Phone: copy stays at bottom and aligns toward physical right/left respectively.
Remove Stories trailing bottom padding so scrolling to the page end does not
expose a white band. Preserve previous 25svh Testimonial-to-header gap.
No JS, lifecycle, data, scroll, heading or next-story changes.
PROOF: owner screenshots and changed scoped code; build/viewport/RTL
browser proof still need local execution.
STATUS: BLOCKED_BY_MISSING_EVIDENCE rendered proof.
NEXT: local pull/build, visually confirm stage in ID/AR on desktop/mobile.


## Stories & Insights first dummy video — 2026-10-12

OWNER_ACCEPTED: one first article video only; dummy local content, no DB/admin
or source-of-truth coupling until subsequent explicit stage.
FACT: Gallery catalog already references IT video /gallery/media/it-v1.mp4
and school-life labit poster from existing R2 config.
DECISION: full-bleed 100svh single video and accessible overlaid localized title
and description; desktop copy occupies logical inline-start half with a
25%-wide edge dark-to-transparent gradient (RTL mirrored), phone copy sits
logical bottom-start with bottom gradient. No controls or audio.
Video hydrates near viewport, pauses away/hidden/BFCache, reduced motion keeps
the existing poster. No timeline, gallery/testimonials controller or DB changes.
PROOF: source and scoped updated test authored; owner/local build, PHP and
browser rendition remain to be verified.
STATUS: BLOCKED_BY_MISSING_EVIDENCE local/browser proof.
NEXT execution channel: owner/local terminal; pull, run scoped test/build,
inspect first video before starting video 2.


## Stories & Insights OLD heading parity correction — 2026-10-12

OWNER_ACCEPTED: proceed one visible capability at a time; correct heading before
the first video. Initial heading was incorrectly a heavy one-line text block.
FACT: OLD article showcase uses two display lines, 360 weight, .84 leading,
-.055em tracking, opposite vertical reveal and later horizontal lower-line
shift; Program/Values V2 use the same shared section-heading engine.
DECISION: Stories adopts two semantic/visual lines, display scales and V2
responsive gutters; its lower line moves toward the physical center and RTL
mirrors movement. Reuse shared heading controller with 900ms reveal then shift.
Existing Program/Values behavior remains unchanged; no media/scroll/Testimonials
changes. No-JS remains visible, reduced motion renders static.
PROOF: authored source and focused DOM test; local structure, build, PHP,
Chromium/WebKit and owner visual feedback remain unverified in this channel.
STATUS: BLOCKED_BY_MISSING_EVIDENCE local/browser proof.
NEXT execution channel: owner/local terminal; pull feature and inspect heading.


## Owner correction: equal corner gutters / equal reading hold — 2026-10-12

PROOF: 84 Testimonials locale-width cells and fallback/lifecycle PASS both engines;
aggressive native/word agreement PASS after settling initial direct navigation.
Old Gallery handoff assertions require adaptation to the accepted black-hold
overlap; original animation/geometry owners remain unchanged.
OWNER_ACCEPTED: physical bottom gutter equals the logical side gutter, including
centered wide content. Sharp reading hold equals the full blur-to-sharp scroll
distance, then rise/fade/white departure. Preserve the existing title/media gap.
ACTIVE STEP: bounded Testimonials geometry/timing correction only, then repeat
affected motion/matrix/real-wheel proof and publish continuation PR.
STATUS: PASS previous scoped proof; BLOCKED_BY_MISSING_EVIDENCE latest correction.
NEXT execution channel: Terminal Codex, affected proof then continuation PR.

## White question checkpoint / shared native delivery — 2026-10-12

PROOF: new white/lower-corner exact-font matrix84 cells and no-JS PASS locally;
revised lifecycle/reduced reentry PASS both engines after awaiting actual Gallery
reinitialization before direct position assertions. Constant title/media gap PASS.
Physical Testimonials samples expose up to.937 first-word opacity difference
from current native progress: its event-driven RAF can lag the pacer, like GSAP.
DECISION / ACTIVE STEP: composition passes a scrollChanged port from the existing
pacer to the existing Testimonials owner. Synchronize only while nearby, cancel
its redundant pending RAF, render same native delivery; no duplicate controller.
Prove native/word agreement plus reverse into Gallery without premature field.
STATUS: PASS current scoped layout; BLOCKED_BY_MISSING_EVIDENCE final synchronized
journey, regression and CI pending. Existing full PHP remains FAIL.
NEXT execution channel: Terminal Codex, combined proof then continuation PR.

## Scroll proof / revised white question storyboard — 2026-10-12

PROOF: corrected desktop angular pacing and same-turn Gallery/native agreement
PASS Chromium/WebKit; compact390/768 aggressive wheel PASS both engines.
Compact test first sampled stale pre-resize observer state; waiting for actual
layout refresh and cards-motion readiness removes that initialization conflict,
without changing or relaxing flip assertions. Pose budget uses last rendered
angles; original Values/Gallery owners remain unchanged.
OWNER_ACCEPTED latest correction supersedes black-on-light intro: question white
on Gallery black, logical lower-start corner, exactly Gallery statement font
size/weight/tracking/leading. Begin after the Gallery sentence/media disappear;
fully sharp white text first, then upward fade/blur and gradual white field.
Maintain the title-to-first-media gap during their shared native upward travel.
ACTIVE STEP: render question over Gallery's existing empty final hold, without
covering any still-visible Gallery media/words; reserved Testimonials-only native
flow overlap, transparent before blackout. Then prove new journey/matrix/fallback.
STATUS: PASS scoped scroll checkpoints; BLOCKED_BY_MISSING_EVIDENCE revised
white intro and final combined proof. Existing full PHP71FAIL/75ERROR unchanged.
NEXT execution channel: Terminal Codex, revised Testimonials surface then PR.

## Pacing / GSAP observation checkpoint — 2026-10-12

FACT: revised title/OLD rows matrix84 locale-width cells PASS locally.
Updated physical coast proved315/296px ordinary impulse travel; prior candidate
213/209px. Aggressive phase travel is faster, but Gallery/native samples can
separate by .04048 progress (255px) because ScrollTrigger observes the pacer's
native write on a later tick. A first WebKit aggressive attempt FAIL remains
in logs; repeat passes do not explain or erase it. Local fixture server also
expired mid-suite; no-JS/lifecycle failures from that run are not product PASS.
DECISION / ACTIVE STEP: after each bounded native pacing write inside Gallery,
call the existing gallery trigger.update(), preserving its timeline and curves.
Require scene/native agreement on the same turn in aggressive tests; then rerun
all affected proof. No extra controller, cloned timeline or weakened assertion.
STATUS: BLOCKED_BY_MISSING_EVIDENCE final synchronized runtime gates pending.
NEXT execution channel: Terminal Codex, proof then continuation PR; no merge.

## Owner correction in progress — 2026-10-11

FACT: first candidate44b75206 pushed to feat/natural-scroll-testimonials;
owner reports scroll too slow/no perceptible inertia, late static question,
unwanted description and horizontal scroll chrome. Prior local PASS is
candidate-specific and does not certify the corrected experience.
OWNER_ACCEPTED: revised storyboard in the same bounded blueprint and issue100.
ACTIVE STEP: replace conservative per-word/universal frame limits with visual
phase budgets; explicit short velocity coast; Gallery-style word reveal then
upward blur with simultaneous white/media arrival; remove row scroll chrome.
Gallery/Values owners, original data, main and PR97/99 heads remain protected.
STATUS: BLOCKED_BY_MISSING_EVIDENCE corrected runtime/proof pending.
NEXT execution channel: Terminal Codex, implement owner correction and prove it.

## Natural scroll / Gallery–Testimonials — 2026-10-11

FACT: main cdfd30980516bbe2022fd0f8c12e64e4a613c8c3 freshly fetched;
PR99 7d020133 and PR97 5518756f still OPEN. Working tree began clean; retained
stash backup/gallery-before-scrollbar-merge. Branch feat/natural-scroll-testimonials
contains both original parents via merge e0b7931f; old branches/main untouched.
OWNER_ACCEPTED: issue100; current detailed brief and matching blueprint
blueprints/2026-10-11-natural-scroll-testimonials.md, IMPLEMENTING.
DECISION: no universal velocity cap. Ordinary wheel input gains2×; stronger
intent scales the bounded impulse. CSS/WAAPI uses actual remaining duration;
scroll-linked Values/Gallery/intro phases reserve14 movement segments for12
intermediate paints. Native scroll remains authoritative. Values1:1, original
GSAP choreography, media and geometry stay byte-identical to combined PR97/99.
Input release decays from actual delivered velocity, discards unused slow-phase
debt, stops within180ms, reverses immediately and preserves fractional travel.
WebKit root cause: delayed first RAF149–180ms crossed old145ms cutoff, dropping
accepted input before scrollBy. Synchronous bounded first delivery fixes it.
One performance.now clock also avoids a prior-frame RAF timestamp truncating
glide. Paint-stall200ms and real post-input glide proved on both engines.
Testimonials: Gallery black hold unchanged; enough light precedes black2–3-line
question; ID/EN start-left, AR start-right/Cairo. Existing21 disclosed sample
quotes/photos form OLD alternating2:1 tracks; keyboard/touch restores native row
browsing. Reduced/no-JS remain complete. Final white area; Article unchanged.
Release old Gallery-owned Testimonials font selector to the narrow AR adapter.
PROOF: diff, structure317<=200, build and Pint PASS; Node17 PASS; PHP scoped
16tests/259assertions PASS. Full345:199PASS/71FAIL/75ERROR, exactly the same
failure/error names as combined baseline342:196PASS/71FAIL/75ERROR. Full FAIL.
Chromium153/WebKit26.6: new pacing4 tests PASS; Testimonials6 tests PASS,
42visual locale/width cells per engine plus six switches, short/orientation,
200% text expansion, touch/keyboard, reduced/no-JS and synthetic lifecycle.
Gallery/Values11 distinct regression cases per engine PASS after restoring
missing local WebKit audio, MP4 demux and H264 plugins. Initial media error4
and failed logs retained; production media code unchanged. No relaxed assertion.
Three comparable headless1440x900 samples: baseline frame-p95 median33.2ms/
worst33.3ms; continuation16.7/16.8ms, zero long tasks and idle section writes.
These are local incremental measurements; GPU path/native-device/PSI/CWV unproven.
Durable proof, source hashes, raw logs and selected captures:
../../docs2/proof/natural-scroll-testimonials/proof.json.
STATUS: PASS local scoped UI/input; FAIL existing full PHP baseline;
BLOCKED_BY_MISSING_EVIDENCE final CI/native Safari/physical/speech/PSI/field CWV.
NEXT channel Terminal Codex: publish the reviewed continuation PR and verify CI;
keep main and original PR heads unchanged. No merge authorized.


## Homepage cinematic wheel velocity cap — 2026-10-11

OWNER_ACCEPTED: rapid wheel/trackpad input must not leap across About,
Program, Values flip/hold/native exit, or Gallery's opening/shrink/media phases.
Not an autoplay snap gate or timer per section: actual page-scroll velocity is
bounded, while original controllers and GSAP ScrollTrigger read native scrollY.
DECISION: one homepage-only (Landing V2 composition root) wheel pacer with
1680 CSS px/s frame budget (owner doubled previous 840 on 2026-10-11),
max 112 px outstanding and 145ms idle cutoff,
direction reversal discards stale debt. Respect scrollbar/programmatic jumps,
keyboard access, nested scroll, dialogs, browser zoom, lifecycle and reduced
motion. Touch is intentionally native pending independent mobile safety proof;
no external package or alternate scroll DOM. Issue #98, PR pending.
PROOF: unit normalization/burst/bounds/reverse/stop plus Chromium/WebKit
physical wheel browser evidence and existing Gallery/Values scoped regression.
STATUS: BLOCKED_BY_MISSING_EVIDENCE until CI, not a Lusion implementation claim.
## Gallery opening title–video equal gutters — 2026-10-11

OWNER_ACCEPTED: ONLY while the Gallery title and main video first rise
together, title-bottom→media-top vertical gap must equal the opening video's
left and right viewport insets (1:1:1), rather than the previous tiny stage
opening gap. Preserve all ten media and shrinking, GSAP pose/time curves,
main video width, title typography, Values→Gallery native 1:1 handoff,
background transition, reduced/static fallback and page-end handoff.
FACT: Gallery geometry sets openingX=(viewport-openingWidth)/2 but openingY
is only clamp(1.1vw, 6px, 16px); current h2/media distance is openingY.
DECISION: for enhanced Gallery, add ONLY openingX-openingY as measured
native-flow bottom padding of the Gallery header, before ScrollTrigger
calculates shrinkStart. Maintain opening media Y and all GSAP media tween
positions; on resize recalculate from current responsive media geometry.
Add direct ID/EN/AR Chromium/WebKit geometric assertions in existing Gallery
heading/scroll browser matrix, including several pre-shrink scroll positions.
Issue #96. Scope only Gallery CSS, timeline, lifecycle cleanup and tests.
STATUS: PR CI PENDING. No device or production visual proof claimed.

## Values–Gallery continuous native handoff — 2026-10-11

OWNER_ACCEPTED: screenshot #4 is the expected shared viewport. With constant
native scroll, Values four-card entrance/flip must respond immediately, and
upward exit must move at exactly 1 CSS pixel per 1 scroll pixel. The Gallery
title and opening video rise natively a measured responsive gap below actual
card bodies; blue/white decoration transitions gradually toward black.
Screenshots #1–3 (isolated Gallery/carts) are regressions, not the target.
FACT: PR #87 5e44eb4 owns Gallery geometry/ten media; PR #93 f39c7abd
replaces the spring and uses an inner sticky release that moves card bodies
natively. The Gallery parent-element geometry now resolves to that release
boundary. Isolated PR93 Chromium/WebKit cards/scoped-motion CI PASS.
DECISION: combine both historical branches without overwriting Gallery, keep
40% hold, three SVG path geometry, RTL/responsive/fallback and existing media.
Add an integrated card-body/title spacing and 1:1 travel/reverse browser gate.
Issue #94; integrated PR pending.
PROOF: no combined-runner/browser proof until fresh CI. Historic isolated
green checks cannot substitute for combined proof. Baseline npm audit FAIL.
STATUS: BLOCKED_BY_MISSING_EVIDENCE combined Gallery/Values/browser gates.
NEXT: run combined Chromium/WebKit CI, fix only reproduced integration bugs,
then publish to main with verified commit SHA.

## Gallery native spacing and gradual dark seam — 2026-10-11

OWNER_RAW: “judul galeri dan kartu ...jaraknya tetep ...bukan model muncul”; rough
70% screen height, dynamic across screens. Owner confirms Values card bottom to
Gallery title top. Remove white line in Gallery and gradually darken blue/type.
FACT: current heading visibility gate/reveal and90svh overlap create independent
appearance; data-gallery-dark instantly switches background and hides type.
GOAL: one native rise with measured gap; gradual reversible paint into black.
DECISION: replace Gallery heading gate with entry geometry measured from native
Values row release and available viewport/card height. Keep CSS typography and
close title/main gap; timeline alone owns darkening and decoration opacity.
IMPACT: Gallery files, integration browser assertions and blueprint only; Values
motion/geometry/source stays protected until authorized next PR93 correction.
BLUEPRINT: MAP-V2-18 latest owner correction, OWNER_ACCEPTED / IMPLEMENTING.
PROOF: prior9d2fa0bf CI Gallery/Values/headings PASS both engines certifies prior
storyboard only. Local native resize/scroll interruption remains under diagnosis;
pristine main passes identical Values lifecycle, Gallery source fails. No merge.
FACT new native-heading Chromium18 locale/tier cases PASS. Resize1535 fails
because responsive card-flow and entry-margin remeasure in separate frames.
DECISION: resize captures intent only, defers rebuild until Values measurements,
then compares two consecutive geometry samples before releasing the snapshot.
New native scroll cancels restoration. Event-driven settling, no timing timeout.
PROOF corrected resize: Chromium12 boundaries PASS; WebKit12 PASS on prior
settling source. Native scroll diagnostic: browser jumps6738→8969 before any
Gallery write or GSAP initialization; the first Gallery refresh captures8969.
Test-only native history restoration manual makes identical WebKit lifecycle
PASS80.85s. Earlier attribution to Gallery restoration was incorrect; a longer
page exposed the locale navigation restoration race in test setup.
DECISION: browser support waits for the actual native pageshow plus two paint
frames before selecting a new locale scroll target. Keep production history
behavior unchanged; repeat original lifecycle assertion without manual history.
STATUS: FAIL resize integration; new visual/browser proof renewing.
FACT native-title screenshot exposes a body-color strip when measured Gallery
margin is positive. This is the physical card/title breathing space outside both
section backgrounds, not a white SVG line. DECISION: Gallery-owned background
pseudo-element fills only that measured positive gap with its current seam color;
no spacer DOM, z-index override or preceding Values layout change.
PROOF pageshow-ready WebKit Values lifecycle PASS47.97s with native history
unchanged. Gallery Chromium composition27/27, heading18/18 and resize12 PASS;
media lifecycle fails after reduced→normal while preceding Values enhancement
is still rebuilding. A paired global refresh listener did not resolve it and was
removed. DECISION: Gallery readiness proof awaits restored Values line and actual
settled Gallery bounds before selecting a progress target; no product timing wait
or global refresh override. Synthetic preference paths still exercise real fallback.
PROOF latest composition: WebKit6/6 PASS, Chromium composition/heading/viewport
5/6 PASS; media preference assertion raced preceding enhancement. Awaiting
measured readiness fixes focused Chromium media lifecycle1/1 PASS2.73s.
Native pageshow readiness fixes Values lifecycle1/1 PASS47.97s without manual
history. White gap paint visually reviewed. Final exact-source matrix/CI pending.
GAP: current Values transformed exit displaces visible card bodies from their
native slots. Gallery native spacing is implemented; physical body/title distance
requires the already-authorized PR93 card-response correction. Do not certify
that seam or merge Gallery until actual bodies satisfy the new owner gap.
PROOF combined source7e0827ea: actual card-body/title gap PASS36 locale/tier
profiles Chromium/WebKit; native base gap525–712.5px, <=11.02px existing float.
Visual review still shows a white curve above the incoming title at early entry.
DECISION: fade the SVG during the measured title header inset, completing before
title enters the viewport. Blue and type retain their longer gradual darkening.
No SVG geometry/draw/controller changes. Exact combined white-free captures renewing.
NEXT channel Terminal Codex: publish Gallery checkpoint, take over existing PR93
for native card response, then certify the combined physical seam and gated merge.



## Gallery title after Values exit — 2026-10-11

OWNER_RAW: title currently appears before cards rise; begin title only when cards
have nearly left, with15–20% of body remaining. Accepted as latest scope.
FACT: shared heading currently starts solely at heading top<88vh, independently
of Values spring; prior settled captures still show most card bodies at entry.
GAP: this viewport-only reveal permits collision on slow and fast scroll.
DECISION: Gallery-owned gate reads actual card bounds at their clip boundary,
allows reveal at<=20% remaining, hides it again on reverse. Keep layout, native
title/main gap, dark paint timing, all media choreography and Values owners.
Blueprint MAP-V2-18 amended OWNER_ACCEPTED / IMPLEMENTING.
PROOF on pre-integration source: Chromium6/6 and WebKit6/6 PASS; actual
reveal witness<=20% remaining. New main integrated by owner/AI Web without
reverting: merge d3108694, HEAD ac22aeef, stash backup retained. Base now
main dae40c14 (scroll indicator + Values hold40%); PR93 exit-speed work separate.
FACT integrated CI38129531132: all27 Chromium composition profiles and heading
PASS, resize FAIL at1535x500→600: progress.52→.7065. Local trace proves Values
flow height3000→2250 after Gallery resize measured its scroll boundaries; later
refresh shifts Gallery start750px. Gallery media/Values source owners unchanged.
DECISION: Gallery observes preceding-world height, preserves its last progress
only while measured geometry matches, performs the supported global refresh
after reflow before restoring Gallery progress. Individual refresh in GSAP3.7.1
retains shared scroll.rec and later restores old scroll; global refresh clears it.
PROOF focused integrated resize: Chromium/WebKit PASS12 boundary/short profiles;
no errors or Values source edits. Full final integrated matrix renewing.
PROOF final integrated local: Chromium6/6 (104.11s), WebKit6/6 (213.14s) PASS
on corrected source, raw integrated logs and SHA256 ledger in proof/gallery-v2.
Full PHP latest-main comparison336→342: same71FAIL/75ERROR identities,
6 additionalPASS/46assertions; full baseline FAIL. Structure312/build/Pint/diff
PASS. Protected Values/main scroll indicator source unchanged; stash retained.
CI38130228969 on2b0bf545: Gallery PASS both engines (8 tests per engine);
heading38130229009 PASS. Values38130228955 Chromium PASS; WebKit12PASS/
2FAIL due ResizeObserver loop warnings on card and fallback resize. Previous
ac22aeef Values CI38129531135 PASS both engines, proving introduced reflow
refresh writes inside observer delivery conflict with Values measurement.
DECISION: coalesce refresh into one event-driven animation frame after observer
delivery; cancel on suspend/dispose. No continuous loop or Values source edit.
Owner next task accepted: take over PR93 after Gallery completes, unify Values
entry/flip/exit response without spring; existing PR93 work preserved.
Onad67aa9f, Chromium local10/10 PASS (Gallery6+Values4); WebKit ongoing.
CI38131051220 Chromium PASS; WebKit stops on stale last-strand80% assertion
at1440 after six width profiles. Owner explicitly superseded line-based title
entry with actual card-body15–20% gate; new heading witness already certifies it.
DECISION: replace obsolete assertion with actual visible-body/held-heading check
across all27 profiles; require visible completed heading after actual exit.
Local ad67aa9f: Chromium10/10 PASS; WebKit9/10, no observer-loop warnings,
but fallback lifecycle times out waiting for active Values after locale/resize.
Initial interpretation: generic reflow restoration could also move scroll during
initial Values enhancement. Later diagnostic proves the actual remaining timeout
was an explicit viewport resize followed immediately by a new scroll target.
Viewport1440x900, desired Values+1500px; observed Values top-3730px and
Gallery progress.2978: resize restoration reclaimed old Gallery position.
DECISION: preserve progress only for an explicitly captured viewport resize;
ordinary preceding-content reflow refreshes bounds without moving scroll.
Resize/observer reconciliation exposes pending state for measured browser proof;
replace fixed350ms resize wait with actual settled boundaries after two frames.
FACT published9d2fa0bf CI: Gallery, Values and heading PASS both engines.
Local WebKit26.6 reproduces Values lifecycle native-scroll interruption on9d;
pristine latest main dae40c14 on port8021 passes identical test58.50s. Therefore
this is a Gallery integration defect despite scoped CI passing. The capture-phase
experimental rebuild regressed1535 resize and did not solve interruption; discarded.
DECISION: capture only native resize intent before other handlers, rebuild in
normal resize delivery after Values handlers, restore captured progress only if
native scroll has not been interrupted. Preserve native position around global
refresh and cancel deferred resize restoration when a new scroll target arrives.
No Values product changes, private GSAP writes, timer delay or continuous loop.
STATUS: FAIL native-scroll interruption; source and browser proof renewing.
NEXT channel Terminal Codex: prove bounded Gallery resize-intent correction.

## Gallery V2 final owner correction — 2026-10-11

OWNER_ACCEPTED: MAP-V2-18 current storyboard; commit49742cdc, PR87 OPEN.
Main445fbf92 fetched before publication. Large white title, early black handoff,
linked title/main native rise; centered shrink at stage-top boundary, secondary
media approach from far below, first clear word at assembly, sequential reveal.
All blur/fade over last bottom edge100vh→50vh, then black hold. No pause UI;
automatic looping with at most2 visible decoders and hidden/reduced lifecycle.
Values product source remains unchanged; latest explicit background request
permits Gallery-owned preceding-world black/type-visibility seam state only.
PROOF: Chromium5/5 and WebKit5/5 browser tests PASS on latest product source,
ID/EN/AR ×9 representative widths;12 short-screen/boundary cases; reverse,
resize, native wheel, real playback/fallback, noJS/reduced and disposal.
Geometry56 cases, structure309, build, diff and Pint PASS. PHP6tests/46assertions
PASS; full342196PASS/71FAIL/75ERROR matches main336190PASS/71FAIL/75ERROR
identities exactly. Full PHP and dependency baseline FAIL, no lock changes.
Historical captures certify older storyboards only; latest proof is being replaced.
CI38117850566 on49742cdc: Chromium PASS; WebKit4PASS/1cancelled at420s
file limit. Artifacts show EN/ID and AR390 completed; no assertion failure.
Heading38117850572 PASS both engines; Values38117850614 still pending.
DECISION: run each locale in a fresh bounded process, preserve all27 profiles
and phase captures; record per-locale JSON and viewport timing.
FACT accessibility-tree inspection: animated statement paragraph exposes no text
because all visual words are aria-hidden and paragraph aria-label is ignored.
DECISION: add one semantic sr-only sentence; retain visual word choreography.
Values38117850614 now PASS14/14 per engine. CI on8b97c7e6 pending.
PROOF correction: Chromium5/5 (69.10s), WebKit5/5 (145.13s) PASS; statement
asserted in all3 locales. Accessibility tree/expanded geometry/keyboard focus/
touch18 cases PASS; equivalent200% geometry, not native menu zoom or speech.
No visible/layout/motion changes. Source SHA256 inventory in verified-source.json.
STATUS: PASS latest local scoped; BLOCKED_BY_MISSING_EVIDENCE final scoped CI.
Native Safari/physical devices/native BFCache/reader speech/Lighthouse100/field
CWV certification is not claimed. Blueprint IMPLEMENTING until final proof.
NEXT channel Terminal Codex: finish durable visual proof and scoped CI; gated merge.


## Gallery V2 — 2026-10-11

OWNER_ACCEPTED: MAP-V2-18, Gallery after Values, ten real media with one scrub
timeline, then populated existing sample Testimonials. Issue86; branch
feat/v2-scroll-gallery; main baseline445fbf92. Protected section owners unchanged.
FACT: Chromium/WebKit phase matrix and media lifecycle initial runs PASS;
resize regression traced to prior global refresh updating progress before Gallery
handler. Fixed by preserving progress from the last viewport measurement.
PROOF: docs2/proof/gallery-v2; PHP six focused tests PASS; full suite failure/error
test identities identical to isolated main (71FAIL/75ERROR), six additional PASS.
STATUS: PASS initial scoped proof; FAIL historical full PHP baseline;
BLOCKED_BY_MISSING_EVIDENCE final CI and broader performance/native
Safari certification. Blueprint IMPLEMENTING.
PROGRESS: five browser tests per engine PASS, including short-height/resize.
PR87 OPEN. First CI38106375552: Gallery Chromium PASS, WebKit FAIL scroll
progress timeout after resize; Values suite counted all page triggers (2) instead
of its own trigger (1). Test assertions now scope Values id; scroll sampling
refreshes geometry and reconciles native scroll, matching existing Values helper.
No Values product source changed. Commit4b0024c3; integrated rerun pending.
NEXT channel Terminal Codex: verify corrected CI; merge only scoped PASS.


## Values desktop card hold pacing — 2026-10-11

OWNER_ACCEPTED: desktop four-card completed hold is ~40% of its prior
native-scroll distance; no timed autoplay, skip, or interaction change.
Issue #90; branch fix/values-desktop-hold-40pct; base main 3e082555ac7c1474eb3972d135659194e3e54450.
FACT: all card fronts settle at 0.308, old exit begins 0.895,
old hold interval 0.587; desktop original card track end 490svh while
Values/SVG field is 500svh. Compact flow uses a separate visibility path.
DECISION: remap desktop progress through the 0.4 hold interval while
preserving existing source card pose/flip/exit curves; shorten enhanced
non-flow desktop card track to 365svh and SVG/section field to 375svh.
SVG path coordinates, topology and GSAP scrub controller are unchanged;
no-JS, reduced, compact, and fallback fields remain at baseline.
PROOF: publication is not runtime proof. Run focused unit, legacy
card-fidelity and line/browser CI, source check, build, PHP regression;
npm audit baseline may fail from unchanged dependency advisories.
STATUS: BLOCKED_BY_MISSING_EVIDENCE until scoped proof and CI reports.
NEXT channel GitHub CI / owner-local visual verification of scroll pacing
after scoped browser gates, then record measured differences.

## Homepage V2 passive scroll indicator — 2026-10-11

OWNER_ACCEPTED: Lusion-inspired slim right-side scroll rail, display-only, no
click/drag jump; visible while scrolling and fades over 2 seconds after idle.
Blueprint/scope and acceptance: GitHub issue #88. Scope is Homepage V2 only.
FACT: V2 uses landing.index Blade, css/index.css and js/index.js; no existing
scroll indicator owner. Original main at audit: `445fbf92fa60160af92dc40c5195a925e83b2a4d`.
DECISION: dedicated small CSS/JS owners, native scrollbar suppressed only
after enhancement mounts; no-JS preserves native scroll. Native input, anchors
and keyboard unaffected. Idle threshold 150ms followed by CSS fade of 2s.
PROOF: source publication and focused checks pending review; complete
Chromium/WebKit, PHP suite, performance and six-tier verification not yet run.
STATUS: BLOCKED_BY_MISSING_EVIDENCE full DOD. The feature must not be called
fully PROVEN solely from a GitHub commit/merge.
NEXT channel owner/local terminal: run the prescribed repository and browser
matrix proof against the merged main, then update this ledger with evidence.


## Values soft hair curves — 2026-10-10

OWNER_ACCEPTED: replace rejected zigzag with three floor-like strands with sideways sweeps and soft S
curves and exactly one crossing. Geometry-only correction; heading/cards protected.
FACT: previous cubic joins reverse tangents. Replaced by three tangent-continuous
paths with soft S turns and staggered independent scroll drawing.
Blueprint: ../../docs2/blueprints/heading-three-lines-v2.md owner correction.
PROOF: geometry4tests PASS (continuous tangents, no self-crossings, one pair crossing,
left/right tips);
isolated Chromium SVG renders PASS at360/390/640/768/1024/1280/1440/1536/1920.
Latest floor-like640×1800 preview inspected: /tmp/schoolai-floor-hair-curves.png;
owner rejected the initial vertical version before merge; latest third tip exits
right, first/second left, as explicitly requested.
Diff/structure299/build PASS. PHP39PASS/297errors: SQLite/GD/legacy-path prerequisites
unavailable. WebKit local launch missing libicu74/libxml2/libflite1.
Scoped browser CI38046001188 PASS in Chromium/WebKit on6ec40a2d, latest floor-like
geometry including the right-hand third tip. PR85 MERGED aa21cfeb; issue84 CLOSED.
Full historical cards suite38046001202 still pending at publication; dependency
baseline remains FAIL. No native Safari, performance or full PHP acceptance claim.
STATUS: PASS scoped geometry/browser; FAIL dependency baseline;
BLOCKED_BY_MISSING_EVIDENCE full PHP/native Safari/performance certification.
NEXT channel owner/local terminal: inspect the merged floor-like curves visually;
no further product source change is active.

## Program/Values headings and three lines — 2026-10-10

FACT: current main b85790f2 includes merged PR83 (f4d4a636); issue82 CLOSED.
Accepted blueprint: ../../docs2/blueprints/heading-three-lines-v2.md.
Program waits for both760ms reveals, then shifts the lower line for760ms;
Values uses900ms for each stage. Two-line RTL mirrors; one-line AR only reveals.
Three SVG paths have one geometric crossing and one shared scrubbed controller.
PROOF: focused Chromium/WebKit CI run38009783546 PASS; full Values Chromium
PASS. Full Values WebKit run38009783595 finished13PASS/1FAIL: heading lifecycle
assertion "no horizontal movement during the900ms reveal". Root cause unresolved;
focused success does not waive this regression. Dependency audit remains FAIL.
Local verification at b85790f2: diff/structure299/build PASS; php artisan test
39PASS/297errors,336tests/171assertions. Missing SQLite/GD and legacy source paths
block full PHP proof in this environment; no source changed during verification.
STATUS: PASS focused motion/geometry; FAIL full WebKit/dependency gates;
BLOCKED_BY_MISSING_EVIDENCE full PHP runtime prerequisites and native Safari.
NEXT channel Terminal Codex: reconcile the full WebKit heading lifecycle failure
with the passing focused run before declaring overall acceptance PASS.

## Values OLD fidelity / autonomous heading — 2026-10-09

Active owner request supersedes historical Values deferrals. Main2b879e94;
branch fix/values-old-fidelity-heading; publication record PR79.
Blueprint ../../docs2/blueprints/values-old-fidelity-heading.md OWNER_ACCEPTED /
PROVEN for scoped local checks. Evidence, screenshots and explicit limitations:
../../docs2/proof/values-old-fidelity-heading-status.md.
FACT: audited OLD and V2 owners; ported OLD geometry/type/front/back and pure
spring/deck/fan/flip/exit/float into V2's existing runway. Original ID/EN/AR copy.
Heading waits for both900ms reveal promises before its fixed880ms one-shot slide.
PROOF: local Values24runtime tests and4OLD comparisons PASS; build/structure298/
diff, PHP13tests264assertions, JS11 PASS. CI merge gate requires both engines.
Full PHP exact baseline parity:190pass/71fail/75error; zero new failing names.
Unchanged npm audit3 findings remains FAIL. Protected production owners unchanged.
WebKit overflow and mirrored backfaces corrected within card ownership. Short
heights,200% text, missing capabilities, reduced motion and lifecycle covered.
Headed Radeon840M profiles (3samples): p95 median16.7ms at390px CPU4× and1440px
CPU1×; worst p9516.8ms. Headless software desktop50.1ms versusbaseline33.4ms;
software60fps budget FAIL, not hidden by the hardware result. No device/CWV claim.
STATUS: PASS scoped local behavior/fidelity; FAIL repository baseline/software
frame budget; BLOCKED_BY_MISSING_EVIDENCE native Safari/device/field certification.
CI c95f6542 / run37993186545: Chromium PASS and WebKit PASS (18tests each).
Compact fidelity samples await native scroll and foreground paint; both engines
also passed the final isolated compact rerun after environment restoration.
NEXT channel Terminal Codex: merge PR79 after the documentation-only head check;
PR79 records the merged SHA. No new surface authorized.

## ID Program heading horizontal timing — 2026-10-07

OWNER_ACCEPTED: one behavior only, ID horizontal760ms→1200ms; vertical760ms,
gap/displacement/easing/EN/AR/cards/detail/Header/About/Values/line protected.
The exact owner request is the bounded accepted blueprint; no architecture change.
FACT/EXECUTION: horizontal duration now reads a narrow ID locale token with the
existing760ms duration as fallback. Two CSS owners and the focused heading test
changed; other product source hashes are identical to the task-start snapshot.
PROOF: Chromium153/WebKit26.6 focused heading5tests PASS, normal ID/EN/AR at
390/768/1440, reduced tiers, no-JS and reverse/reentry. ID1440×900 native CSS
sequence13frames: horizontal1200ms, vertical/opacity760ms, same editorial easing,
final187.2px. Settled ink gap25.640625px equals the prior measured gap exactly.
Detail source/GSAP hashes unchanged; actual kinetic open3.905s/close3.642s,
Back/focus restoration PASS. No detail timing setting changed.
Diff/structure277/build PASS; JS3tests PASS; PHP Program9tests/163assertions PASS.
Full PHP332:186PASS/71failure/75error,1644assertions; failure/error name sets
identical to Map10 baseline, no new failures. Full repository remains FAIL.
Local proof: /tmp/program-id-heading1200/{frames,heading-tests.log,detail-and-gap.json,
protected-source.json,php-summary.json}. No native Safari/device certification.
GAP: rapid-resize white patch remains BLOCKED_BY_MISSING_EVIDENCE; no patch.
GIT: fetched main a44d484f; local branch feat/home-v2-about HEAD08039bba.
Owner requested issue/PR/main push, but main lacks the uncommitted About/Program
V2 baseline and GitHub CLI is not authenticated. Publication scope clarification
is pending; no unrelated baseline staged and no commit/push/merge performed.
STATUS: PASS scoped duration correction; FAIL full repo;
BLOCKED_BY_MISSING_EVIDENCE publication baseline scope and resize-paint cause.
NEXT channel owner/local terminal: resolve publication baseline scope and GitHub
authentication; do not infer permission to publish all pre-existing local changes.

## Bounded menu / heading correction — 2026-10-07

OWNER: exactly3 targets; desktop open menu one light field/dark text, Latin
heading visible gap≈one third, section entrance760ms. Supersedes Map09's Hero
open transparent contract and ID5800ms travel. Main fetched a44d484f; branch
feat/home-v2-about HEAD08039bba unchanged. No commit/push/merge.
FACT/ROOT: headerSurface excluded desktop open; old shared token lights Header/
panel. Panel already starts at Header bottom72px; Hero-open strip4320/8640white
before, all8640after. Current responsive logo38 at1440,48 at1920 preserved.
EXECUTION:5product files only; state/open-rendered closing and one surface token;
Latin leading.9→.815,gap.12→.04em,mask padding.08→.02em; AR single line intact.
Vertical900ms and delayed EN1450/ID5800ms→one760ms editorial entrance. Cards/detail/
GSAP/architecture protected. No new plane/controller/geometry/scroll engine.
BLUEPRINT: ../../docs2/blueprints/menu-heading-visual-correction.md OWNER_ACCEPTED/
IMPLEMENTING, no active code step; not full-DOD PROVEN because gates/gaps remain.
PROOF:4engines84menu states,48heading ink/mask cells,1225opening/closing frames
PASS;36join captures full-white, hover/top/close/scrolled/rapid/visible-open.
Heading gap1440 EN73.875→24.641,ID74.875→25.641px,font172.8px unchanged; Firefox
subpixel serialization accounted. Existing heading36normal/180reduced/18no-JS/
3reentry,nav216tier/locale/keyboard/resize +18no-JS,menu36tone/media PASS.
21focused browser tests +2baseline/menu-only PASS; pure JS12 PASS; PHP27/369 PASS.
Diff/structure277/build/Pint PASS. Full PHP332:186PASS,71failure,75error,1644
assertions; all failure/error names identical Map09 baseline. Repository FAIL.
PROTECTED:772task-start sources,763unchanged,9authorized source/test changes,
2new test/helper;386legacy identical. About/Hero/cards/detail/media/content/
anchors/cursor/Header dimensions/controller/media/accordion/AR EN adapters intact.
GAP: native Safari/device certification absent. Decorative paint white patch
appears in fast-resize captures before and after; isolated stable captures clean.
Cause unproven; no speculative hide/selector patch. Closed native details may
retain layout rects; CSSOM browser-only hide control did not change isolated paint.
PROOF: ../../docs2/proof/menu-heading-status.md and menu-heading-gates.json.
STATUS: PASS three scoped contracts; FAIL full repo; BLOCKED_BY_MISSING_EVIDENCE
native Safari/decorative paint cause. No Values/line or unrelated remediation.
RECHECK: same owner request received again; source already matches accepted gap/
760ms/menu contracts. Fresh4engine84menu/48heading cells PASS, JS12/PHP27/gates
PASS; full PHP same failures/errors.774source hashes identical, no additional
code edits and no second gap reduction. Proof menu-heading-confirmation.json.
NEXT channel owner/local terminal: review three corrections; paint-after-resize
needs a separate accepted scope if pursued. No active implementation step.

## Nav timing / Program locale correction — 2026-10-07

FACT/OWNER: nav text follows its actual active base field; ID heading distance/
duration4×, EN distance2×, AR displacement0. Main freshly fetched a44d484f;
branch feat/home-v2-about HEAD08039bba unchanged. No commit/push/merge.
BLUEPRINT: ../../docs2/blueprints/nav-type-final-polish.md OWNER_ACCEPTED/IMPLEMENTING;
not full-DOD PROVEN because repository/native-device gates remain.
EXECUTION: Header isolated base layer and one data-surface owner for fill/color;
existing48/24/Hero-open policy retained. Exact earlier PC symptom not reproduced;
source/lab prove the owner-confirmed field/color contract, not a device diagnosis.
AR decorative leading1.35→.75 from old; semantic1.35 retained. No copy/font/media/
card/detail engine changes. ID5800ms/EN1450ms after900ms reveal; AR no horizontal.
PROOF: heading4 engines36 normal,180 reduced,18 no-JS,3 reentry PASS. Type baseline/
after6 profiles each,36 wheel trials per phase: AR visible4/4/5→8/8/8,20 total,
no long tasks, page JS heap~2.33–2.35MB unchanged; not physical/GPU RAM. Kinetic AR
12 normal/4 reduced-resize PASS: same DOM, cleanup/focus/Back/Escape/anchors/scroll.
Nav216 tier/locale cells,36 tone/media,18 no-JS,6 mobile touch profiles PASS;
58 sampled frames align field/labels/glyphs/chevrons. Rapid/keyboard/reverse/media
failure/reuse,36 Program text-expansion cases,Header language/Sound PASS. WebKit
normal environment restored in isolated /tmp media libs; no product workaround.
GATES: diff/structure277/build/Pint PASS; PHP focus27/369 and pure JS18 PASS.
Full PHP332:186 PASS,71 failure,75 error,1644 assertions; no changed failure/error
names against prior baseline. Full repository gate remains FAIL.
PROTECTED:769 task-start sources:754 unchanged,15 authorized source/test changes,
3 new tests;386 legacy files unchanged. About/Hero/cursor/Sound/Language/assets/
lang/DB/presenters remain. Current artifact list and report are durable.
PROOF: ../../docs2/proof/program-third-status.md and program-third-gates.json.
STATUS: PASS scoped local corrections; FAIL full repo; BLOCKED_BY_MISSING_EVIDENCE
physical Redmi12/Safari/total RAM/native zoom/screen reader/100 scores/field CWV.
NEXT channel owner/local terminal: review local result; no active code step.
Values/blue Values transition/future line remain deferred and require new scope.

## Program heading + navigation correction — active 2026-10-07

FACT/OWNER: lower Program line moves inward after reveal, not by scroll. Blue
transition belongs to deferred Values. Desktop transparent Hero nav stays white
when submenu opens; white bar owns dark main labels. Center Latin chevron,
Inter/Cairo sources,2× submenu speed and prepared/reused media requested.
Main fetched a44d484f; feat/home-v2-about HEAD08039bba; no publication.
ROOT: open+scrolled share tone selector;220ms color lag; underline reservation
offsets chevron;1440ms accordion; lazy closed-details media; AR Header lacks Cairo.
BLUEPRINT: ../../docs2/blueprints/nav-program-polish.md OWNER_ACCEPTED/IMPLEMENTING.
PROGRESS:20 browser tests PASS:36 normal heading cases,180 reduced tier/locale
cases,18 no-JS heading cases,3 reentry cases;216 Header tier/locale cases,
36 tone/media cases;6 touch/mobile locale profiles with Program detail/Back,
orientation/reduced, slow/failed media and keyboard/reversal checks.
Reduced heading transition conflict removed at owner; final pose follows width
without animation. Native repeat-opening image node/src/request counts stable.
Inter/Cairo Header and localized dictionary labels proven. Program/Values blue
transition explicitly deferred; no Values/line/GSAP heading/controller coupling.
GATES: diff/structure277/build/Pint PASS; focused PHP27/369 + Gallery1/11 PASS;
pure JS16 PASS. Full PHP332:186 PASS,71 failures,75 errors,1644 assertions;
no new failing/error names against program-feedback baseline. Exact copy/query/
route Gallery checks retained while moving literal labels to language ownership.
PROTECTED:762 baseline source files checked;13 authorized existing files changed,
749 unchanged. About/Hero/cursor/Sound/Language/media/legacy retained.
PROOF: ../../docs2/proof/nav-program-status.md and nav-program-gates.json.
GAP: owner supplied production URL/Redmi12; read-only old production audit had
CSS200/no reproduced overflow. It does not explain the physical-device failure.
STATUS: PASS local surface contracts; FAIL full repository gate;
BLOCKED_BY_MISSING_EVIDENCE for physical Redmi12/iOS/real zoom/screen reader.
NEXT: no active code step; local result ready for owner review. No publication.

## Program visual correction — active 2026-10-07

FACT: owner rejects missing background type/color, tiny corners, hover underline,
heading position and absent reverse fade. Main freshly fetched a44d484f; branch
feat/home-v2-about HEAD08039bba. Type is inside closed dialog; IO was once-only.
GOAL/DECISION: one shared type DOM with Program-only home and modal lifecycle,
Codrops-based fluid radius, CSS slight hover enlargement, reversible IO/CSS.
BLUEPRINT: MAP-V2-07 correction OWNER_ACCEPTED/IMPLEMENTING; additional owner
meaning remains unresolved. EXECUTION: shared type viewport returns to Program
home after dialog; fluid8–12/12–17 corners, small CSS hover scales, header90%,
reversible IO formation and discrete scrollend reconciliation for proven fast-jump
gap. Detail white/light-blue fades700ms; background entry/exit masks fade spatially.
PROOF:28 browser tests PASS:228 layout/480 reduced details/36 normal kinetic/
36 visual/36 expanded-text cases;16 pure Node,PHP focus23/291,build/structure276/
Pint/diff PASS. Full PHP328/182 PASS/71 FAIL/75 errors; same baseline names.
521/531 pre-correction sources identical; ten authorized sources/tests changed,
one new visual browser test. About/Header/Hero/locale/media/legacy protected.
STATUS: declared correction behaviors PASS; full repo FAIL; additional color
stage/horizontal heading meaning BLOCKED_BY_MISSING_EVIDENCE awaiting owner text.
Evidence ../../docs2/proof/program-feedback-status.md and program-feedback-gates.json.
NEXT channel owner/local terminal: explain desired color stage/heading motion
if different from the proven detail fade and source-based final heading inset.

## Program V2 migration — 2026-10-07

FACT: freshly fetched main a44d484f; local feat/home-v2-about HEAD08039bba.
Owner authorizes Program only; existing dirty About/Header work protected.
GAP: historical six-card docs differ from actual eight-card source; source wins.
Arabic heading has one line and is preserved. No content rewrite authorized.
GOAL/IMPACT/DECISION: independent fluid Program, IO/CSS heading/formation,
intent-loaded kinetic detail; no legacy shared scroll/Values ownership.
BLUEPRINT: ../../docs2/blueprints/homepage-v2-program.md OWNER_ACCEPTED/PROVEN
for declared Program profiles. EXECUTION: eight localized cards, fluid two/four
column staircase, Center Split and once-seen IO formation, native dialog with
intent-loaded kinetic adapter, semantic fallback and four stable future markers.
Seam masks About texture final12svh and resolves mint to white over18svh.
No About source changes, shared scroll owner, Values content or future line.
PROOF:228 layout cells/480 reduced details/36 kinetic cases on Chromium153,
Edge154,Firefox155,WebKit26.6;23 browser tests,Node16,PHP focus23/285 PASS.
Diff/structure276/build/Pint PASS. Temporary CLI SQLite/GD enables proper tests.
Full PHP328/182 passed/71 failures/75 errors; same failing names as baseline.
471/476 baseline sources identical; remaining five are authorized integration.
GAP: About ID label396px wide at390/200% text; Hero cold CLS~.55 occurs also
without Program in a browser-only counterfactual. Both owners remain protected.
STATUS: scoped Program PASS; repository suite FAIL; release certification
BLOCKED_BY_MISSING_EVIDENCE for native Safari/devices/screen reader/real zoom/
BFCache/PSI/field CWV. No whole-site performance or complete DOD claim.
Evidence ../../docs2/proof/program-status.md and program-gates.json.
NEXT: owner reviews local Program/screenshots; no new implementation channel.
No push/merge/main write; historical entries below do not define active scope.

## Desktop Sound alignment + water tap — 2026-10-06

Latest owner opens only Sound desktop visual/interaction scope. Main fetched
a44d484f; local feat/home-v2-about/HEAD08039bba; no push or merge.
Blueprint ../../docs2/blueprints/header-sound-feedback.md PROVEN for declared cases.
FACT: Sound font same size as nav but weight400 vs600 and different label baseline.
EXECUTION: share desktop control/label CSS metrics, remove Sound side padding;
transparent baseline reservation, no yellow underline. One temporary aria-hidden
CSS ripple on native click, pointer position/keyboard center, two faint concentric
rings; transform/opacity only, no new animation loop. Existing audio handler and
compact wave preserved. Hidden/resize/compact/reduced/pagehide/dispose clear it.
PROOF:33 locale/viewport cells, three Sound browser tests andnine regressions PASS;
Sound/menu15.2/600/y21.703/h28.594 at1920. Actual audio toggle, native Enter,
single/repeated node cleanup and canvas fallback PASS. Node14,PHP15/142,build/
structure262/diff PASS. Full PHP319/173 passed/71 failures/75 errors, no new names.
68 protected sources unchanged; compact wave implementation and audio port intact.
STATUS: scoped PASS; repository suite FAIL from pre-existing legacy debt.
Evidence ../../docs2/proof/header-sound-status.md. NEXT: owner reviews local result.

## About label / sharper media shadow — 2026-10-06

Latest owner asks only sharper shadow and slightly larger labels with a line.
Local feat/home-v2-about; main freshly fetched a44d484f; no push or merge.
Accepted bounded refinement appended to MAP-V2-05; only About CSS changed.
EXECUTION: reduced shadow blur/increased contrast, same physical right/down cast.
Label fluid15.2–17px; equal intrinsic CSS grid tracks match line to localized
text width, with native RTL direction. No content, layout or JS controller edits.
PROOF:54 wide story/18 menu/30 tier-locale cases; matching line/text widths,
stable centers, no overflow, native modal/network/lifecycle PASS. Nine browser
tests,Node14,PHP15/142,build/structure262/diff PASS. Native scroll-test target was
centered to avoid a fractional top clip selecting a different fully visible
preview; production observer remains unchanged. Full PHP319/173 passed/71 failures/
75 errors, no new names. Protected source hashes unchanged.
STATUS: scoped PASS; repository suite FAIL from pre-existing legacy debt.
Evidence ../../docs2/proof/about-label-status.md. NEXT: owner reviews local result.

## Fluid About typography / cursor-only mascot / directional shadow — 2026-10-06

Latest owner correction supersedes decorative mascot and previous type scale.
Blueprint ../../docs2/blueprints/homepage-v2-about-type.md PROVEN for declared cases.
Main fetched a44d484f; local feat/home-v2-about/HEAD08039bba; no push or merge.
FACT: former heading76/body18, wide gap24; decorative image independent of cursor.
EXECUTION: slightly lower fluid headline curve/weight680, body slightly larger/
darker with1.55 leading, fluid tighter gap and measure; no manual content breaks.
Remove side mascot DOM/CSS/data/config; keep global cursor unchanged. Two positive
physical X/Y shadow layers cast down/right from upper-left light; scale with screen.
PROOF: four composition andfive lifecycle/fallback browser tests PASS;54 wide
story/18 menu/30 tier-locale cases, fluid size progression, no mascot, alignment/
overflow/RTL/modal/lazy loading intact.68 protected behavioral/Header/Hero/locale/
cursor sources unchanged; JS bundle unchanged. PHP15/142,Node14,build/structure262/
Pint/diff PASS. Full PHP319/173 passed/71 failures/75 errors, no new failure names.
Evidence ../../docs2/proof/about-type-status.md. STATUS: scoped PASS; repository
suite FAIL from pre-existing legacy debt. Other-engine/physical/manual/PSI/field
remain unproven. NEXT VALID STEP: owner reviews local same-viewport result.

## About visual composition / Header scale — 2026-10-06

Latest owner prompt accepts engineering and opens CSS composition scope, including
Header geometry and per-story base colors. Read-only lifecycle/locale/observer/
Hero owners remain protected. Main freshly fetched a44d484f; local feat/home-v2-about.
Blueprint ../../docs2/blueprints/homepage-v2-about-polish.md PROVEN for declared cases.
FACT:1920x1080 Header108/logo64/media761.609x428.391; center mismatch93.617px.
EXECUTION: shared Header72px cap; desktop logo38–48; dropdown cap352; shared usable
story/sticky stage height; larger square16:9 display; 76px headline at1920; quiet
12% geometry33 texture. Cream/sky/mint base colors transition700ms with CSS.
Owner clarified decorative mascot: existing cwo2 anchored outside media at gutter
center, mirrored by RTL CSS; global pointer cursor behavior unchanged.
PROOF:1920 composition PASS, frame873.094x491.109; copy/media same center (<.02px).
54 localized wide story cells,18 menu geometry cells,30 tier/locale cells PASS.
Nine browser tests total: four composition/Header/color plus five existing
lifecycle/fallback cases. CSS color interpolation700ms, reduced0s, static texture;
mascot anchor/RTL, native menu/language/sound, modal/reset and lazy network PASS.
PHP15/142,Node14,build/structure262/Pint/diff PASS. Full PHP319/173 passed/
71 failures/75 errors exactly match prior baseline; no new failures/errors.
65 protected lifecycle/Hero/locale/Header-DOM sources unchanged; JS bundle unchanged.
Evidence ../../docs2/proof/about-polish-before.json and about-polish-after.json.
STATUS: scoped PASS; repository suite FAIL from existing legacy references.
NEXT VALID STEP: owner reviews local same-viewport before/after. Other-engine/
physical-device/manual/PSI/field results remain BLOCKED_BY_MISSING_EVIDENCE.
No push/merge/publication authorized or performed.

## Homepage V2 About — 2026-10-06

Owner execution prompt opens About scope and supersedes the historical Hero-first
gate. Main fetched via HTTPS: a44d484f; established V2 source: 08039bba on
feat/home-v2-hero. Local execution branch: feat/home-v2-about; no publication.
Blueprint: ../../docs2/blueprints/homepage-v2-about.md, OWNER_ACCEPTED/IMPLEMENTING.
FACT: About absent; five intended missions belong to home_parity.
EXECUTION: dedicated localized adapter/presenter, configured derivatives,
geometry33 static repeat, natural stories/IO, stable CSS sticky two-layer stage,
narrow media→copy, single preview playback, native About/Mission dialog unloading.
PROOF: focused PHP15/140 and Node14 PASS; Chromium30 width/locale cells and
desktop/mobile playback, opacity readiness, network, Escape/focus/unload,
hidden-document pause/resume PASS. Five browser tests also cover Arabic narrow
real pointer gestures, short height, text expansion and degraded/no-JS fallback.
Build/structure/Pint/diff PASS. About blueprint PROVEN for declared scope.
Full PHP:319 tests/173 pass/71 failures/75 errors; identical failure/error names
to correction-php.json. No new failures. Evidence: ../../docs2/proof/about-*.json.
STATUS: scoped checks PASS; repository suite FAIL from existing legacy migration.
Cross-engine/nativeSafari/manual/PSI/field certification BLOCKED_BY_MISSING_EVIDENCE.
NEXT VALID STEP: owner reviews local About delivery; no publication requested.
Hero/Header/Menu/Cursor owners remain read-only; no main/remote mutation.

## Active nav-frame / Hero-action / slow-motion patch — 2026-10-05

Main fetched a44d484f; parent e8e27d1a on feat/home-v2-hero, PR64 draft.
Latest OWNER_RAW supersedes bar padding and portrait intrinsic rows.
Blueprint ../../docs2/blueprints/menu-hero-correction.md OWNER_ACCEPTED/IMPLEMENTING.
FACT/GAP: shared vertical S oversized bar, separate copy underlines, portrait row
reset and instant/320ms reveal. GOAL: cap nav and correct shared group/slots/motion.
EXECUTION: nav token10vh, centered capped bar, preserved side/media S and logo gap;
Hero H1/description/CTA one hover (PPDB one anchor), no underline; portrait four
quarter slots with unchanged media width, phone no-media/intrinsic unchanged.
1440ms shared state-driven motion, soft easing, compact height/desktop clip,
reversal and lifecycle cleanup; rendered panel projection holds Header theme
until actual close. Language/playback/Cursor/Sound behavior preserved.
PROOF:99 three-engine geometry/locale cases, nine centers,24extra heights, nine
Hero hover and nine normal motion cases, Edge smoke and regressions PASS.
Diff/structure255/build/Pint,Node10,PHP7/46 PASS. Full PHP FAIL:312 total/166 pass/
71 failures/75 errors legacy. Evidence ../../docs2/proof/header-nav-frame.json.
STATUS: scoped proof PASS; certification BLOCKED_BY_MISSING_EVIDENCE (physical
Safari/manual/PSI/field). Hero NOT CLOSED. Main unchanged, PR64 draft/no merge.
Publication verified: source `06bba10c1d539dda9cf0770f3222bf1fe2c403fc` pushed to
feat/home-v2-hero; PR64 updated/draft/unmerged, remote main a44d484f unchanged.
AGENTS/CLAUDE/composer.lock user work excluded. NEXT CHANNEL: owner/local terminal.
One NEXT: owner reviews nav height, Hero group, tablet type and slow motion.
Historical ledger below is not active scope.

Status: `HOME_RUNTIME_REFACTOR_ACTIVE / BASELINE_VERIFIED`
Updated: 2026-10-02
Repository: `Asyraf2003/schoolai`
Target branch: `main`
Historical runtime-source checkpoint: `1b79a2b3505f956ac9eccc0cce2f0fcf4bacae3b`

Durable references:

- current execution map: `handoffs/2026-10-01-home-runtime-execution-map.md`;
- current accepted runtime blueprint: `blueprints/2026-10-01-home-runtime-preparation.md`.

## Active publication checkpoint

MAP-03 is merged after green CI (#53): main
`c9f93c0d91de862c6351d259996707ad65d00597`. Its 86 browser cases and
18 Node contracts remain durable proof, not production certification.
MAP-04 merged after CI PASS (#55): main
`9ec739fac9be6cf62528178dd97ed13ef72a529b`. Its 86 browser cases and
25 Node contracts remain durable proof.
MAP-05 verified production build `088acb7e`: 33 executed Node contracts,
305 PHP tests / 3,504 assertions, structure 597, build 147, Pint/diff PASS.
86 Chromium/WebKit cases and three cold traces PASS. Card event reads 160 -> 0,
shared frame reads 8; three observed settled idle windows have zero shared work.
Existing motion formulas and local efficient clocks remain. Proof is in the
scheduler key of the durable JSON; timing variance is explicitly retained.
MAP-05 merged after final-head CI PASS (#57): main
`efe558fe1ccac7bf302f169e59526d6c4bd86e41` (fresh fetch + fast-forward).
MAP-06 browser proof found a pre-existing conflicting language-modal opener:
flag partial capture listener stopImmediatePropagation blocks canonical behavior,
so close has no saved focus/overflow. Executed rendered-script diagnostics show
canonical open never ran; only fallback dialog focus ran. Source is unchanged
from baseline; history 87bfb14c restored that fallback with flag appearance.
MAP-06A browser proof also recorded first-frame focus while dialog visibility
was hidden (Chromium, ID reduced motion, 1180px). Computed visibility gates focus; the existing visibility transition supplies
a retry, with cancellation on close/exit. Global reduced-motion duration also
transitions descendants inherited visibility; focus waits for visible flag
controls, and Tab excludes hidden controls (actual WebKit/Chromium proof). CSS visibility/motion stays unchanged.
MAP-06A source `fe0315eb` proof PASS: 54 Chromium/WebKit records plus 60 rapid
keyboard cycles; Node 40, PHP 305/3,506, structure 597, build 147, Pint/diff PASS.
All flag CSS/non-script markup are byte-identical to the prior main.
Exactly one NEXT: Terminal Codex publishes verified MAP-06A PR #60 after final-head CI.
Final MAP-06 resumes only after this prerequisite is verified/merged.
This map changes no production runtime/style/content unless new failure evidence
requires reopening its proven owner; such evidence must be recorded first.

## Current execution authority — 2026-10-01

The owner has authorized homepage runtime refactoring through verified Issue,
branch, PR and merge to `Asyraf2003/schoolai` main. The owner separately approved
baseline structure repair outside homepage (including reported admin/auth owners).
This current scope supersedes historical NEXT/stop instructions below.

Fresh fetched main is `ebdc0db5df9ca18df719c0d80269cfe7a000096a`.
Full SQLite suite PASS: 304 tests / 3,487 assertions. Focused homepage regression
PASS: 45 tests / 1,013 assertions. Build PASS: 133 modules, deferred 549.47 kB
spatial chunk warning retained. Diff PASS. Structure FAIL: 52 findings (19 line
limits, 29 unreferenced CSS files, three checksums and one import-order finding).
Historical G0 PASS is checkpoint evidence and does not certify current source.

Original baseline source/runtime confirmed interaction-driven Opening video hydration,
five-state cursor emotion/shake machinery, and coordinator promises that do not
wait for Vision assets/timeline or Program GSAP readiness. Current rendered
Testimonials/Articles and three Vision video previews supersede old disabled/
static-cover descriptions. The read-only audit froze this baseline; closed maps below supersede it.

Work follows the linked map; publication never substitutes for runtime proof.
MAP-00 read-only audit is CLOSED: three local Chromium 1440×900 runs reproduce
Hero hydration plus three Vision requests after first scroll. Two runs show
coordinator complete before Vision/Program enhancement readiness. Local FCP
median 816ms / worst 2,388ms; no production/decode/GPU/CWV claim.
MAP-00A CLOSED: structure PASS (592 files ≤200 lines), full PHP PASS
304 / 3,487, build PASS (142 modules), Pint/diff PASS. All 29 emitted CSS
entries are byte-identical to the original baseline. Dead CSS removal ledger:
`handoffs/2026-10-01-baseline-owner-audit.md`. Node fullscreen behavior test and
Chromium modal/bootstrap smoke PASS with zero runtime exceptions. The lost
locale-label closure found by smoke was repaired before publication.
MAP-00A published: Issue #46 / PR #47, main `bcc6d3876acb8c2dec904425d85fdcf0c0d776c7`, CI PASS.
MAP-01 CLOSED: executed Node 5 PASS, PHP 304/3,487, structure 591,
build 141, Pint/diff PASS. 72 final Chromium/WebKit locale/tier/motion cases,
real fullscreen/modal/error/native-pointer/zoom/resize/disposal PASS. Native
Chromium BFCache restored one cursor; WebKit history recreated one. Persisted
handler tests cover both. Emotion/shake and asset refs 3/4/5 retired; remote
objects untouched. Evidence: `handoffs/2026-10-01-home-runtime-proof.json`.
MAP-01 merged after CI PASS (#49).
MAP-02 CLOSED: shell-painted readiness independent of media; automatic active
video startup after shell, real frame/error states, reduced/hidden/offscreen and
BFCache safety. Node 10, focused PHP 9/228, full 304/3,488, structure/build/diff
PASS. Final 76 Chromium/WebKit cases PASS; all three traces play before input,
first scroll adds no Hero load. Local FCP 492ms median / 1,416ms worst; Layout
157.75ms / 587.85ms. Proof JSON contains declared profile and raw-trace hashes.
MAP-02 merged after green CI (#51): main `eecaf918ae4eb4422411a84a2dc9b862693bcc22`.
MAP-03 CLOSED: real first-preview/font/stylesheet/timeline preparation precedes
normal unlock. Access/deadline cancels late enhancement into static semantic
fallback; no-JS stays unlocked. Visible mask range owns preview playback.
Node 18, PHP 304/3,491, structure 593, build 143, Pint/diff PASS; final 86
Chromium/WebKit cases PASS. Three traces: Vision ready before unlock, no first-
scroll requests; FCP 612/1,008ms median/worst, Layout 117.004/383.435ms.
ACTIVE: publish verified MAP-03 (#53). NEXT CHANNEL: Terminal Codex.
NEXT: merge/sync then MAP-04 progressive section preparation.

- hardening handoff: `handoffs/2026-08-23-homepage-hardening.md`
- pre-Codex readiness: `handoffs/2026-08-23-pre-codex-readiness.md`
- Blade inventory: `handoffs/2026-08-23-blade-purity-inventory.md`
- CSS/JS/runtime inventory: `handoffs/2026-08-23-css-js-runtime-inventory.md`
- functional matrix: `handoffs/2026-08-23-functional-interaction-matrix.md`
- responsive/locale/degraded proof contract:
  `handoffs/2026-08-23-responsive-locale-degraded-proof-contract.md`
- H2-H7 execution packets:
  `handoffs/2026-08-23-h2-h7-execution-packets.md`

## Current phase

Pre-Codex discovery is complete. Facts, owner decisions, known debt, interaction
contracts, responsive/locale/degraded proof requirements and H2-H7 implementation
packets are durable.

`CODEX_READY` means delegation readiness only. It does not mean hardening is
implemented or certified.

Homepage visual polishing remains PAUSED.

## H1 gate

Published H1 source/test SHA:
`6e5c3ee690773ab138583e31c5dc695bbfa6bf9a` for renderer health and
`19a86d1600943ce858da248171d99a1afc7972c1` for handoff coverage.

Proven:

- renderer health is no longer tied to transient Gallery plane/end-CTA
  visibility;
- focused H1 contract: PASS, 1 test / 7 assertions;
- diff check: PASS;
- Vite production build: PASS with existing graphics warning.

Codex runtime gate on H1 source, Linux x86_64, HeadlessChrome 151,
1440 x 913:

- two slow forward/pause/reverse cycles and five rapid forward/reverse cycles;
- 302 sampled states with no fallback after ready, no invalid-frame error, and
  no unhealthy drawing buffer/context;
- visual checkpoints at early/middle/pause/Article/reverse show the Article
  surface covering the shrinking Gallery viewport with no `#071b18` exposure.

H1 is PASS. The fix moved transition coverage from the transparent Gallery
end-CTA owner to `article-handoff.css`; scale/timing, semantic DOM, Article
composition, and Gallery JS remain unchanged.

## H2 lifecycle gate

Published H2 source/test SHA:
`b10bcb7e044fe4bf3d345aef6120dff5f5b9c7d6`.

Proven on HeadlessChrome 151, Linux x86_64, 1440 x 913:

- one explicit Gallery lifecycle owns semantic/static/fetch/prepared/ready/
  active/suspended/disposed state and synchronizes DOM/accessibility classes;
- four offscreen/onscreen cycles, hidden/visible tab, persisted BFCache restore,
  context-loss fallback and repeated non-persisted disposal produced no
  contradictory state, runtime error, duplicate canvas, listener remount or
  unhealthy active context;
- reduced motion remained semantic `STATIC_READY` with no Three runtime request;
- the H1 slow/pause/reverse/rapid gate remained PASS across 302 samples;
- focused H2 contract: PASS, 1 test / 40 assertions; focused H1 regression:
  PASS, 3 tests / 61 assertions;
- production build: PASS, 142 modules, with the existing 549.44 kB graphics
  warning;
- full MariaDB suite: 214 tests, 200 passed, 9 known assertion failures and 5
  GD-unavailable errors; no failure points to the H2 lifecycle owner.

H2 is PASS. Gallery/Article choreography, scroll-clock ownership and Three
runtime selection remain unchanged.

## H3 scroll-clock gate

Published H3 source/test SHA:
`9b0eda2aa3651348ff66f77cdbf8dd9acf003818`.

Proven on HeadlessChrome 151, Linux x86_64, 1440 x 913:

- Gallery target/end/handoff progress is derived from current owned geometry;
  camera, plane opacity, heading and velocity retain the existing smoothed
  presentation clock;
- 33 samples across four end/handoff boundary positions, using slow/fast
  forward/reverse approaches plus deliberate pauses, produced one semantic
  signature per position with no link/class mismatch or pause drift;
- resize from 913px to 820px viewport height recalculated travel and preserved
  authoritative state without fallback, context failure or duplicate canvas;
- visual end-progress still varied across approaches while semantic state stayed
  fixed, proving presentation smoothing remains active;
- H1 runtime remained PASS across 302 samples and H2 lifecycle runtime remained
  PASS across observer, visibility, BFCache, context-loss and reduced paths;
- focused H3 contract: PASS, 1 test / 28 assertions; focused H1: PASS, 4 tests /
  154 assertions; focused H2: PASS, 1 test / 40 assertions;
- production build: PASS, 142 modules, with the existing 549.44 kB graphics
  warning;
- full MariaDB suite: 215 tests, 196 passed, 14 known assertion failures and 5
  GD-unavailable errors; no failure points to the H3 clock owner.

H3 is PASS. H1 coverage, H2 lifecycle, Article composition, Gallery visual
choreography and H4 runtime/dependency ownership remain unchanged.

## H4 graphics/loading gate

Published H4 source/test SHA:
`5836af2ac55f523594eba93bf9a8880729b87dba`.

Proven on HeadlessChrome 151, Linux x86_64, 1440 x 913:

- one sequential preparation coordinator completed Hero -> Program -> Values ->
  Vision -> Gallery -> Article -> Footer with no failed stage or runtime
  exception;
- normal motion requested only the project package Three graph; no production
  CDN Three request remained;
- reduced motion completed the same preparation order without requesting the
  Three package chunk or mounting Gallery before proximity;
- Gallery reached `ACTIVE` with one canvas, a healthy context and no GL error;
  explicit context loss returned to semantic `STATIC_READY` fallback;
- the proven Gallery proximity-mount gate remains in place, so early code/runtime
  preparation does not create an offscreen renderer or continuous loop;
- initial `welcome.js` output fell from 40.66 kB / 12.22 kB gzip to 16.18 kB /
  5.09 kB gzip;
- the deferred Three package chunk is 534.39 kB / 134.00 kB gzip versus the
  pre-H4 549.44 kB / 138.83 kB gzip spatial chunk; the existing >500 kB warning
  remains visible and its threshold was not raised;
- focused H4 contract: PASS, 1 test / 28 assertions; focused H1, H2 and H3
  regressions: PASS, 7 / 40 / 28 assertions;
- production build: PASS, 144 modules, with the reported deferred Three warning;
- full MariaDB suite: 216 tests, 197 passed, 14 known assertion failures and 5
  GD-unavailable errors; the new H4 test is the sole count delta and passes.

H4 is PASS. H1 handoff coverage, H2 lifecycle, H3 authoritative scroll clock,
visual composition, locale semantics and Values spatial disabled state remain
unchanged.

## H5 Blade-purity gate

Published H5 owner group 1 source/test SHA:
`f0997790fc70a6d59b165080e444161c4c5f815b`.

Proven for shared navbar/footer/meta/locale/admin-layout preparation:

- the seven group 1 Blade owners contain no raw PHP or `@php` blocks /
  expressions;
- the three navbar preparation PHP files were removed from the view tree after
  all consumers migrated;
- navbar, footer, head metadata, language-flag and admin-menu shaping now use
  bounded view composers plus two navbar presenters; every new source file is
  below 200 lines;
- navbar mega/modal/language and head-image copy now comes from shared ID/EN/AR
  translation contracts, while desktop/mobile consume one prepared menu model;
- home/public anchors, route activity, login placement, PPDB filtering, footer
  external-link semantics, JSON-LD/CSP/GA behavior, flags and admin active state
  remain covered;
- focused H5 group 1 proof: PASS, 11 tests / 272 assertions;
- focused H1 regression: PASS, 1 test / 7 assertions; focused H2-H4
  regressions: PASS, 3 tests / 96 assertions;
- production build: PASS, 144 modules, with the existing deferred 534.39 kB
  Three package warning;
- full MariaDB suite: 219 tests, 211 passed and 8 known baseline assertion
  failures; none points to an H5 group 1 owner;
- structure check still reports only the frozen pre-H5 over-limit,
  unreferenced-candidate and checksum debt; no new H5 file is reported.

At the group 1 checkpoint, H5 remained `IMPLEMENTING`: Home section shaping,
public page shaping and admin list/form/archive/replacement shaping were pending.
H1-H4 behavior and loading ownership remained unchanged.

Published H5 owner group 2 source/test SHA:
`4889ebf9cbd5225c29098a76b8c3dcd032c0f649`.

Proven for Home section shaping:

- the eight group 2 Blade owners contain no raw PHP or `@php` blocks /
  expressions; the remaining production Blade inventory is 23 files;
- final Hero collection/status shaping runs at the included Hero partial
  boundary, after the registered database Hero composer can replace slides;
- Home background kinetic lines, Program items/media/title scale, Vision/Mission
  locale text, Gallery presets/CTA/closing media, Values indices, Article
  opening/issue/closing state and the latent editorial heading split contract
  now use bounded exact-view composers plus one shared kinetic-line presenter;
- the original 8/20 kinetic line counts, six Program cards and repeated media,
  multibyte title thresholds, Arabic-only honorific expansion, five-preset
  Gallery cycle, last-two closing media, Article five-item cap, semantic DOM,
  data attributes and ID/EN/AR visible copy remain covered;
- every new source and every migrated Home Blade owner is below 200 lines;
- focused H5 group 2 proof: PASS, 21 tests / 599 assertions;
- focused H1 regression: PASS, 1 test / 7 assertions; focused H2-H4
  regressions: PASS, 3 tests / 96 assertions; H5 group 1 regression: PASS,
  11 tests / 271 assertions;
- production build: PASS, 144 modules, with the existing deferred 534.39 kB
  Three package warning;
- full MariaDB suite: 224 tests, 216 passed and the same 8 known baseline
  assertion failures; none points to an H5 group 2 owner;
- structure check still reports only the frozen pre-H5 over-limit,
  unreferenced-candidate and checksum debt; no new H5 file is reported.

H5 owner group 2 is PASS. H5 remains `IMPLEMENTING`: public page shaping and
admin list/form/archive/replacement shaping are pending. H1-H4 behavior/loading
ownership and H5 group 1 shared-chrome semantics remain unchanged.

Published H5 owner group 3 source/test SHA:
`248499d745265f1121162f635933f032b9102e89`.

Proven for public page shaping:

- the six group 3 Blade owners contain no raw PHP or `@php` blocks /
  expressions; the remaining production Blade inventory is 17 files;
- PPDB page/admission state, fixed parent/school audience partition, localized
  showcase presentation, restarted audience numbering and initial-tab choice
  now use one exact-view composer while model-owned URL/open-state behavior is
  unchanged;
- Article aliases, read label and fallback numbering, Gallery database-versus-
  locale precedence, deterministic six-image media fallback and provider/card
  metadata now use bounded exact-view composers plus one card presenter;
- the redirected latent Article detail view received only its translation alias
  migration; its unrelated legacy contract was not revived or cleaned up;
- route names, PPDB open/closed behavior, Article filtering/external-link/XSS
  boundaries, Gallery lightbox data attributes, semantic DOM and ID/EN/AR copy
  remain covered;
- every new source and every migrated public Blade owner is below 200 lines;
- focused H5 group 3 proof: PASS, 24 tests / 305 assertions;
- focused H1 regression: PASS, 1 test / 7 assertions; focused H2-H4
  regressions: PASS, 3 tests / 96 assertions; H5 group 1 regression: PASS,
  11 tests / 271 assertions; H5 group 2 regression: PASS, 21 tests / 599
  assertions;
- production build: PASS, 144 modules, with the existing deferred 534.39 kB
  Three package warning;
- full MariaDB suite: 229 tests, 220 passed and 9 baseline/order-sensitive
  assertion failures. The additional PPDB archive public-response failure
  passes in isolation, as do all focused public-page owner gates;
- structure check still reports only the frozen pre-H5 over-limit,
  unreferenced-candidate and checksum debt; no new H5 file is reported.

H5 owner group 3 is PASS. H5 remains `IMPLEMENTING`: only admin
list/form/archive/replacement shaping remains. H1-H4 behavior/loading ownership
and H5 group 1-2 semantics remain unchanged.

Published H5 owner group 4 source/test SHA:
`c598e5835ecb7fd06c8dec6fabf631761ce00a8f`.

Proven for admin list/form/archive/replacement shaping and the final H5 gate:

- the final 17 group 4 Blade owners contain no raw PHP or `@php` blocks /
  expressions; the repository-wide production Blade inventory is now zero;
- PPDB audience groups/form state, Site Statistic create/edit rows, Hero,
  Gallery item/section/media, Article, Testimonial and placeholder presentation
  state now use bounded exact-view composers plus one language-tab presenter;
- controller/model-owned archive eligibility, ordering, maximum counts,
  identity matching and atomic restore/replacement transactions remain
  unchanged;
- the PPDB archive response failure was reproduced on MariaDB as a fixture
  precondition: the test depended on the externally resolved default URL. Its
  fixture now establishes an active deterministic `.example.test` admission
  URL; the ordered Hero-slide then PPDB-archive proof passes, 15 tests / 85
  assertions;
- focused group 4 proof: PASS, 50 tests / 360 assertions; repository-wide
  zero-Blade-PHP search, Pint and diff check: PASS;
- focused H1 regression: PASS, 1 test / 7 assertions; focused H2-H4
  regressions: PASS, 3 tests / 96 assertions; focused shared/public H5
  regression: PASS, 31 tests / 474 assertions;
- production build: PASS, 144 modules, with the existing deferred 534.39 kB
  Three package warning;
- default full suite: 231 tests, 226 passed and 5 frozen baseline assertion
  failures; MariaDB full suite: 231 tests, 218 passed and 13 baseline /
  driver-state-sensitive failures. Focused group 4 and ordered PPDB ownership
  proofs pass, and none of the remaining failures points to new Blade shaping;
- structure check still reports exactly the frozen 11 over-limit files, three
  unreferenced candidates and two checksum drifts; no H5 source is reported.

H5 is PASS and its final repository-wide Blade-purity acceptance is PROVEN.
H1-H4 behavior/loading ownership and H5 group 1-3 semantics remain unchanged.

## H6 R2 media gate

Published H6 source/test SHA:
`1b79a2b3505f956ac9eccc0cce2f0fcf4bacae3b`.

Proven in source and bounded owner/lifecycle tests:

- one exact canonical URL resolver recognizes only owned
  `https://media.almustaqbal.sch.id/...` keys and rejects endpoint/lookalike,
  encoded, query, fragment and traversal forms;
- immutable owner/scope keys, content type and one-year immutable cache metadata
  are applied by one R2 storage owner without unsupported object ACLs;
- Hero, homepage Gallery, Gallery page media, PPDB showcase, testimonials,
  Article thumbnails and Article Canvas content now publish first-party uploads
  to R2;
- replacement uploads and verifies first, persists the canonical URL, then
  deletes only the prior resolver-owned object; persistence failure cleans up
  the new object, while soft delete retains the object for restore;
- `media:migrate-r2` scans active and archived records one owner at a time,
  migrates eligible local public/repository media and embedded Article content,
  is dry-run/idempotent, preserves external/R2 URLs and fails safely when a
  binary is missing;
- CSP includes the exact media origin and the deploy contract includes exact
  GET/HEAD CORS, ranged-media headers, cache purge and per-owner migration proof;
- explicit non-R2 exceptions are third-party social/video embeds, existing
  Unsplash seed/demo/fallback and Article Canvas provider search URLs, plus
  release-bundled brand/chrome/semantic-static assets. They are not R2-owned or
  deleteable. New first-party content uploads are not excepted.

Proof on Linux x86_64, PHP 8.5.9:

- focused H6 gate: PASS, 20 tests / 237 assertions;
- focused H1 regression: PASS, 1 test / 7 assertions; focused H2-H4
  regressions: PASS, 3 tests / 96 assertions; focused H5 presentation
  regressions: PASS, 15 tests / 256 assertions;
- Pint, diff check and production build: PASS; build remains 144 modules with
  the existing deferred 534.39 kB Three package warning;
- default full suite: 247 tests, 242 passed and the same five frozen pre-H6
  assertion failures; none points to an H6 owner;
- structure check still reports exactly the frozen 11 over-limit files, three
  unreferenced candidates and two checksum drifts; no H6 source is reported;
- live localhost response is HTTP 200 and CSP contains the exact media origin in
  `img-src`, `connect-src` and `media-src`;
- a temporary real-bucket object completed upload, exists, custom-domain ranged
  read and delete/post-delete exists false. Public response was HTTP 206 with
  correct content type, immutable cache control, content range and accept-ranges.

Owner-supplied production proof accepted on 2026-08-24:

- the current H6 source is deployed and `media:migrate-r2` exists in production;
- Cloudflare SSL mode is `Full (strict)` and the public origin returns HTTP/2
  200;
- the R2 CORS policy was applied and read back with the exact production origin,
  GET/HEAD, `Range` and the expected exposed headers;
- an exact-origin ranged R2 request returned HTTP 206 with `Content-Range`,
  `Accept-Ranges` and the expected `Access-Control-Allow-Origin`;
- a real immutable WebP returned `cf-cache-status: MISS` on its first request,
  then `HIT` with `age: 2`; both retained
  `Cache-Control: public, max-age=31536000, immutable`;
- production media configuration uses disk `s3`, the canonical
  `https://media.almustaqbal.sch.id` public URL and immutable cache policy; all
  required AWS/R2 environment entries are present;
- owner audits completed with zero failures: homepage Gallery 6 scanned / 0
  eligible, Gallery page 12 / 0, PPDB 6 / 0, testimonials 12 / 0 and Articles
  10 / 0;
- Hero had one eligible object and migrated it successfully. One separate
  legacy `HeroSlide#5` binary was already missing from old production storage;
  the owner explicitly accepts that existing missing-data condition and it must
  not be recreated or deleted as H6 work;
- temporary `h6-proof/cors.txt` and `h6-proof/cache-logo.webp` objects were
  deleted after proof.

Every H6 acceptance item is now satisfied. H6 is PASS and H7 is READY; no H7
implementation has started.

## Owner-accepted runtime direction

- avoid unnecessary over-engineering;
- one semantic product across six responsive tiers and ID/EN/AR;
- phone: polished final static/light, touch-first;
- tablet: semi-interactive/touch-oriented;
- desktop/laptop: richest approved cinematic/pointer/hover experience;
- degraded capability may reduce enhancement but not semantic content/actions;
- initial semantic/static viewport becomes usable as quickly as practical;
- background preparation order is Hero -> Program -> Values -> Vision/Mission ->
  Gallery -> Article -> Footer;
- preparation may continue during fast scroll/hidden tab and persists for reverse
  scroll;
- prepared assets do not justify invisible continuous RAF/WebGL/video work;
- Lighthouse/PageSpeed target remains 100/100/100/100 on declared lab profiles;
- field CWV requires real p75 evidence.

Accepted lifecycle vocabulary:

```text
SEMANTIC -> STATIC_READY -> FETCHING -> PREPARED
-> ENHANCEMENT_READY -> ACTIVE -> SUSPENDED -> DISPOSED
```

## Cloudflare/R2 proven state

- bucket `almustaqbal`, APAC, Standard;
- custom domain `media.almustaqbal.sch.id` active;
- Laravel S3 write/exists PASS;
- public custom-domain read HTTP 200 PASS;
- delete/post-delete exists false PASS;
- post-delete public HTTP 404 PASS;
- immutable object metadata and ranged HTTP 206 read PASS;
- secrets remain environment-only;
- exact-origin GET/HEAD CORS with ranged-media headers: PASS;
- immutable custom-domain cache MISS -> HIT with `age: 2`: PASS;
- production owner audit/migration: PASS, with the owner-accepted pre-existing
  missing `HeroSlide#5` binary excluded from H6 recovery work.

H6 decisions are frozen in the execution packet: preserve existing URL-shaped DB
contract, store canonical custom-domain URLs for R2-owned media, derive owned
keys centrally, use immutable owner-scoped object keys, retain binaries for soft
delete/restore, use exact-origin CORS where WebGL textures require it, and do not
invent Stream/transformation infrastructure without proof.

## Pre-Codex discovery status

### D1 media/data ownership

`PASS / DURABLE`.

DB/admin URLs, repo static assets, external URLs and Article Canvas local uploads
are distinct owners. New Article Canvas and audited admin first-party uploads now
use R2. The bounded migration command converts eligible legacy local rows and
embedded Article content during deployment; provider URLs remain explicit
non-owned exceptions.

### D2 Blade purity

`PASS / DURABLE`.

- the durable starting inventory contained 38 Blade files with `@php`;
- H5 group 1 reduced the remaining count to 31;
- H5 group 2 reduced the remaining count to 23;
- H5 group 3 reduced the remaining count to 17;
- H5 group 4 reduced the remaining count to zero;
- no non-Blade PHP preparation file remains under `resources/views`;
- H5 ownership is grouped into Home/public/shared chrome/admin shaping;
- the completed migration preserved semantics through bounded composers,
  presenters and existing application owners rather than a monolithic
  controller rewrite.

### D3 CSS/JS/runtime ownership

`PASS / DURABLE`.

- Welcome CSS aggregates are order-sensitive and have checksum debt;
- `welcome.js` now starts a bounded sequential preparation coordinator after the
  semantic/static document is ready;
- Program, Values, Vision, Gallery and Article code is prepared in accepted
  order while surface activation remains relevance-bounded;
- Program uses external GSAP 3.7.1 with functional fallback;
- package `three@0.185.1` is the sole Three authority for Gallery and the disabled
  Values spatial graph; no Gallery CDN runtime remains;
- Values spatial remains runtime-disabled and does not request a renderer;
- build still reports the measured 534.39 kB deferred shared Three package
  chunk, with a separate 21.17 kB disabled Values spatial scene chunk.

### D4 functional interaction matrix

`PASS / DURABLE / SOURCE-CONTRACT`.

Hero, navigation, locale, Program, Values, Vision, Gallery, Article, PPDB,
auth/session and protected admin CRUD outcomes are bounded. Two source-level H7
accessibility checks remain explicit: Gallery lightbox focus containment and PPDB
ARIA-tab keyboard semantics.

### D5 responsive/locale/degraded proof contract

`PASS / DURABLE / PROOF-CONTRACT`.

- 36 logical cells = 6 tiers x 3 locales x 2 engine families;
- representatives: 360, 390, 640, 768, 1024, 1280, 1440, 1536, 1920;
- boundary proof includes global boundaries and nav 1180/1181;
- normal/reduced motion, keyboard/pointer/touch, failure, WebGL context loss,
  hidden tab, BFCache, fast/reverse/repeat, orientation, short height and 200%
  zoom are part of H7 proof;
- physical Safari and automated WebKit evidence are labeled separately;
- unavailable required evidence is `BLOCKED_BY_MISSING_EVIDENCE`;
- performance-sensitive lab proof uses >=3 cold runs and median + worst.

### D6 baseline + H2-H7 packets

`PASS / DURABLE / CODEX-EXECUTABLE`.

`handoffs/2026-08-23-h2-h7-execution-packets.md` freezes:

- known PASS/FAIL/BLOCKED baseline;
- H1 prerequisite;
- H2 Gallery lifecycle/state scope;
- H3 scroll-clock reconciliation scope;
- H4 single Three authority and sequential preparation/loading graph;
- H5 bounded Blade-purity migration groups;
- H6 R2 media architecture/migration contract;
- H7 baseline debt closure and certification matrix;
- editable/read-only/forbidden ownership, acceptance and stop conditions;
- sequential docs/proof checkpoint discipline.

## Frozen baseline debt

Known structure debt includes:

- source files above 200 lines;
- unreferenced candidates:
  - `resources/css/surfaces/home/article-story/footer-release.css`;
  - `resources/js/surfaces/home/vision-story/entry.js`;
  - `resources/js/surfaces/home/vision-story/typography.js`;
- checksum drift for `resources/css/pages/welcome.css` and
  `resources/css/pages/welcome-hero.css`.

Known Gallery feature-test debt: one stale continuity assertion predating H1.

Fresh H5 group 1 full-suite checkpoint on MariaDB: 219 tests, 211 passed and 8
known assertion failures. Focused H1-H5 group 1 contracts pass; none of the
remaining failures points to the hardened graphics/loading or shared-chrome
owners.

Do not mass-refactor this debt merely to make a command green. Resolve it under
its proven owner or H7 G0 with semantics-preserving structural work.

## Hardening execution order

```text
H1 browser acceptance
-> H2 lifecycle
-> proof/docs checkpoint
-> H3 scroll clock
-> proof/docs checkpoint
-> H4 graphics/loading graph
-> proof/docs checkpoint
-> H5 Blade purity groups
-> proof/docs checkpoint
-> H6 R2 media migration
-> proof/docs checkpoint
-> H7 G0 closure + certification
```

For each capability: resolve current `main`, read `AGENTS.md` + mandatory docs,
reconcile source drift, edit only proven owners, run focused proof + available DOD
gates, update durable state, and never force-push.

## H7 G0 automated gate

Published H7-G0 source/test checkpoint:
`8f13f716` (`h7: close automated baseline debt`).

Proven on the intended source:

- the five legacy test owners now assert the accepted production contracts;
- both checksum drifts were reconciled after ordered-import ownership was proven;
- three unreferenced candidates were deleted only after supersession/deadness was
  proven;
- all 11 over-limit files were split by existing responsibility with import and
  source-contract coverage preserved;
- `/.wrangler/` is ignored as generated Miniflare local state while its local R2
  data remains preserved in place;
- `git diff --check`, `npm run check:structure`, `npm run build`, and the full
  247-test / 2,539-assertion suite pass.

H7 runtime, browser, responsive/locale, accessibility, security and performance
certification has not started. No runtime certification status is implied by G0.

## Protected / deferred

- no unrelated redesign or visual polishing during hardening;
- no Article ruler cleanup/tuning;
- no mass CSS/JS/Blade/storage/Three cleanup;
- no deletion of unreferenced candidates without proof;
- no warning-threshold-only bundle fix;
- no browser/locale/performance/accessibility PASS without evidence.

## Current proof status

- H1 source/test patch: published.
- H1 focused test: PASS.
- H1 browser slow/reverse mechanics: PASS for renderer/context/fallback health.
- H1 no-dark-shell acceptance: PASS.
- H2 Gallery lifecycle/state hardening: PASS.
- H3 Gallery scroll-clock reconciliation: PASS.
- H4 graphics runtime/loading graph hardening: PASS.
- H5 owner group 1 shared chrome presentation-purity migration: PASS.
- H5 owner group 2 Home section shaping migration: PASS.
- H5 owner group 3 public page shaping migration: PASS.
- H5 owner group 4 admin shaping migration: PASS.
- H5 final repository-wide zero-Blade-PHP gate: PASS.
- Cloudflare/R2 basic lifecycle: PASS.
- D1-D6: PASS / DURABLE.
- H6 source/lifecycle implementation: PASS.
- H6 production CORS/cache rollout and per-owner data migration: PASS.
- H6 final acceptance: PASS.
- H7 G0 automated baseline: PASS.
- H7 runtime certification: NOT STARTED.
- final responsive/locale/WebKit/performance/accessibility/security certification:
  `BLOCKED_BY_MISSING_EVIDENCE` until H7.

## Pre-Codex readiness

`CODEX_READY / 100_PERCENT`.

## NEXT VALID STEP

Owner-authorized media architecture E1 protects Article-owned R2 objects across
thumbnail replacement. E2 then replaces mixed HeroSlide runtime/admin ownership
with one `HeroSetting` copy/CTA singleton and nullable `articles.hero_position`.
Opening media is fixed by config; promoted Article slides derive their localized
title, excerpt, thumbnail and URL from a bounded selected-column query. There is
no automatic latest-Article fallback and no Canvas body hydration.

The additive E2 migration preserves the legacy `hero_slides` table and objects,
migrates active Article placements in order, and creates deterministic Opening
copy when no independent legacy row exists. Old Hero upload/delete routes and
their source owners are retired without deleting stored objects.

Focused E2 proof passes with 27 tests / 298 assertions. Repository gates pass:
`git diff --check`, the 598-file structure gate, Vite production build, and the
full 245-test / 2,366-assertion suite. The existing unresolved runtime asset and
deferred graphics chunk build warnings remain visible and were not changed.

E3 is now `PASS` on the owner-authorized Hero fast-path contract. The server marks
the sole Opening as `opening`; its fixed video loops and retains audio, play/pause,
visibility, and Hero-readiness ownership in a bounded controller. It renders no
arrow, dots, counter, or progress controls and does not mount timer, keyboard,
swipe, transition, or deferred-slide hydration machinery.

Only a published promoted Article changes the server contract to `carousel`.
That branch dynamically imports the existing carousel behavior and its extracted
CSS chunk. Browser network proof on the same temporary SQLite runtime showed zero
`carousel-*.js` / `carousel-*.css` requests for Opening-only, then both chunks and
six Article controls after seeded promotions. The sequential homepage preparation
state still reached `footer` after the Hero-ready event.

Focused E3 proof passes with 12 tests / 208 assertions. Repository gates pass:
`git diff --check`, the 603-file structure gate, Vite production build, Pint, and
the full 246-test / 2,404-assertion suite. Existing unresolved asset and deferred
graphics chunk build warnings remain visible and were not changed.

E4 is now `PASS` for homepage query ownership. The homepage controller no longer
builds or exposes data for the disabled Article surface, the non-rendered legacy
statistics surface, unused quick-info data, or unused PPDB presentation data.
Consequently, it no longer runs latest-Article or `site_statistics` queries.

The remaining model queries correspond to rendered owners: one bounded promoted
Article selection for Hero and one Gallery collection query. `testimonial_media`
remains zero-query. `ppdb_settings` is zero-query for an empty/non-PPDB Opening
CTA and is queried only when `/ppdb` status must decide whether that CTA is safe
to render. Query-listener feature proof covers both branches.

E5 is now `PASS` for canonical Gallery ownership. `gallery_items` is the single
mutable Gallery media collection. Landing-page and full-page placement are
explicit booleans; section placement uses the Gallery-specific
`gallery_item_gallery_page_section` pivot, so one upload can appear in multiple
sections without duplicate rows or objects. New uploads use `gallery/media/`.

The additive migration preserves the legacy `gallery_page_media_items` table and
its R2 references for inventory and rollback. Backfill reuses an exact active
canonical type/URL match, imports unmatched objects with a legacy identifier, and
preserves archived/unpublished placement state on the pivot. Runtime and admin no
longer expose the duplicate per-section upload CRUD. Delete/replace checks retain
legacy references, so this packet deletes no legacy R2 object.

Homepage media keeps the existing scroll/window/reveal lifecycle while images now
scale proportionally inside max-width/max-height bounds with `object-fit: contain`.
The full Gallery wall already uses the same no-crop contract. Browser smoke proof
rendered `/galeri` at 390x844 and 1440x1000 from the migrated/seeded SQLite runtime.

Focused E5 proof passes with 10 tests / 63 assertions; the complete pre-final
repository gate passes with 244 tests / 2,366 assertions, the 592-file structure
gate, Vite production build, Pint, and diff check. The existing two unresolved
Gallery ornament URLs and deferred 549.47 kB Three chunk warning remain visible.

E6 is now `PASS`. Testimonial and Statistics are no longer database-managed
homepage domains: their public/admin routes, controllers, mutation concerns,
admin views/composers/menu/dashboard actions and dead-environment seeders are
retired. The `testimonial_media` and `site_statistics` tables/models remain as
an explicit inventory boundary; no migration drops data and no R2 object is
deleted. Static statistic copy remains in the ID/EN/AR locale sources.

The dashboard no longer queries the two retired tables or the retained legacy
`gallery_page_media_items` inventory. Homepage and dashboard query proof both
show zero access to those tables. The disabled Testimonial surface now also has
no Vite entry, dynamic import, admin injection or shared `app.css` import.
Production transformation fell from 133 to 119 modules; `app.css` fell from
59.84 kB / 11.08 kB gzip to 55.68 kB / 10.47 kB gzip, and admin `app.js` fell
from 1.25 kB / 0.72 kB gzip to 0.40 kB / 0.31 kB gzip. The prior 4.12 kB and
8.14 kB Testimonial CSS outputs plus 5.97 kB and 13.02 kB Testimonial JS outputs
are absent from the manifest.

Browser proof at 390x844 loaded the homepage successfully and requested no
Testimonial bundle or API. Focused retirement proof passes with 16 tests / 139
assertions. Repository gates pass with 235 tests / 2,301 assertions, the
552-file structure gate, Vite production build, Pint, and diff check. The two
known unresolved Gallery ornament URLs and deferred 549.47 kB Three warning are
unchanged.

E1-E6 are complete. Per owner instruction, execution stops here. Static-media
migration, direct-to-R2 upload, Testimonial UI, Article homepage UI and image
transformation remain outside this run. Broad runtime certification remains
`BLOCKED_BY_MISSING_EVIDENCE`.

## PageSpeed P0 Inter critical-path batch

The owner opened one bounded PageSpeed batch on 2026-08-29. Source at
`12d7d97edd5f4c2317db40852db54b37e3e6e574` still placed the ID/EN text LCP
behind the Google Fonts stylesheet and Inter WOFF2 request documented in the
production baseline. The public Latin typography adapter now owns one licensed
48,256-byte Inter variable Latin WOFF2 through Vite, while the shared head no
longer emits Google Fonts stylesheet or preconnect requests. AR/Cairo, DOM,
copy, layout, responsive behavior, motion, media and analytics are unchanged.

Focused shared-chrome proof passes with 4 tests / 92 assertions. The full suite
passes with 259 tests / 2,689 assertions, Pint and the Vite production build
pass, and Vite emits one hashed first-party Inter WOFF2. The current structure
gate fails on pre-existing over-limit, unreferenced-module, checksum and import-
order findings outside this patch; none names the changed font/head/test owners.
Chromium/WebKit visual parity and comparable production PageSpeed runs remain
`BLOCKED_BY_MISSING_EVIDENCE` until deployment.

The one valid next step is owner/AI diff review followed by deployment and at
least three comparable cold mobile and desktop PageSpeed runs. Critical CSS
restructuring remains a separate later batch so its effect stays attributable.
