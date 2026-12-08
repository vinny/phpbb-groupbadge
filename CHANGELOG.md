# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0-a1] - 2026-12-08

### Added

- Extension metadata (`composer.json`) and GPL-2.0 license (`license.txt`).
- Extension lifecycle handler (`ext.php`) with phpBB 3.3.0+ / PHP 7.2.0+ checks and automatic creation of `/images/groupbadge/` with `index.htm` on enable.
- Database migration (`migrations/v100/install_schema.php`) for the `phpbb_groupbadge` table.
- Base Symfony configuration (`config/tables.yml` and `config/services.yml`).
- Initial English ACP language strings (`language/en/info_acp_groupbadge.php`).
- Project documentation (`README.md` and `CHANGELOG.md`).
- ACP module registration migration (`migrations/v100/install_acp_module.php`) under **Users and Groups -> Groups** (`ACP_GROUPS`) and module entry files (`acp/groupbadge_info.php`, `acp/groupbadge_module.php`).
- Badge storage/caching service (`service/badge_manager.php`) and image upload/listing service (`service/image_manager.php`).
- ACP management controller (`controller/acp_controller.php`) with group listing, badge configuration form, image upload to `/images/groupbadge/`, enable/disable toggle, and badge removal.
- ACP Twig template, stylesheet, live preview script (`adm/style/acp_groupbadge.*`), and English ACP language strings (`language/en/acp_groupbadge.php`).
- Badge HTML renderer service (`service/badge_renderer.php`) with per-request caching, safe CSS sanitization, Font Awesome / local image icon rendering, and group color fallback.
- Event listener (`event/listener.php`) replacing user and group ranks (`core.get_user_rank_after`, `core.get_group_rank_after`) with active default-group badges and handling cache/record cleanup on group updates and deletions.
- Frontend template event (`styles/all/template/event/overall_header_head_append.html`) loading the badge stylesheet across all styles.
- Scoped, responsive badge stylesheet (`styles/all/theme/groupbadge.css`) with Font Awesome and local image icon support.
- Icon position option (`icon_position`) supporting inside left, inside right, outside left, and outside right of the badge.
- Font size option (`font_size`, 9–20 px) with proportional badge padding and outside icon height scaling.
- Standalone **Upload** button in the ACP badge form (with AJAX upload and non-JS POST fallback) so uploaded images are added, selected, and shown in the live preview before saving.
- JavaScript and CSS linting configuration (`package.json`, `eslint.config.js`, `.stylelintrc.json`) with `npm run lint` (`lint:js` and `lint:css`).
- GitHub Actions CI workflows (`.github/workflows/tests.yml` and `.github/workflows/release.yml`) and `.gitattributes` to exclude development files from release archives.
- PHPUnit configuration (`phpunit.xml.dist`) with unit tests (`tests/service/badge_renderer_test.php`, `tests/event/listener_test.php`) and functional ACP/frontend test (`tests/functional/acp_groupbadge_test.php`).

### Changed

- Simplified ACP color fields to show only the native color picker button (without separate hex text inputs).
- Changed the ACP border radius field to a numeric input (`0`–`100`) with a static `px` suffix.
- Allowed selecting server-uploaded `.svg` files under **Existing image** while keeping web uploads restricted to GIF, JPG, PNG, and WebP.
- Replaced the free-text font family input with a visual dropdown list displaying each web-safe font in its own typeface.
- Refined badge pill proportions (`min-height: 24px`, `padding: 4px 14px`, `12px` bold centered text) and scaled outside icons to match the badge height.
- Prefixed the uploaded images directory to `/images/vinny_groupbadge/`, switched `index.htm` creation to `$filesystem->touch()`, and added `purge_step()` in `ext.php` to remove the directory when deleting extension data.
- Centered the **Preview**, **Status**, and **Actions** columns in the ACP group list, replaced text links with native phpBB ACP action icons, and enabled AJAX toggle and delete callbacks.

### Fixed

- Fixed asymmetric horizontal spacing inside badges by hiding empty icon wrappers in the ACP live preview and resetting prosilver `.icon` padding/fixed width inside badges.
- Fixed upload error translation in the ACP by loading phpBB’s `posting` language file and ordering `filesystem_exception` before `runtime_exception`.
- Replaced `htmlspecialchars()` with phpBB’s `utf8_htmlspecialchars()` in `service/badge_renderer.php` and added an explicit `(int)` cast inline in `service/badge_manager.php` to pass phpBB EPV validation cleanly.
- Updated `ext.php` (`is_enableable()`), `composer.json` (`composer/installers`), and `overall_header_head_append.html` to match official phpBB extension conventions.
- Fixed cancelling the non-AJAX delete confirmation (`No`) rendering an empty ACP table by redirecting back to the group badge list.
