# x-tactical (GLPI 12 Plugin)

Developed by **3GM**. Adds a customizable button on the **Computer** form that links directly to Tactical RMM using the machine's `tacticalrmm` Remote ID from the **Remote Management** tab.

## Requirements

* GLPI 12.x
* PHP 8.3+
* GLPI Agent reporting a `tacticalrmm` Remote Management ID

## Installation

1. Copy the `xtactical` directory to `<glpi_root>/plugins/xtactical`.
2. Set ownership to the web server user (e.g., `chown -R www-data:www-data plugins/xtactical`).
3. In GLPI, go to **Setup > Plugins**, then **Install** and **Enable** **x-tactical**.

## Configuration

1. Go to **Setup > Plugins** and click the wrench (Configure) icon next to **x-tactical**.
2. Set **URL Template** using `{remoteid}` as the placeholder (default: `https://rmm.yourdomain.com/takecontrol/{remoteid}`).
3. Set **Button Label** to your preferred text and click **Save**.

## License

Copyright (C) 2026 3GM. Licensed under the GNU General Public License v3.0 or later — see the [LICENSE](LICENSE) file for details.