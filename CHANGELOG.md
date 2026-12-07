# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Extension metadata (`composer.json`) and GPL-2.0 license (`license.txt`).
- Extension lifecycle handler (`ext.php`) with phpBB 3.3.0+ / PHP 7.2.0+ checks and automatic creation of `/images/groupbadge/` with `index.htm` on enable.
- Database migration (`migrations/install_schema.php`) for the `phpbb_groupbadge` table.
- Base Symfony configuration (`config/tables.yml` and `config/services.yml`).
- Initial English ACP language strings (`language/en/info_acp_groupbadge.php`).
- Project documentation (`README.md` and `CHANGELOG.md`).
