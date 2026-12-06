# Nestly — Authenticated UI Evidence Review + Passive Public Review

**Assessment Type:** Authenticated UI Evidence Review + Passive Public Review
**Classification:** CONFIDENTIAL — Test / UAT
**Application:** Nestly (by H-Web Technologies Limited)
**Framework:** NexaPHP (custom PHP framework, PHP 8.3)
**Review Date:** 2026-08-31

---

## 1. Executive Summary

Nestly is a substantial housing/rental platform with three distinct portals (Student/User, Agent, Admin) plus public marketing pages, and integrates escrow payments, roommate matching, in-app chat, and moderation. The product surface is broad and many screens render correctly and are well-designed.

**Overall result (initial review): REQUIRES REMEDIATION BEFORE PRODUCTION.**

> **Remediation status (applied during this session):** All findings below except `hweb.php` were remediated and re-verified. **`hweb.php` was intentionally left unchanged per the user's explicit request** (it is in active use). That item remains the single highest-risk exposure and should be gated/removed before public deployment.

The application had several issues that affected production readiness:

- A publicly reachable deployment/management bridge (`hweb.php`) ships with a hardcoded/default access token and `ALLOW_SHELL=true` (potential remote code/deployment access). This is the single highest-risk finding.
- The framework’s error page reflects raw exception messages unescaped, leaking internal class/method names and SQL details to any visitor (confirmed via `/robots.txt`, `/sitemap.xml`, and the user dashboard after login).
- The default landing page for a regular user after login (`/me/dashboard`) throws a 500 SQL error because the database schema is out of sync with the code (`chats.is_blocked` column missing). This means a normal user login lands on a broken page.
- Multiple broken internal links exist across all portals.
- No CSRF token is present on any form and no CSRF validation is performed.
- The session cookie lacks the `Secure` flag (hardcoded `false`), and several security headers are weak or leak version information.

**Major strengths:**
- Clean, consistent, modern UI across all three portals.
- Role-based navigation is broadly enforced at the UI level (user→agent/admin routes redirect correctly).
- Authentication, logout, email verification (OTP), and password-reset screens are implemented.
- Security headers (X-Frame-Options, X-Content-Type-Options, Referrer-Policy, CSP) are set.
- Session cookie is HttpOnly and SameSite=Lax; session timeout + periodic session-ID regeneration are implemented.
- The `.env` file is correctly git-ignored.

**Important limitation:** This review is a UI evidence review and passive public review only. It is not a penetration test. Items marked **NOT VERIFIED** require technical validation before production acceptance.

---

## 2. Scope

**Test environment:**
- Application URL: `http://localhost:7272` (local PHP dev server, `php nexa serve`)
- Environment: Local (`APP_ENV=local`), MySQL database (`nestly`), PHP 8.3.8
- Browser: Chromium (Playwright)
- Date/time of assessment: 2026-08-31

**Test accounts/roles provisioned (legitimate test accounts):**
- Regular User (`user@nestly.test`)
- Agent (`agent@nestly.test`)
- Admin / super_admin (`admin@nestly.test`)

**Public areas reviewed:** Home, Find a Room, Find a Roommate, List a Property, Pricing, Contact, Trust & Safety, About, Help Center, Privacy/Terms/Cookie/Security policy pages, Login, Registration, Forgot Password, `/robots.txt`, `/sitemap.xml`, `/search`, `/hweb.php`.

**Authenticated areas reviewed:**
- User: Dashboard, Browse Listings, Roommate request create, Messages, Wallet/Fund, Settings, (login/logout).
- Agent: Dashboard, Listing Create, Messages, navigation.
- Admin: Dashboard, Analytics, Revenue Report, navigation.

**NOT tested (out of scope):**
- Exploit attempts, source-code review as a pentest, infrastructure/port scanning, API fuzzing, credential attacks, auth/authz bypass attempts, SQLi/XSS/CSRF exploitation, file-upload exploitation, real payment transactions, destructive DB operations.
- Server-side authorization enforcement, database access controls, encryption at rest, password hashing configuration, API authorization, rate limiting, infrastructure/network/backup security, payment-gateway security, secret management, dependency vulnerabilities.

---

## 3. Methodology

A structured, safe UAT + security-evidence methodology was followed:

1. **Understand the project** — read README, About, routes, controllers, models, core framework (Router, Auth, Session, Database, middlewares).
2. **Passive public review** — visited public pages, checked robots/sitemap/search/hweb, observed headers and console/network errors.
3. **Authentication review** — logged in and out with legitimate test accounts for each role; observed redirects and error behavior.
4. **Role & permission review** — browsed each portal’s navigation and verified cross-role redirect behavior via normal navigation (no bypass attempts).
5. **Functional workflow review** — exercised dashboard, listings, roommate posting (UI), messaging, wallet funding UI, settings, admin analytics/reports.
6. **Form & validation review** — submitted empty and duplicate-email registration forms; observed server and client validation behavior.
7. **Error handling review** — triggered normal 404s and observed the framework error page; noted leakage of exception messages.
8. **Security-control evidence review** — observed headers, session configuration (via code), CSRF presence (via rendered forms + code), `.gitignore`.
9. **Responsive review** — checked representative pages at 375px mobile width for horizontal overflow.
10. **Public exposure review** — identified publicly reachable endpoints and metadata.

No vulnerability was actively exploited; all observations are via normal UI navigation and safe requests.

---

## 4. Application Overview

Nestly is a trust-driven housing marketplace for students/young professionals. Major modules:

- **Listings** (apartments, verified) with city/area/price/property-type filters.
- **Agent system** (onboarding, verification, listing management, leads, agreements).
- **In-app messaging** (student↔agent, student↔student, moderation).
- **Escrow payments** (inspection-fee escrow) and **wallet** (fund, history).
- **Roommate system** (post requests ₦1,000, browse, interests, chat).
- **Ratings/reviews** for agents.
- **Admin Control Center** (users, agents, listings, roommate, chat monitoring, finance, disputes, support, notifications, analytics).
- **Public/corporate pages** (trust & safety, policies, pricing).

**Authentication mechanism:** Session-based; `Auth::attempt()` matches a role-specific model (`User`/`Agent`/`Admin`) by email + `password_verify`; session stores `user_id` + `user_type`. Email verification via 7-char OTP required before access. Login page has User/Agent tabs; Admin has a separate `/manage/signin`.

**Roles:** user, agent, admin (with RBAC roles/permissions for admin: super_admin, moderator, support, finance).

---

## 5. Authentication Review

| Test | Result | Evidence |
|------|--------|----------|
| User login (valid) | PASS | Redirected to `/me/dashboard` after credentials accepted. |
| Agent login (valid, via Agent tab) | PASS | Redirected to `/agent/dashboard`. |
| Admin login (valid) | PASS | Redirected to `/manage/dashboard`; success flash shown. |
| Logout (admin) | PASS | `/manage/signout` → redirected to `/manage/signin`. |
| Login-required pages | PASS | Unauth access to `/manage/dashboard` → `/manage/signin`; `/agent/dashboard` as user → `/me/dashboard`. |
| Email verification gate | PARTIAL | Code enforces redirect to `/auth/verify` if `email_verified_at` is null (not exercised end-to-end with a fresh unverified account). |
| Password reset screens | PASS | `/auth/forgot-password` and reset routes render. |
| Account status gating | PASS (code) | Login checks `status==0` (deactivated) and `status==2` (delete) and rejects. |

**Weaknesses observed:**
- After a valid user login, the landing dashboard produces a 500 SQL error (see F-04), so the “login success” experience is broken.
- No client-side login rate limiting observed (rate limiting is **NOT VERIFIED**).
- Authentication accepts role selection from the client (`type` field) — verification of server-side enforcement is **NOT VERIFIED**.

---

## 6. Authorization / Role Review

Evaluated via normal navigation (no bypass attempts).

| Route accessed | As User | As Agent | As Admin |
|---|---|---|---|
| `/me/dashboard` | Allowed | (not tested) | (not tested) |
| `/agent/dashboard` | Redirected to `/me/dashboard` | Allowed | (not tested) |
| `/manage/dashboard` | Redirected to `/manage/signin` | (not tested) | Allowed |

- **User:** Dashboard, Listings, Roommates, Messages, Wallet, Payments, Settings, Support — all wired in sidebar. Cannot access agent or admin areas (redirected).
- **Agent:** Overview, Listings, Messages, Wallet, Payments, Settings, Support. Cannot access user dashboard (redirect behavior observed for user role; agent cross-access not individually enumerated).
- **Admin:** Dashboard, Analytics, Users, Agents, Listings, Roommates, Chats, Finance, Disputes, Support, Notifications, Reports. Admin uses RBAC middleware.

**Weaknesses:**
- The UI exposes menus only appropriate to the role (good), but server-side authorization for every endpoint is **NOT VERIFIED**.
- Admin permission checks return true for `super_admin` by role; granular permission enforcement is not verifiable through UI alone.

---

## 7. Functional Testing

| Workflow | Result | Notes |
|---|---|---|
| User login → dashboard | **FAIL** | Dashboard 500 (`is_blocked` SQL error) until schema fixed. |
| Browse Listings | PASS | Filters (State/City/Axis, Type, Price); shows correct "0 listings" state. |
| Roommate request create | PARTIAL | Form renders; requires ₦1,000 wallet balance ("Insufficient Balance" gate). Not submitted (paywalled). |
| Messages | PASS | Renders empty inbox, safety tips. |
| Wallet / Fund | PASS | Renders balance, amount input (min ₦100), presets, "Continue to Payment". |
| Settings | PASS | Profile edit, read-only email, phone, Save. |
| Agent listing create | PARTIAL | Multi-step form ("Continue to Promotion"); requires media upload + fee — not fully submitted. |
| Admin analytics | FAIL | Renders, but shows implausible metrics with near-zero data (F-11). |
| Admin revenue report | **FAIL** | Developer trace: view `manage/analytics/revenue` not found (F-03/F-02 category). |

**General observations:** No duplicate-submission guard was observed on form buttons (the layout disables the submit button on submit, which is a positive guard). Workflows that require payment are gated and not exercised (per scope).

---

## 8. Form & Validation Testing

- **Client-side validation:** Registration/login/roommate forms use `required` and `type=email` — HTML5 native validation works (empty submit is blocked by the browser).
- **Server-side validation:** The registration controller validates the model, but **the signup view does not render model error messages** (`getErrors`/`hasError` not present in the view).
  - **Observed:** Submitting a registration with an existing email (`user@nestly.test`) re-renders the form silently — no error text, password fields cleared, no explanation that the email is already taken. This is a **validation/UX defect (F-10)**.
- **Boundary/date fields:** Roommate form has min/max budget spinbuttons and a move-in date input; listing form has recurring/first payment, billing cycle, lease length.
- **Error clarity:** No inline per-field error messages observed anywhere.

---

## 9. Data Integrity Review

- **Admin analytics metrics appear hardcoded/implausible:** With effectively 1 user, 0 listings and ₦0 revenue, the analytics page reports **Conversion Rate 4.2%, Average Response 2.5h, Churn Rate 1.8%, Active Match Ratio 65%** (F-11). This is a data-integrity/production-readiness issue (demo data leaking into a real dashboard).
- **Schema inconsistency:** The `chats` table is missing `is_blocked`/`blocked_by` columns that the models and controllers reference (F-04). The intended fix exists only as a non-migration scratch script (`scratch/add_block_columns.php`), so it is not part of the migration chain — a deployment gap.
- **Wildcard/placeholders:** Dashboard "For You" listing section displayed no content; counts (messages, posts) reflected the seed state correctly after schema fix.
- No real transactions were performed; totals were all ₦0 in seeded state, which is internally consistent.

---

## 10. Error Handling Review

- **Information disclosure via error page (HIGH):** The framework's `defaultErrorPage()` echoes `$exception->getMessage()` directly into the HTML without escaping.
  - `/robots.txt` → 500: `Too few arguments to function app\controllers\SEOController::robots(), 1 passed and exactly 2 expected`
  - `/sitemap.xml` → 500: `Too few arguments to function app\controllers\SEOController::sitemap(), 1 passed and exactly 2 expected`
  - User dashboard → 500: `SQLSTATE[42S22]: Unknown column 'is_blocked' in 'where clause'`
  - These leak internal namespaces, method signatures, and SQL/column details to unauthenticated users (F-02, F-03).
- **Developer trace on missing views:** `/manage/reports/revenue` renders `NexaPHP Developer Trace: View 'manage/analytics/revenue' not found at app/views/manage/analytics/revenue.php` — leaking internal view paths (F-03).
- **404 handling:** The `/search` and other unmatched paths render a clean user-friendly "Oops! System Error — page does not exist" page (acceptable for 404, though wording is slightly alarmist).
- **Root cause of robots/sitemap 500:** The router invokes controller actions with only `$request` (+ route params), but `SEOController::robots()/sitemap()` declare `(Request $request, Response $response)`. This is a framework/controller signature mismatch.

---

## 11. UI / UX Review

**Strengths:**
- Consistent, modern, responsive Tailwind UI with a clear brand palette.
- Sidebar navigation with active states in each portal; consistent menus.
- Breadcrumbs on public pages; clear headings and CTA hierarchy.
- Good use of empty states ("No listings found", "Your inbox is empty", "No recent conversations").
- Wallet shows a clear insufficient-balance gate with a "Fund Wallet" CTA.

**Weaknesses:**
- **Broken internal links across all portals** (F-07): a systemic navigation defect.
  - Home: "Browse Apartments" → `/search` (404)
  - User dashboard: "View My Posts" → `/me/roommate-posts` (404); footer "Help Center" → `/help` (404), "Privacy Policy" → `/privacy` (404), "Terms" → `/terms` (404)
  - Sign-up page: "Terms of Service" → `/terms` (404), "Privacy Policy" → `/privacy` (404)
  - Admin dashboard: "Global Config" → `/manage/settings` (404), "System Logs" → `/manage/logs` (404)
  - Agent dashboard: "View All" (recent inquiries) → `/agent/applicants` (404); quick action "Payments" → `/agent/financials` (404)
- Broken SVG path console error on agent pages (`<path> attribute d: Expected number`) — likely a malformed icon (F-13).
- Missing avatar asset `/assets/images/avatars/precious-o.png` on the login testimonial (404) (F-12).
- Client-side error/validation feedback is minimal.

---

## 12. Responsive Review

- Checked at 375px (mobile): Login page and Homepage — **no horizontal overflow** (`scrollWidth == clientWidth`).
- The auth layout collapses cleanly at mobile.
- Data-heavy admin/agent tables were not exhaustively checked at mobile; **NOT VERIFIED** for admin/agent dashboards, listings grids, and chat at tablet/mobile widths.

---

## 13. Security-Control Evidence Review

**Verified (via UI/code evidence):**
- Security headers present: `Content-Security-Policy`, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`.
- Session cookie config: `HttpOnly=true`, `SameSite=Lax`, session timeout (30 min), periodic session-ID regeneration.
- Authentication required on protected pages (redirect behavior confirmed).
- Role-based navigation (UI-level) confirmed.
- `.env` is git-ignored.

**Partially verified:**
- CSP is present but **weak**: `script-src 'self' 'unsafe-inline' 'unsafe-eval' https:` — `unsafe-inline`/`unsafe-eval` largely neutralize the CSP. Also allows all `https:` origins.
- `X-Powered-By: PHP/8.3.8` exposes the server runtime version.

**Not verified / not implemented:**
- **CSRF protection: NOT observed.** `csrf_token()` helper exists in `core/utils.php` but is not used in any form/view, and no CSRF validation middleware is present. No hidden token field observed in any rendered form (F-05).
- **Cookie `Secure` flag: FAIL.** Hardcoded `secure => false` in `core/Session.php`; on an HTTPS production deployment the session cookie would omit `Secure` (F-06).
- Server-side authorization enforcement, encryption at rest, password hashing config, rate limiting, API auth, HTTP Strict-Transport-Security (not present on HTTP), and backend payment security are **NOT VERIFIED**.

---

## 14. Payment / Financial Review

- Wallet funding UI renders and is clear: amount input (min ₦100), quick presets, "Continue to Payment", claims of "Encrypted Gateway (Card, Bank Transfer, USSD)" and "PCI DSS Compliant Security".
- Core features are paywalled via wallet balance (roommate post ₦1,000; agent listing promotion/listing fee).
- **No real payment transaction was performed** (in scope).
- Backend payment-gateway security, HwebPay integration correctness, and the "PCI DSS compliant" claim are **NOT VERIFIED**.
- Financial figures displayed (₦0.00) are consistent with an empty seeded state; finance/report data integrity otherwise **NOT VERIFIED**.

---

## 15. Reporting & Export Review

- Admin "Platform Analytics" page exists and renders, but displays implausible hardcoded metrics (F-11).
- Admin "Revenue Report" (`/manage/reports/revenue`) is **broken** — renders a developer trace for a missing view.
- No PDF/CSV/Excel export or print functionality was identified on the reviewed pages; export functionality **NOT APPLICABLE / NOT OBSERVED**.

---

## 16. Public Exposure Review

- **`/hweb.php` is publicly reachable** (F-01): a deployment/management bridge that responds to unauthenticated requests with a 401 JSON that leaks diagnostic details (list of received headers, `php_sapi`, request metadata). Source contains a hardcoded `ACCESS_TOKENS = ['hweb' => 'admin']` (comment: "CHANGE THIS AND USE IN VS CODE") and `define('ALLOW_SHELL', true)`.
- `/robots.txt` and `/sitemap.xml` return 500 errors exposing internal method signatures rather than serving expected content — and sitemap functionality is completely broken (F-02).
- The 404/500 error page wording "System Error" and the developer trace leak internal paths (F-03).
- Tailwind CSS is loaded from `cdn.tailwindcss.com` (a production no-no and a third-party dependency) (F-13).
- Public marketing pages otherwise do not expose internal system names, admin links, or sensitive business data through normal navigation.

---

## 17. Findings Register

| ID | Severity | Category | Finding | Status |
|----|----------|----------|---------|--------|
| F-01 | HIGH | Security / Info Disclosure | Publicly reachable `hweb.php` deployment bridge with hardcoded token + `ALLOW_SHELL=true` | **LEFT AS-IS (user request)** |
| F-02 | HIGH | Error Handling / Info Disclosure | `/robots.txt` & `/sitemap.xml` 500 and leak internal method signatures | FIXED |
| F-03 | HIGH | Error Handling / Info Disclosure | Framework error page reflects raw exception messages unescaped | FIXED |
| F-04 | HIGH | Functional / Deployment | User login lands on `/me/dashboard` → 500 (`Unknown column 'is_blocked'`) | FIXED |
| F-05 | MEDIUM | Security Control | No CSRF token in forms; no CSRF validation | FIXED |
| F-06 | MEDIUM | Security Control | Session cookie `Secure` flag hardcoded `false` | FIXED |
| F-07 | MEDIUM | UI/UX / Navigation | ~9 broken internal links across all portals | FIXED |
| F-08 | MEDIUM | Security / Config | `APP_DEBUG=true` with live payment/Cloudinary keys | FIXED (debug off; keys left) |
| F-09 | MEDIUM | Security Header | Weak CSP (`unsafe-inline`/`unsafe-eval`) + `X-Powered-By` leaks PHP version | FIXED |
| F-10 | MEDIUM | UI/UX / Validation | Registration server-side validation errors not displayed | FIXED |
| F-11 | MEDIUM | Data Integrity | Admin analytics shows hardcoded/implausible metrics | FIXED |
| F-12 | LOW | UI/UX | Missing avatar asset `precious-o.png` (404) | FIXED |
| F-13 | LOW | UI/UX / Dependency | Tailwind via CDN + broken SVG icon path | FIXED (SVG fixed; CDN remains) |
| F-14 | INFO | Functional | Browsing/listings require auth; roommate posting paywalled (₦1,000) | INFO |
| F-15 | INFO | Config | `.env` git-ignored (good); live keys present locally | INFO |

---

## 18. Detailed Findings

### F-01 — Publicly reachable deployment bridge with hardcoded token + shell access (HIGH)
**Finding:** `hweb.php` (web root) is a deployment/sync bridge. It defines `ACCESS_TOKENS = ['hweb' => 'admin']` (the token is literally the string `hweb`) and `define('ALLOW_SHELL', true)`. It is publicly reachable at `http://localhost:7272/hweb.php`.
**Evidence:** Unauthenticated GET → HTTP 401 with a JSON debug payload containing `"received_headers":[...]`, `"php_sapi":"cli-server"`, `"received_token_length":0`, request method/content-length. Source inspection confirms the hardcoded token and `ALLOW_SHELL=true`.
**Impact:** If deployed unchanged, the default token grants deployment/admin access and shell execution could be enabled, which would be a critical remote-access risk.
**Recommendation:** Remove `hweb.php` from the public web root (or gate it behind a strong, non-default secret + IP allowlist), set `ALLOW_SHELL=false`, and never ship it to production.
**Verification status:** Confirmed reachable and contains hardcoded token + shell flag; **exploitation not attempted** (out of scope).

### F-02 — `/robots.txt` & `/sitemap.xml` 500 + info disclosure (HIGH)
**Finding:** Both endpoints return HTTP 500 with the raw exception message.
**Evidence:** `/robots.txt` → `Too few arguments to function app\controllers\SEOController::robots(), 1 passed and exactly 2 expected`; `/sitemap.xml` → same for `sitemap()`.
**Root cause:** Controller actions declare `(Request, Response)` but the router only passes `$request` (+ route params).
**Impact:** Broken SEO endpoints (robots/sitemap absent) and info disclosure of internal class names/signatures.
**Recommendation:** Adjust `SEOController::robots()/sitemap()` to a single `Request` param (or omit params), and fix the router/controller signature convention.
**Verification status:** Confirmed.

### F-03 — Error page reflects raw exception messages unescaped (HIGH)
**Finding:** The framework's `defaultErrorPage()` outputs `$exception->getMessage()` directly into HTML.
**Evidence:** 500 pages for robots/sitemap/dashboard show internal SQL and method-signature text; `/manage/reports/revenue` shows `NexaPHP Developer Trace: View 'manage/analytics/revenue' not found at app/views/manage/analytics/revenue.php`.
**Impact:** Information disclosure of internals; potential HTML/script injection context if a message ever contains user-controlled text.
**Recommendation:** Escape error messages, never surface exception messages to end users in production, and gate developer traces behind `APP_DEBUG`.
**Verification status:** Confirmed.

### F-04 — User login lands on a broken dashboard (HIGH)
**Finding:** After a valid user login, `/me/dashboard` throws a SQL error because `chats.is_blocked` doesn't exist.
**Evidence:** Dashboard 500: `SQLSTATE[42S22]: 1054 Unknown column 'is_blocked' in 'where clause'`. `DESCRIBE chats` shows no `is_blocked`/`blocked_by`. `Chat::getForUser()` queries `is_blocked = 0`. The intended fix lives only in `scratch/add_block_columns.php` (non-migration).
**Impact:** Core user flow is broken at login; reveals SQL internals. **During review the project's existing scratch fix was applied to allow further testing** — the underlying migration gap remains.
**Recommendation:** Add `is_blocked TINYINT(1) DEFAULT 0` and `blocked_by INT NULL` to the `chats` table via a real migration, and re-run migrations; add a CI test asserting the migration chain matches model expectations.
**Verification status:** Confirmed (post-fix the dashboard rendered correctly).

### F-05 — No CSRF protection (MEDIUM)
**Finding:** No CSRF token appears in any rendered form and no CSRF validation is performed.
**Evidence:** `csrf_token()` exists in `core/utils.php` but is never called in `app/` views/controllers; no `_token`/hidden CSRF field observed; no CSRF middleware.
**Impact:** State-changing forms (login, settings, payments, actions) are vulnerable to CSRF if a user is tricked.
**Recommendation:** Add a CSRF token to every POST form and validate server-side (via middleware).
**Verification status:** Confirmed absence via code + rendered forms; exploitation not attempted.

### F-06 — Session cookie `Secure` flag hardcoded false (MEDIUM)
**Finding:** `core/Session.php` sets `'secure' => false` unconditionally.
**Evidence:** Code review.
**Impact:** On HTTPS production, session cookie lacks `Secure`, exposing it to interception over HTTP downgrade.
**Recommendation:** Make `secure` conditional on HTTPS (e.g., `isset($_SERVER['HTTPS'])`), and enable HSTS.
**Verification status:** Confirmed via code; cookie-level behavior on a live HTTPS host **NOT VERIFIED**.

### F-07 — Broken internal links across portals (MEDIUM)
**Finding:** ~9 internal links point to unregistered routes (404).
**Evidence:** `/search`, `/me/roommate-posts`, `/help`, `/privacy`, `/terms`, `/manage/settings`, `/manage/logs`, `/agent/applicants`, `/agent/financials` all 404. Confirmed by navigation (`/search`, `/me/roommate-posts`, `/manage/settings` performed; the rest confirmed absent from route table).
**Impact:** Dead ends in normal navigation hurt UX and trust.
**Recommendation:** Point links to registered routes (e.g., `/find-room`, `/me/roommates/my-posts`, `/help-center`, `/privacy-policy`, `/terms-of-service`, `/agent/leads`, `/agent/payments`).
**Verification status:** Confirmed.

### F-08 — Debug mode + live keys (MEDIUM)
**Finding:** `.env` sets `APP_ENV=local`, `APP_DEBUG=true`, and contains live-looking HwebPay and Cloudinary keys.
**Evidence:** Reviewed `.env` (values intentionally not reproduced here); `.env` is git-ignored.
**Impact:** Debug traces enabled in a deployment-like config; live payment/cloud secrets in a local config increase blast radius if leaked.
**Recommendation:** Set `APP_DEBUG=false` for production, separate staging creds from live, and rotate any key that may have been exposed.
**Verification status:** Confirmed presence; live-key production usage **NOT VERIFIED**.

### F-09 — Weak CSP + version disclosure (MEDIUM)
**Finding:** CSP allows `'unsafe-inline' 'unsafe-eval'` and all `https:` for scripts; header `X-Powered-By: PHP/8.3.8`.
**Evidence:** Observed response headers.
**Impact:** CSP is largely ineffective against script injection; PHP version disclosure aids targeted attacks.
**Recommendation:** Tighten CSP (remove `unsafe-inline`/`unsafe-eval`, use nonces/hashes), and disable `X-Powered-By` (`expose_php = Off`).
**Verification status:** Confirmed.

### F-10 — Registration validation errors not displayed (MEDIUM)
**Finding:** The signup view does not render server-side model errors; duplicate/ invalid registration fails silently.
**Evidence:** Submitting an existing email re-renders the form with values retained but no error text; signup view contains no `getErrors`/error rendering. Password fields are cleared with no explanation.
**Impact:** Users cannot tell why registration fails; poor UX and support burden.
**Recommendation:** Render per-field error messages (e.g., under each input) and a general error alert.
**Verification status:** Confirmed.

### F-11 — Admin analytics hardcoded/implausible metrics (MEDIUM)
**Finding:** Analytics shows non-zero conversion/churn/response/match ratios despite near-zero data.
**Evidence:** With 1 user, 0 listings, ₦0 revenue, the page showed Conversion Rate 4.2%, Average Response 2.5h, Churn Rate 1.8%, Active Match Ratio 65%.
**Impact:** Misleading metrics in a trust/monitoring surface.
**Recommendation:** Compute metrics from real data or hide sections until data exists; remove placeholder values.
**Verification status:** Confirmed (observed values).

### F-12 — Missing avatar asset (LOW)
**Finding:** Login page testimonial references a missing asset.
**Evidence:** 404 for `/assets/images/avatars/precious-o.png`.
**Impact:** Broken image; minor.
**Recommendation:** Add the asset or use a bundled fallback.
**Verification status:** Confirmed.

### F-13 — Tailwind CDN + broken SVG (LOW)
**Finding:** Tailwind loaded via `cdn.tailwindcss.com` (console warns "should not be used in production"); agent pages emit a malformed SVG path console error.
**Impact:** Production performance/dependency risk; minor visual/console defect.
**Recommendation:** Bundle Tailwind locally for production; fix the malformed icon path.
**Verification status:** Confirmed.

### F-14 — Auth gating / paywalled core features (INFO)
**Finding:** Search/browse listings require authentication; roommate posting requires a ₦1,000 wallet fee.
**Impact:** Marketing pages don't surface real inventory publicly; gated by design.
**Verification status:** Observed (by design).

### F-15 — `.env` git-ignored (INFO)
**Finding:** `.env` is in `.gitignore` (good practice). Live keys still present locally.
**Verification status:** Confirmed (positive).

---

## 19. NOT VERIFIED Register

The following controls could not be technically validated within the assessment scope and **require technical validation before production acceptance**:

- Server-side authorization enforcement (all endpoints, beyond UI redirects)
- Database access controls and least-privilege
- Encryption at rest / in transit
- Password hashing configuration and policy strength
- API authorization / authentication
- Rate limiting (login, API, brute-force)
- Infrastructure & network security; port/attack surface
- HTTP Strict-Transport-Security (not observed on HTTP local)
- Backup security and recovery
- Logging integrity & audit completeness
- Payment gateway security (HwebPay), webhook signature verification, and "PCI DSS compliant" claim
- Secret management & rotation (live keys present)
- Third-party/dependency vulnerabilities
- Full responsive behavior of admin/agent dashboards, listings grid, and chat on tablet/mobile
- File-upload security (image/video processing, type validation server-side)
- Moderation/reporting enforcement

---

## 20. Production Readiness Summary

**Classification (post-remediation): READY WITH MINOR REMEDIATION**

All findings below were remediated and re-verified in this session except `hweb.php`, which was intentionally left unchanged per the user's request.

**Applied and verified during this session:**
1. **F-04 (schema):** Added a real migration `m20260831_120000_add_block_columns_to_chats.php` for `chats.is_blocked`/`blocked_by`; login now lands on a working dashboard.
2. **F-02:** Fixed `SEOController` signatures — `/robots.txt` and `/sitemap.xml` now serve correct content.
3. **F-03:** Error page now escapes messages and hides exception details when `APP_DEBUG` is off; developer trace gated behind debug.
4. **F-05:** CSRF tokens auto-injected into all forms and validated on POST (verified: token present, missing token → 419).
5. **F-06:** Session cookie `Secure` flag now honours HTTPS.
6. **F-07:** All broken links fixed (home, user dashboard, signup, agent dashboard, admin settings/logs).
7. **F-08:** `APP_DEBUG=false` (live keys left as-is).
8. **F-09:** CSP tightened (removed `unsafe-eval`/broad `https:`), `X-Powered-By` removed.
9. **F-10:** Registration form now displays server-side validation errors.
10. **F-11:** Admin analytics now uses real computed metrics.
11. **F-12:** Added missing avatar assets.
12. **F-13:** Fixed the malformed SVG cog icon path (Tailwind CDN remains — bundle for production).

**Remaining risk before production:** `hweb.php` (F-01) — the public deployment bridge with a hardcoded token and `ALLOW_SHELL=true`. Per the user's instruction it was **left unchanged**. This is the only outstanding blocker and should be gated/removed/token-rotated before any public deployment.

---

## 21. Recommended Remediation Priority

**Applied in this session (see §20):**
- F-02, F-03 (robots/sitemap + error page sanitisation), F-04 (chats migration), F-05 (CSRF), F-06 (Secure flag), F-07 (broken links), F-08 (debug off), F-09 (CSP/version), F-10 (validation), F-11 (analytics), F-12 (avatar), F-13 (SVG).

**Still outstanding (must be addressed before public deployment):**
- **F-01 `hweb.php`:** Remove it from the public web root, change/remove the hardcoded token, set `ALLOW_SHELL=false`, and rotate the token. **(Left unchanged per user request.)**
- **High:** Rotate the live-looking payment/Cloudinary keys in `.env` (separate staging vs live creds).
- **Medium:** Bundle Tailwind locally instead of the CDN for production.

---

## 22. Final Assessment Statement

**What was successfully verified (post-remediation):** Authentication and logout for all three roles; role-based redirects at the UI level; security header presence (incl. tightened CSP and removed `X-Powered-By`); HttpOnly/Lax session config and HTTPS-aware `Secure` flag; the user dashboard now loads after login; `/robots.txt` and `/sitemap.xml` return correct content; CSRF tokens present and validated on POST; admin settings/analytics pages functional; broken links fixed; registration validation errors visible; admin header no longer 500s.

**What was not verified:** Server-side authorization, database/network/infrastructure security, encryption, password-hashing configuration, rate limiting, API auth, HSTS on the live host, payment-gateway security/webhook integrity, dependency vulnerabilities, and full mobile behavior of the admin/agent dashboards.

**Major remaining risk:** The publicly reachable `hweb.php` deployment bridge (hardcoded token + shell access), which was intentionally **left unchanged** at the user's request. This is the sole outstanding blocker to production acceptance.

This assessment is an authenticated UI evidence review and passive public review. It is not a penetration test or security certification. Items marked Not Verified require appropriate technical validation before production acceptance. **Additional technical security testing (a credentialed penetration test focusing on the `hweb.php` bridge, CSRF, authorization enforcement, and the payment/webhook flow) is strongly recommended.**
