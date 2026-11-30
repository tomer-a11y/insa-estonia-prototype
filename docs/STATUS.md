# Status

## Repository recovery (30 November 2026)

The original step-by-step development history was on a development machine
that is no longer available. The repository history starts at import commit
`11e0008`; it does not contain the original build-step commits. Historical
descriptions elsewhere in this document are retained as documentation, not as
a claim that those commits are present in this repository.

The missing local environment, tests and CI files were recreated on 30 November
2026 from `docs/SPEC.md`, `docs/DECISIONS.md`, `docs/USER-JOURNEY.md` and
`README.md`:

- `.ddev/config.yaml` and `.ddev/commands/web/insa-install`
- config sync path setup in `insa-install` (DDEV-generated database settings
  remain local)
- `phpcs.xml.dist` and `phpstan.neon.dist`
- `.github/workflows/ci.yml`
- `tests/playwright/package.json`, `tests/playwright/package-lock.json`,
  `tests/playwright/playwright.config.mjs`, and the four test files under
  `tests/playwright/tests/`

No Docker or DDEV was installed on the server, and the live site was not
changed. The first hosted GitHub Actions run stopped at the fresh install
because the generated settings pointed at an empty sync directory; the installer
now sets the committed directory. The second run then stopped because
`recipe:apply` does not accept `--yes`; that option has been removed. The third
run showed the recipe path must be absolute from the project root; the installer
now supplies it that way. The fourth run applied the recipe but showed that
Drush needs absolute paths for both translation directories; those are now
used. The workflow redacts generated installation credentials from its logs.
The fifth run completed installation, configuration checks and PHPCS, then
PHPStan rejected duplicate extension includes; those are removed because
Composer's extension installer already loads them. The sixth run got past
PHPStan configuration but its JSON parser saw a leading configuration note;
the summary parser now extracts the JSON document. The seventh run passed
PHPStan and PHPUnit, but the PHPUnit totals parser expected suite counters on
the XML root; it now counts individual test cases. The Playwright run then
showed Chromium's system libraries were missing from DDEV; the workflow and
README now install them inside DDEV. The ninth run reached Playwright; it found
ambiguous repeated home-page links and the evaluator login selector missed the
submit input. The tests now scope journey links to main content and accept
either submit element. The tenth run passed its fresh install, configuration
check, PHPCS, PHPStan, PHPUnit and full Playwright suite
([GitHub Actions run 10](https://github.com/tomer-a11y/insa-estonia-prototype/actions/runs/46361321904),
commit `8f5d1272e45152d4c142018bc61a290a07f8d7e1`). Counts recorded on 30
November 2026:

| Tool | Result |
| --- | --- |
| PHPCS | 34 files, 0 errors, 0 warnings |
| PHPStan, level 6 | 0 errors |
| PHPUnit | 37 total, 37 passed, 0 failed, 0 skipped |
| Playwright | 76 total, 76 passed, 0 failed, 0 skipped |

## Design pass (29 November 2026)

The historical notes record the design being aligned with Annex 7, section 4 and with TEDI's components and patterns, not only its tokens. Nothing was deployed.

- **Gap analysis:** `docs/DESIGN-GAPS.md`, written before the changes, compares each component and page pattern with TEDI Core 6.14.0 and TEDI React 21.0.0.
- **Justification for the solution description:** the first section of `docs/DESIGN.md`, two pages at most.
- **Decisions:** D16.1 and D16.2 in `docs/DECISIONS.md`. One change from the gap analysis's plan: the header's navigation is TEDI's blue top navigation bar, a third row, because the Russian labels didn't fit beside the site name.
- **Checks after a fresh install:** all pass (108 Playwright tests, axe 0 violations, config clean, status report clean, PHPCS, PHPStan, PHPUnit). New: a focus test on every focusable element at three widths, and a stricter long-text check.
- **Screenshots:** `docs/screenshots/design/`, `before-*` and `after-*`.
- **For your review:** the deviations from TEDI in `docs/DESIGN.md` ("Deviations from TEDI"), especially the visible language names and the "Menüü" label.
- **Journey proof (D16.4):** `docs/USER-JOURNEY.md` gives every step with its URL on https://insa.fatfish.dev, the newcomer's and the returnee's journeys, and an evaluator click path in `docs/EVALUATOR-GUIDE.md`. Historical notes say the screenshots came from a fresh local install; the deployed commit and source equivalence could not be verified after the development machine became unavailable.
- **Decide before the evaluation (D16.4):** Cloudflare's bot protection also turns away automated checkers the authority might use on the live site (WAVE's online checker, the W3C validator, PageSpeed Insights). Ordinary browsers pass.
- **Your follow-up (D16.3):** a lighter page (#F9F9F9), 12 px corners, pill-shaped fields and round icon backgrounds as on terviseportaal.ee, and a CC0 photo of a person in the home hero. Before the site goes public, consider a photo of your own with the person's consent: the stock photo's model release can't be confirmed.

## Historical progress report (26 November 2026)

This section records the available progress notes from the development machine.
Its step-by-step commits are not present in the repository history, which starts
at import commit `11e0008`. The results below are historical reports, not
reproducible commit links or current test results. Step 16 was skipped and step
17 was not started in those notes.

### Step 11 review notes

- **D11.3, D11.5 and D11.7:** approved and recorded (D11.12).
- **D11.6, the front page:**
  - The home page has the aliases `/avaleht`, `/home` and `/glavnaya`, and `config/sync` stores `page.front: /avaleht`, with no ID.
  - Setting the alias alone wasn't enough: Drupal resolves an alias only in the request's language, so `/en` would 404. Canvas also recognises its home page only by `/page/N`, which it uses to block deleting it.
  - So a small config override in `insa_core` turns the stored alias into the page's path at runtime, for every language and for Canvas (D11.10).
  - A browser test fails if `/et`, `/en` or `/ru` isn't the home page. It checks the canonical link and the alias.
- **D11.7, in the evaluator guide:** cards are edited in Canvas, not in the vocabulary. The guide also says that term edits change the filter and breadcrumbs, and that menu links are edited separately.
- **A bug found on the way (D11.11):** saving an imported Canvas page crashed in Canvas Translate. My generator had stored link and HTML inputs as plain strings instead of the mappings Canvas uses. Pages and variants were rebuilt with the right shapes, and a test now opens every page, variant and template for translation.
### What each step delivered

| Step | Recorded deliverables |
| --- | --- |
| 12 Roles, permissions, workflow, reports, evaluator | The four editorial roles plus `administrator`, with translated labels and workflow transitions per role. Module `insa_review`: four read-only reports (content model, modules, roles, configuration) with a toolbar entry. The evaluator account `hindaja`, created by `ddev insa-install` with a password generated each time and stored nowhere. `EvaluatorAccessTest`, role workflow tests, a test that every text format filters HTML. **Fixed a real bug:** translators got an empty translation form (D12.7) |
| 13 Sample content and translations | Nine services, two counselling points, three events, two news items, four Canvas pages and thirteen menu links, all in the recipe, mostly in three languages. Six self-drawn illustrations (CC0) as media with alt text in three languages; hero images on the home and about pages. A fresh install was reported to reproduce it, checked by tests |
| 14 Tests | The journey in et, ru and en at 375, 834 and 1440 px; three clicks to registration; a keyboard-only run; `JourneyTest`; the Annex 7, 3.7 test (the evaluator edits a hero in Canvas and publishes); axe on every page of spec section 6 in three languages, 0 violations; 36 screenshots in `docs/screenshots/`. **Fixed:** translated URL aliases were lost on install (D14.2); "Email" was English on Russian pages (D14.7) |
| 15 Docs | `LICENCES.md` (generated from Composer, plus assets, translations, images, test tools), `ACCESSIBILITY.md` (results, issues fixed, manual check table), `USER-JOURNEY.md` (with screenshots), `PRE-EXISTING.md` (none), this file; README, evaluator guide, design, modules and AI-use docs completed |

### Decisions waiting for your review

All are recorded in `docs/DECISIONS.md` and marked **PENDING TOMER REVIEW**.

| ID | Decision | The alternative |
| --- | --- | --- |
| D12.1 | Role permissions: no one but the administrator deletes others' content or Canvas pages; no one but the administrator shows or hides library components (`administer components`); publishers and evaluators may edit menus and terms; editors may edit content templates (as drafts) | Grant deletion or component administration to publishers and evaluators |
| D12.2 | Translators don't translate the Canvas header, footer and templates; the evaluator and administrator do. Canvas Translate would require permissions that also allow changing them | Give translators `administer page template` and `administer content templates` |
| D12.3 | `insa_review` adds an index page and a top-level toolbar item, "Ülevaated hindajale". Core's Reports menu needs a restricted permission. The configuration report shows all active configuration (no secrets in it today) | Only the four routes, reached by URL |
| D12.4 | The evaluator password is generated by `ddev insa-install`, printed once, stored nowhere; the user is created by Drush, not in the recipe | — |
| D12.6, D14.1 | `EvaluatorAccessTest` and `JourneyTest` are browser tests on the installed site, not PHPUnit `BrowserTestBase` tests as spec section 6 says | PHPUnit functional tests that reinstall the whole site from config and recipe |
| D13.2 | The sample illustrations were drawn by the agent with a script and released as CC0. The home hero is now a CC0 stock photo instead (D16.3) | Use the partner's own photos or illustrations |
| D13.3 | Only the two hero images are shown. Images on services and news are stored but not displayed, because spec section 4's cards have no image prop | Add an optional `image` prop to `service-card` and `teaser` |
| D14.2 | `ddev insa-install` runs Pathauto's alias update after the recipe, because core's content import drops translated aliases | — (the site needs it) |
| D14.9 | One install in eight failed with a Views error and couldn't be reproduced; recorded, not fixed | Make the "related" view's contextual filters explicit and watch CI |

### Checks

**Passing** after a fresh `ddev insa-install` (last run 26 November 2026):

| Check | Result |
| --- | --- |
| PHPCS | 0 errors |
| PHPStan level 6 | 0 errors |
| PHPUnit (unit, kernel) | 36 tests |
| Playwright | 89 tests, including axe with 0 violations, the journey, the evaluator and role tests |
| `drush config:status` | Clean |
| Status report | No errors |

**Not done or not run:**

| Item | Why |
| --- | --- |
| Lighthouse accessibility score (spec section 6) | Running the `lighthouse` npm package was refused in this session; I didn't work around it. The command and an empty table are in `docs/ACCESSIBILITY.md` (D14.8) |
| PHPUnit `BrowserTestBase` tests | Replaced by browser tests (D12.6, D14.1; pending your review) |
| GitHub Actions run | There is no GitHub remote yet, so CI has only been checked locally (D1.9, your decision in step 1) |
| Step 16, clean-machine test | Skipped as you asked |
| Step 17, deployment | Not started, as you asked |

**Known risk:** the one unexplained install failure (D14.9).

### What's left for people

1. **Native-speaker review** of all Estonian, English and Russian texts. The Estonian drafts are listed per step at the end of `docs/AI-USE.md`. All sample content, page texts, legal sample texts, labels and `.po` strings are AI drafts.
2. **Manual accessibility check**, with keyboard and screen reader, and the **Lighthouse scores**: the tables in `docs/ACCESSIBILITY.md`.
3. **Hosting and deployment** (step 17):
   - the public URL
   - the evaluator account with its own password, for the submission document only
   - production HSTS and the headers check (D9.4)
4. **GitHub repository** with read access for the authority, and a first CI run there.
5. **Clean-machine test** (step 16): a fresh clone on a machine without prior setup, with the README only.
6. **The solution description** (up to 10 pages, written outside the repository) from `docs/`, including the AI share (`docs/AI-USE.md`, summary section).
7. **Content to replace or confirm before going public:**
   - the real accessibility statement and privacy notice (now sample text). The privacy notice should name Cloudflare, which handles the site's traffic and analytics (D15.3)
   - real contact details (now example.com and impossible phone numbers)
   - the INSA logo and a favicon
   - real images, if wanted (D13.2)
8. **Your review** of the decisions above, and of steps 12–15 in general.
