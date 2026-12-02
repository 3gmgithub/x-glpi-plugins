# x-tactical (GLPI 12 Plugin)

Developed by **3GM**. Adds customizable **Take Control** and **Remote Background** buttons on the **Computer** form that link directly to Tactical RMM using the machine's `tacticalrmm` Remote ID from the **Remote Management** tab.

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
2. Configure the **Take Control** and **Remote Background** buttons independently:
   * **URL Template:** Use `{remoteid}` as the placeholder (leave blank to hide a button).
     * Take Control default: `https://rmm.yourdomain.com/takecontrol/{remoteid}`
     * Remote Background default: `https://rmm.yourdomain.com/remotebackground/{remoteid}`
   * **Button Label:** Customize the text shown on each button.
   * **Open Behavior:** Choose **New Tab** or **Pop-up Window** independently for each button.
3. Click **Save**.

## License

Copyright (C) 2026 3GM. Licensed under the GNU General Public License v3.0 or later — see the [LICENSE](LICENSE) file for details.