# Nestly

> Student accommodation marketplace with a security-hardened PHP core.

`PHP 8.3` · `MySQL` · `Composer`

---

## Overview

Nestly lists student housing and connects students with verified landlords. The application ships with a
hardenened core: CSRF on every state-changing request, prepared statements throughout, upload
validation, and a documented penetration-test report and QA pass kept in the repository.

## Features

- Landlord, student and admin roles
- Listing search with filters and geolocation
- Application and booking workflow
- Reviewed security posture (see `PENTEST_Report_Nestly.md`)
- QA report and test plan in-repo

## Tech Stack

- PHP 8.3
- MySQL
- Composer

## Project Structure

```
nestly/
├── `app/` — domain logic and controllers
├── `core/` — framework core
├── `routes/` — route definitions
├── `tests/` — PHPUnit suite
```

## Getting Started

```bash
git clone https://github.com/codebyhweb/nestly
```

```
cp .env.example .env
```

```
composer install
```

```
php migrations.php
```

## Configuration

Secrets are never committed. Copy `.env.example` to `.env` and supply your own values.

Read `PENTEST_Report_Nestly.md` and `QA_Report_Nestly.md` for the security and QA reviews.

## License

MIT — see [LICENSE](LICENSE).

---

Built by [CodeByHWeb](https://github.com/codebyhweb).
