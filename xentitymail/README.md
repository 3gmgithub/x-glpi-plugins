# x-entitymail (GLPI 12 Plugin)

Developed by **3GM**. Adds a **Ticket Routing Emails** multiline field to GLPI Entities so incoming mail-collector tickets from specific email addresses or domains are automatically assigned to the matching Entity, and optionally auto-populates each new Entity's inventory TAG with its Entity ID.

## Requirements

* GLPI 12.x
* PHP 8.3+

## Installation

1. Copy the `xentitymail` directory to `<glpi_root>/plugins/xentitymail`.
2. Set ownership to the web server user (e.g., `chown -R www-data:www-data plugins/xentitymail`).
3. In GLPI, go to **Setup > Plugins**, then **Install** and **Enable** **x-entitymail**.

## Configuration

1. Go to **Setup > Plugins** and click the wrench (Configure) icon next to **x-entitymail**.
2. Toggle **Auto-populate Entity TAG with Entity ID on creation** to automatically fill the **Information in inventory tool (TAG) representing the entity** field with the Entity's ID number whenever a new Entity is created (if left blank).
3. Click **Save**.

## Usage

1. Go to **Administration > Entities**, open an Entity, and select the **Advanced Information** tab to locate the **Ticket Routing Emails** field.
2. Under **Ticket Routing Emails**, enter one sender email address or domain per line and click **Save**:
   * **Exact email:** `alice@gmail.com`
   * **Domain (any format):** `acme.com`, `@acme.net`, or `*@acme.org`
3. When a ticket is created via a **Mail Receiver**, `x-entitymail` checks the sender against all Entities' routing lists and assigns the ticket to the matching Entity. Exact email matches always take priority over domain matches.

## License

Copyright (C) 2026 3GM. Licensed under the GNU General Public License v3.0 or later — see the [LICENSE](LICENSE) file for details.