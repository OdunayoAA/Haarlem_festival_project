# Haarlem Festival – Project Guide

Dear Teammmates This README is written for you to understand the current CMS architecture and extend it for your events.

---

## 1) Quick start

### Prerequisites

- Docker + Docker Compose
- Git

### Start app

```powershell
docker compose up -d --build
```

### URLs

- App: `http://localhost:8083`
- phpMyAdmin: `http://localhost:8082`

### Ports

- Nginx: `8082:80`
- phpMyAdmin: `8081:80`
- MariaDB: `3307:3306`

### SMTP config (required for auth emails)

Create `email.env` in project root with:

- `SMTP_HOST`
- `SMTP_PORT`
- `SMTP_USER`
- `SMTP_PASS`
- `SMTP_FROM`

---

## 2) High-level architecture

- Framework style: custom MVC + FastRoute
- Entry point: `app/public/index.php`
- Layers:
  - Controller → Service → Repository → DB
  - ViewModel for view-facing data formatting
- DB migrations: Phinx (`app/phinx.php`, `app/db/migrations`)

### Main folders

- `app/src/Controllers` – HTTP endpoints
- `app/src/Services` – business logic + validation + upload rules
- `app/src/Repository` – SQL access
- `app/src/Models` – typed models + update DTOs
- `app/src/ViewModels` – page-specific view data
- `app/src/Views` – templates (public + admin CMS)
- `app/public/css` – styling

---

## 3) CMS data model (shared by all events)

The project already has a reusable CMS schema in the same database:

- `cms_pages` – one row per editable page/event
  - important: `slug`, `event_name`, `publication_status`
- `cms_sections` – sections for a page (hero, cards, etc.)
- `cms_fields` – key/value fields per section (`text`, `html`, `url`, `number`, `boolean`, `media`)
- `cms_media` – optional media records

Created by migration:

- `app/db/migrations/20260225130000_create_cms_content_tables.php`

Important: current `event_name` enum values are:
`homepage`, `dance`, `jazz`, `story`, `history`, `yummy`

So History/Jazz/Dance/Yummy can already use this schema without creating separate tables.

---

## 4) What is CMS-enabled today?

### ✅ Homepage (fully CMS-backed)

Flow:

- Controller: `HomepageController`
- Service: `HomepageService`
- Repository: `HomepageRepository` (extends shared `EventCmsRepository`)
- Public view: `Views/Home/Index.php`
- Admin view: `Views/admin/homepage_edit.php`

Pattern used:

- Strongly typed model (`Models/Homepage.php`)
- Field definition map in repository (`homepageFieldDefinitions()`)
- Service validates and sanitizes values
- Images are uploaded to `/public/uploads` and saved as paths in `cms_fields`

### ✅ Story (CMS-backed, more dynamic)

Flow:

- Controller: `StoryController`
- Service: `StoryService`
- Repository: `StoryRepository` (extends shared `EventCmsRepository`)
- Public views: `Views/events/Story/HomePage.php`, `DetailPage.php`
- Admin views: `Views/admin/edit_story_homepage.php`, `edit_story_detailpage.php`

Pattern used:

- Dynamic section/field reading into `Models/Story`
- Supports structured JSON fields (`cards_json`, `images_json`)
- Multiple admin form modes (`single_field`, `story_cards`, `detail_content`, etc.)

---

## 5) Shared CMS base you should reuse

`app/src/Repository/EventCmsRepository.php` already gives reusable helpers:

- ensure/find page by `event_name`
- ensure section
- upsert field value
- insert defaults only if missing
- map DB rows to models

This is the core reason we can keep **one shared CMS schema** for all events.

---

## 6) Recommended way to add CMS for History, Jazz, Dance, Yummy

Use the **Story pattern** for flexible content-heavy pages, or the **Homepage pattern** for strict strongly-typed pages.

### Step-by-step checklist (per event)

Example event name: `jazz`.

1. **Create repository interface + implementation**
   - `IJazzRepository` and `JazzRepository extends EventCmsRepository`
   - Add methods like:
     - `getJazzPage()`
     - `getJazzSections()`
     - `getSectionFields(int $sectionId)`
     - `upsertTextField(...)`
     - `ensureTextFieldDefault(...)`
   - Ensure page via `ensureEventPageId('jazz', 'jazz', 'Jazz')`

2. **Create service layer**
   - `IJazzService` and `JazzService`
   - Add:
     - `getJazzContent()`
     - update methods for fields/cards/gallery as needed
   - Put validation, sanitization, upload handling here

3. **Create content model + view model**
   - `Models/Jazz.php` (similar to `Story` read model)
   - `ViewModels/JazzViewModel.php`

4. **Create controller**
   - `JazzController`
   - Public actions (example):
     - `index()`
     - `detail()` (optional)
   - Admin actions (example):
     - `editJazzHomepage()`
     - `updateJazz()`
   - Protect admin methods with `requireRole(UserRole::Admin->value)`

5. **Create views**
   - Public views under `Views/events/Jazz/`
   - Admin views under `Views/admin/` (or event-specific admin folder)
   - Use existing Story admin pages as template for form structure

6. **Register routes** in `app/public/index.php`
   - Public routes (example):
     - `GET /events/jazz`
   - Admin routes (example):
     - `GET /admin/jazz/homepage`
     - `POST /admin/jazz`

7. **Seed default fields in service**
   - On first read, call `ensureTextFieldDefault(...)` for all required section/field keys
   - This avoids manual SQL setup for editors

8. **Wire navbar links**
   - Update event dropdown links if needed

Repeat this for `history`, `dance`, and `yummy` by changing event slug and defaults.

---

## 7) Naming conventions (important)

Keep these consistent across all events:

- `event_name` in DB: `history | jazz | dance | yummy`
- Section keys: lowercase snake_case (`hero`, `highlights`, `detail_top`)
- Field keys: lowercase snake_case (`title`, `body_html`, `cards_json`)
- File naming:
  - `XxxController.php`
  - `XxxService.php`, `IXxxService.php`
  - `XxxRepository.php`, `IXxxRepository.php`
  - `XxxViewModel.php`

This keeps query/update helpers reusable and predictable.

---

## 8) Migration notes

Current schema already supports the 6 event names, so no new table is needed for History/Jazz/Dance/Yummy.

Only create a new migration when:

- adding a brand new event name not in enum
- adding new CMS column/index behavior globally

Run migrations inside the PHP container (from project root):

```powershell
docker compose exec php sh -lc "cd app && php vendor/bin/phinx migrate -c phinx.php"
```

---

## 9) Data safety and validation rules

Follow existing rules used in Homepage/Story services:

- Validate numeric fields (`> 0` where required)
- Sanitize rich text (`strip_tags` allowlist pattern)
- Restrict links to internal URLs where needed
- Validate uploads:
  - allowed mime types: jpg/png/webp
  - size limit checks
  - save to `/public/uploads`

Do not place this logic in controllers.

---

## 10) Current routes overview (important CMS-related)

Defined in `app/public/index.php`:

- Homepage public: `GET /`
- Homepage CMS admin:
  - `GET /admin/homepage`
  - `POST /admin/homepage`

- Story public:
  - `GET /events/stories`
  - `GET /events/stories/detail`
- Story CMS admin:
  - `GET /admin/story`
  - `GET /admin/story/homepage`
  - `GET /admin/story/detailpage`
  - `POST /admin/story`

- Yummy public:
  - `GET /yummy`

---

## 11) Team implementation plan (recommended)

1. **History teammate**: implement `HistoryController/Service/Repository/ViewModel` (Story-style)
2. **Jazz teammate**: same pattern as History
3. **Dance teammate**: same pattern as History
4. **Yummy teammate**: migrate current static Yummy page into CMS using same pattern
5. After all 4 are done, standardize admin UX and field naming across events

---

## 12) Troubleshooting

### Case-sensitive paths (Windows/Git)

Be careful with folder casing (example: `Config` vs `config`).

### No CMS content showing

Check:

- event route points to correct controller
- service calls default-field seeding
- `event_name` used in repository matches enum value

### Upload failures

Check:

- PHP upload limits
- mime type validation
- `/app/public/uploads` writable in container

---

## 13) Summary

- You already have a reusable CMS database design.
- Homepage and Story prove two valid patterns.
- Use `EventCmsRepository` + per-event service/controller/view model to add History/Jazz/Dance/Yummy quickly.
- Do **not** create separate event tables; keep all editable event content in `cms_pages/cms_sections/cms_fields/cms_media`.
