<?php

/**
 * x-entitymail - GLPI 12 plugin for assigning mail-collected tickets to Entities by email or domain list
 * Copyright (C) 2026 3GM
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

const PLUGIN_XENTITYMAIL_TABLE = 'glpi_plugin_xentitymail_entities';

function plugin_xentitymail_install(): bool
{
    global $DB;

    if (!$DB->tableExists(PLUGIN_XENTITYMAIL_TABLE)) {
        $query = 'CREATE TABLE `' . PLUGIN_XENTITYMAIL_TABLE . '` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `entities_id` INT UNSIGNED NOT NULL,
            `emails` TEXT DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `unicity_entity` (`entities_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

        $DB->doQuery($query);
    }

    $existing = Config::getConfigurationValues('plugin:xentitymail');
    if (!isset($existing['auto_tag_on_create'])) {
        Config::setConfigurationValues('plugin:xentitymail', [
            'auto_tag_on_create' => '1',
        ]);
    }

    return true;
}

function plugin_xentitymail_uninstall(): bool
{
    global $DB;

    if ($DB->tableExists(PLUGIN_XENTITYMAIL_TABLE)) {
        $DB->doQuery('DROP TABLE `' . PLUGIN_XENTITYMAIL_TABLE . '`');
    }

    Config::deleteConfigurationValues('plugin:xentitymail', [
        'auto_tag_on_create',
    ]);

    return true;
}

/**
 * Normalize a multiline list of emails/domains (one per line, lowercase, trimmed, deduplicated).
 */
function plugin_xentitymail_normalize_emails(string $raw): string
{
    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $clean = [];

    foreach ($lines as $line) {
        $entry = strtolower(trim($line));
        if ($entry !== '' && !in_array($entry, $clean, true)) {
            $clean[] = $entry;
        }
    }

    return implode("\n", $clean);
}

/**
 * Retrieve the stored email/domain list for an Entity.
 */
function plugin_xentitymail_get_emails(int $entityId): string
{
    global $DB;

    $iterator = $DB->request([
        'SELECT' => ['emails'],
        'FROM'   => PLUGIN_XENTITYMAIL_TABLE,
        'WHERE'  => ['entities_id' => $entityId],
        'LIMIT'  => 1,
    ]);

    foreach ($iterator as $row) {
        return (string) ($row['emails'] ?? '');
    }

    return '';
}

/**
 * Render the Ticket Routing Emails / Domains textarea on the Entity form.
 */
function plugin_xentitymail_post_item_form(array $params): void
{
    $item = $params['item'] ?? null;

    if (!($item instanceof Entity)) {
        return;
    }

    $emails = $item->isNewItem() ? '' : plugin_xentitymail_get_emails((int) $item->getID());

    echo '<div class="form-field row col-12 mb-3 mt-3">';
    echo '<label class="col-form-label col-xxl-2 text-xxl-end" for="plugin_xentitymail_emails">Ticket Routing Emails</label>';
    echo '<div class="col-xxl-10 field-container">';
    echo '<textarea class="form-control" id="plugin_xentitymail_emails" name="plugin_xentitymail_emails" rows="5" '
       . 'placeholder="alice@gmail.com&#10;acme.com&#10;@acme.net">'
       . htmlspecialchars($emails, ENT_QUOTES, 'UTF-8')
       . '</textarea>';
    echo '<div class="form-text">Enter one sender email address or domain per line (e.g., <code>alice@gmail.com</code>, <code>acme.com</code>, <code>@acme.net</code>, or <code>*@acme.org</code>). Exact email matches take priority over domain matches.</div>';
    echo '</div>';
    echo '</div>';
}

/**
 * Handle Entity creation: save routing emails and optionally populate Entity TAG with its ID.
 */
function plugin_xentitymail_entity_add(CommonDBTM $item): void
{
    if (!($item instanceof Entity)) {
        return;
    }

    plugin_xentitymail_entity_save($item);

    $config  = Config::getConfigurationValues('plugin:xentitymail');
    $enabled = ($config['auto_tag_on_create'] ?? '0') === '1';

    if (!$enabled) {
        return;
    }

    $entityId   = (int) $item->getID();
    $currentTag = trim((string) ($item->fields['tag'] ?? ''));

    if ($entityId > 0 && $currentTag === '') {
        global $DB;

        $DB->update(
            Entity::getTable(),
            ['tag' => (string) $entityId],
            ['id'  => $entityId]
        );

        $item->fields['tag'] = (string) $entityId;
    }
}

/**
 * Save the Entity Emails textarea when an Entity is added or updated.
 */
function plugin_xentitymail_entity_save(CommonDBTM $item): void
{
    global $DB;

    if (!($item instanceof Entity)) {
        return;
    }

    if (array_key_exists('plugin_xentitymail_emails', $item->input)) {
        $raw = (string) $item->input['plugin_xentitymail_emails'];
    } elseif (array_key_exists('plugin_xentitymail_emails', $_POST)) {
        $raw = (string) $_POST['plugin_xentitymail_emails'];
    } else {
        return;
    }

    $entityId = (int) ($item->getID() ?: ($item->input['id'] ?? 0));
    if ($entityId <= 0) {
        return;
    }

    $emails = plugin_xentitymail_normalize_emails($raw);

    $existing = $DB->request([
        'SELECT' => ['id'],
        'FROM'   => PLUGIN_XENTITYMAIL_TABLE,
        'WHERE'  => ['entities_id' => $entityId],
        'LIMIT'  => 1,
    ]);

    if (count($existing) > 0) {
        $DB->update(
            PLUGIN_XENTITYMAIL_TABLE,
            ['emails' => $emails],
            ['entities_id' => $entityId]
        );
    } else {
        $DB->insert(
            PLUGIN_XENTITYMAIL_TABLE,
            [
                'entities_id' => $entityId,
                'emails'      => $emails,
            ]
        );
    }
}

/**
 * Clean up stored emails when an Entity is purged.
 */
function plugin_xentitymail_entity_purge(CommonDBTM $item): void
{
    global $DB;

    if (!($item instanceof Entity)) {
        return;
    }

    $DB->delete(PLUGIN_XENTITYMAIL_TABLE, [
        'entities_id' => (int) $item->getID(),
    ]);
}

/**
 * Extract all candidate sender email addresses from a mail-collected Ticket's input.
 */
function plugin_xentitymail_extract_sender_emails(array $input): array
{
    $candidates = [];

    // 1. Direct _from header if present
    if (!empty($input['_from']) && is_string($input['_from'])) {
        if (preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $input['_from'], $m)) {
            $candidates[] = strtolower(trim($m[0]));
        }
    }

    // 2. Alternative email set by MailCollector (common for unknown senders)
    if (!empty($input['_users_id_requester_notif']['alternative_email'])) {
        $alt = $input['_users_id_requester_notif']['alternative_email'];
        foreach ((array) $alt as $email) {
            $email = strtolower(trim((string) $email));
            if ($email !== '') {
                $candidates[] = $email;
            }
        }
    }

    // 3. Matched GLPI User requester emails
    if (!empty($input['_users_id_requester'])) {
        $userIds = array_filter(array_map('intval', (array) $input['_users_id_requester']));
        if (!empty($userIds)) {
            global $DB;
            $iterator = $DB->request([
                'SELECT' => ['email'],
                'FROM'   => UserEmail::getTable(),
                'WHERE'  => ['users_id' => $userIds],
            ]);
            foreach ($iterator as $row) {
                $email = strtolower(trim((string) ($row['email'] ?? '')));
                if ($email !== '') {
                    $candidates[] = $email;
                }
            }
        }
    }

    return array_values(array_unique($candidates));
}

/**
 * Find the matching Entity ID for the candidate sender emails.
 * Exact email matches take precedence over domain matches (acme.com, @acme.com, *@acme.com).
 */
function plugin_xentitymail_find_entity_by_emails(array $senderEmails): ?int
{
    if (empty($senderEmails)) {
        return null;
    }

    $senderDomains = [];
    foreach ($senderEmails as $email) {
        $atPos = strrpos($email, '@');
        if ($atPos !== false) {
            $domain = strtolower(trim(substr($email, $atPos + 1)));
            if ($domain !== '') {
                $senderDomains[] = $domain;
            }
        }
    }
    $senderDomains = array_values(array_unique($senderDomains));

    global $DB;

    $iterator = $DB->request([
        'SELECT' => ['entities_id', 'emails'],
        'FROM'   => PLUGIN_XENTITYMAIL_TABLE,
        'WHERE'  => [
            ['NOT' => ['emails' => null]],
            ['NOT' => ['emails' => '']],
        ],
    ]);

    $domainMatchEntityId = null;

    foreach ($iterator as $row) {
        $lines = preg_split('/\r\n|\r|\n/', (string) $row['emails']) ?: [];
        foreach ($lines as $line) {
            $listed = strtolower(trim($line));
            if ($listed === '') {
                continue;
            }

            // Domain rule: bare domain ("acme.com"), "@acme.com", or "*@acme.com"
            if (!str_contains($listed, '@') || str_starts_with($listed, '@') || str_starts_with($listed, '*@')) {
                $listedDomain = ltrim($listed, '*@');
                if (
                    $listedDomain !== ''
                    && $domainMatchEntityId === null
                    && in_array($listedDomain, $senderDomains, true)
                ) {
                    $domainMatchEntityId = (int) $row['entities_id'];
                }
                continue;
            }

            // Exact email match takes immediate precedence
            if (in_array($listed, $senderEmails, true)) {
                return (int) $row['entities_id'];
            }
        }
    }

    return $domainMatchEntityId;
}

/**
 * Reassign entity on mail-collected tickets when sender matches an Entity's email or domain list.
 */
function plugin_xentitymail_pre_ticket_add(CommonDBTM $item): void
{
    if (!($item instanceof Ticket)) {
        return;
    }

    // Only act on tickets created through a mail receiver
    if (empty($item->input['_mailgate'])) {
        return;
    }

    $senderEmails = plugin_xentitymail_extract_sender_emails($item->input);
    $matchedEntityId = plugin_xentitymail_find_entity_by_emails($senderEmails);

    if ($matchedEntityId !== null) {
        $item->input['entities_id'] = $matchedEntityId;
    }
}