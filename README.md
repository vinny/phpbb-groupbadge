# Group Badge [![Tests](https://github.com/vinny/phpbb-groupbadge/actions/workflows/tests.yml/badge.svg)](https://github.com/vinny/phpbb-groupbadge/actions/workflows/tests.yml)

Group Badge is a phpBB 3.3.x extension that replaces standard user ranks (title and image) with custom CSS badges linked to each user’s default group.

> [!NOTE]
> Current pre-release version: `1.0.0-a1`.

## Overview

- Replaces both the rank title and rank image wherever phpBB displays user ranks.
- Displays a badge based on the user’s default group, falling back to the standard rank when no badge is active for that group.
- Supports custom badge text, Font Awesome icons or uploaded local images, custom background and text colours (defaulting to the group colour), font family, and border radius.
- Stores uploaded badge images in `/images/vinny_groupbadge/` at the board root.

## Requirements

- phpBB `3.3.0` or newer
- PHP `7.2.0` or newer

## Installation

1. Copy the extension files into `ext/vinny/groupbadge/` inside your phpBB installation.
2. In the Admin Control Panel, go to **Customise -> Manage extensions**.
3. Locate **Group Badge** under **Disabled Extensions** and click **Enable**.

When enabled, the extension creates `/images/vinny_groupbadge/` (with a blank `index.htm`) and creates the `phpbb_groupbadge` database table. Disabling the extension preserves uploaded images; deleting extension data removes `/images/vinny_groupbadge/` along with the database table.

## Support

If you find this extension useful, you can support its development on Ko-fi:

[![ko-fi](https://ko-fi.com/img/githubbutton_sm.svg)](https://ko-fi.com/J3J51IS0BE)

## License

[GNU General Public License v2](license.txt)
