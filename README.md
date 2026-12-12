# 3GM GLPI Plugins

A collection of open-source plugins for **GLPI 12**, developed and maintained by **3GM**. Each subdirectory in this repository contains a standalone plugin.

## Available Plugins

| Plugin | Directory | Version | GLPI Compatibility | Description |
| :--- | :--- | :--- | :--- | :--- |
| **x-tactical** | [`xtactical/`](xtactical/) | 1.3 | 12.x | Adds customizable **Take Control** and **Remote Background** buttons on the Computer form with dynamic URL variables (`{remoteid}`, `{platform}`, `{os}`, `{name}`, `{serial}`) and independent new tab or pop-up window options. |
| **x-entitymail** | [`xentitymail/`](xentitymail/) | 1.3 | 12.x | Adds a **Ticket Routing Emails** multiline field to Entities (under **Advanced Information**) to route incoming mail-collector tickets by exact sender email or domain (`acme.com`, `@acme.net`, `*@acme.org`) with exact-match priority, and optionally auto-populates each new Entity's inventory TAG with its Entity ID via plugin settings. |

## General Installation

Because this repository holds multiple plugins, install only the specific plugin folder(s) you need into your GLPI `plugins/` directory—do not copy the entire repository root.

1. **Download the plugin** by grabbing its individual `.zip` archive from the **Releases** page (or clone this repository and copy the desired plugin folder, such as `xtactical/` or `xentitymail/`).
2. **Extract or copy the plugin folder** into your GLPI installation's `plugins/` directory:
   ```text
   <glpi_root>/plugins/<plugin_folder>/
   ```
3. **Set file ownership** to your web server user (e.g., `www-data`):
   ```bash
   chown -R www-data:www-data <glpi_root>/plugins/<plugin_folder>
   ```
4. **Install and enable the plugin** in GLPI under **Setup > Plugins** (or via CLI with `php bin/console plugin:install <plugin_folder>` and `php bin/console plugin:activate <plugin_folder>`).

Refer to each plugin's individual `README.md` for specific requirements and configuration instructions.

## License

Copyright (C) 2026 3GM

Unless otherwise noted in a plugin's directory, all plugins in this repository are free software: you can redistribute them and/or modify them under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

These plugins are distributed in the hope that they will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with this repository (see the [LICENSE](LICENSE) file). If not, see <https://www.gnu.org/licenses/>.