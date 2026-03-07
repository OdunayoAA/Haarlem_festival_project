# Haarlem Festival – Teammate Handoff (Current Architecture)

This README documents the latest implementation and what each teammate can reuse for `Yummy`, `History`, `Dance`, and `Jazz`.

## 1) Quick Start


## To import database from root(you need to do thius or else it wont work). copy the command below and paste it in your terminal

Get-Content -Raw -LiteralPath ".\Haarlem_festival.sql" | docker compose exec -T mysql mariadb -uroot -psecret123 Haarlem_festival



### URLs
- App: `http://localhost:8083`
- phpMyAdmin: `http://localhost:8082`

### SMTP (`email.env` in project root)
- `SMTP_HOST`
- `SMTP_PORT`
- `SMTP_USER`
- `SMTP_PASS`
- `SMTP_FROM`




## 3) What Is Already Implemented

### Homepage (strict DB-backed)
- Controller: `HomepageController`
- Mapper: `HomepageRequestMapper`
- Service: `HomepageService`
- Repository: `HomepageRepository`
- ViewModel: `HomepageViewModel`
- Views: `Views/Home/Index.php`, `Views/admin/homepage_edit.php`

### Story (DB-backed + admin CMS)
- Controller: `StoryController`
- Mapper: `StoryRequestMapper`
- Service: `StoryService`
- Repository: `StoryRepository`
- Views:
  - Public: `Views/events/Story/HomePage.php`, `Views/events/Story/DetailPage.php`
  - Admin: `Views/admin/edit_story_homepage.php`, `Views/admin/edit_story_detailpage.php`

  ## 4) DTO + Mapper Pattern was created to reduce the weight on services

  ### DTOs already created

  Homepage:
  - `app/src/Dto/Homepage/HomepageData.php`

  Story:
  - `app/src/Dto/Story/StoryHomepageData.php`
  - `app/src/Dto/Story/StoryDetailData.php`

  ### Mappers already created

  - `app/src/Mappers/HomepageRequestMapper.php`
  - `app/src/Mappers/StoryRequestMapper.php`

  ### Why this exists

  - Keeps controllers thin (no raw `$_POST` parsing logic in controllers).
  - Centralizes input normalization/validation/sanitization.
  - Makes service layer consume typed payloads instead of loose arrays.
  - Reduces duplicate mapping code across modules.

  ### How you could  use this

  For each new event module (`Yummy`, `History`, `Dance`, `Jazz`):

  1. Create event DTO(s) for write operations (example: `JazzHomepageData`, `JazzDetailData`).
  2. Create one mapper (example: `JazzRequestMapper`) to map `$_POST` and `$_FILES` into DTO(s).
  3. In controller:
    - verify auth + csrf,
    - call mapper,
    - pass DTO to service.
  4. In service:
    - validate business rules,
    - convert DTO into `PageSection` persistence model,
    - call repository.

  Do may skip DTO/mapper but avoid  passing raw request arrays directly into service.

  ## 5) DB Model to Reuse (for all events)

Use shared tables:
- `event_types`
- `events`
- `pages`
- `page_sections`
- plus related session/pricing/media tables when needed.

### Content strategy
- One page per event area (example slug: `jazz`, `dance`, `history`, `yummy`).
- Store sections in `page_sections.section_type` (e.g. `hero`, `about`, `cards`, `pricing`, etc.).
- Store structured content as JSON in `page_sections.content` when needed.
- Store image path in `page_sections.image_url`.

## 6) Reusable Code Inventory

Teammates could reuse these parts directly:

- `ImageUploadService`
  - shared upload validation/storage for all event CMS forms.
-


## 10) Migrations (Updated)

Old migration chain has been removed and replaced with one baseline migration file:

- `app/db/migrations/20260306190000_create_current_app_schema.php`

Use this latest one.

Run migrations:
```powershell
docker compose exec php sh -lc "cd app && php vendor/bin/phinx migrate -c phinx.php"
```

## 11) Notes

- Keep file and namespace casing consistent.
- Keep method-top comments in controller/service/repository/mapper methods.
- Extend current patterns; avoid introducing parallel architectures. so we dont keep chaning every 3 days. i used my whole evening to try get things back on tracj#.


## CMS is currently for homepage and Story

when you take a look at it, we can then create a reuseable base code for cms to make things easier. thanks guys.
