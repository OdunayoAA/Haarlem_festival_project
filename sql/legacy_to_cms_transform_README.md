# Legacy to CMS migration runbook

## Goal

Move old schema data (events/pages/page_sections/etc.) into the new CMS schema used by the project.

## Files

- Transform SQL: [legacy_to_cms_transform.sql](legacy_to_cms_transform.sql)

## Steps

1. Import old dump into a temporary source database:
   - `docker compose exec -T mysql mariadb -uroot -psecret123 -e "DROP DATABASE IF EXISTS Haarlem_legacy_import; CREATE DATABASE Haarlem_legacy_import CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci;"`
   - `Get-Content "<path-to-old-dump>.sql" | docker compose exec -T mysql mariadb -uroot -psecret123 Haarlem_legacy_import`

2. Run the transform into the current target database (`Haarlem_festival`):
   - `Get-Content "sql/legacy_to_cms_transform.sql" | docker compose exec -T mysql mariadb -uroot -psecret123`

3. Quick checks:
   - `docker compose exec -T mysql mariadb -uroot -psecret123 -N -e "SELECT slug,event_name,publication_status FROM Haarlem_festival.cms_pages ORDER BY id;"`
   - `docker compose exec -T mysql mariadb -uroot -psecret123 -N -e "SELECT p.slug,s.section_key,COUNT(f.id) FROM Haarlem_festival.cms_sections s JOIN Haarlem_festival.cms_pages p ON p.id=s.page_id LEFT JOIN Haarlem_festival.cms_fields f ON f.section_id=s.id GROUP BY p.slug,s.section_key ORDER BY p.slug,s.section_key;"`

## Notes

- Script is designed to be idempotent (`ON DUPLICATE KEY UPDATE`).
- It maps Homepage and Yummy content from the old schema.
- Story remains intact in CMS unless old source has explicit story-equivalent content to map.
