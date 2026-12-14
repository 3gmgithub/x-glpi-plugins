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

use Glpi\Plugin\Hooks;

define('PLUGIN_XENTITYMAIL_VERSION', '1.3');

function plugin_init_xentitymail(): void
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['xentitymail'] = true;

    if (Session::haveRight('config', UPDATE)) {
        $PLUGIN_HOOKS[Hooks::CONFIG_PAGE]['xentitymail'] = 'front/config.form.php';
    }

    // Render textarea on Entity form
    $PLUGIN_HOOKS[Hooks::POST_ITEM_FORM]['xentitymail'] = 'plugin_xentitymail_post_item_form';

    // Handle Entity creation, updates, and deletion
    $PLUGIN_HOOKS[Hooks::ITEM_ADD]['xentitymail'] = [
        Entity::class => 'plugin_xentitymail_entity_add',
    ];
    $PLUGIN_HOOKS[Hooks::PRE_ITEM_UPDATE]['xentitymail'] = [
        Entity::class => 'plugin_xentitymail_entity_save',
    ];
    $PLUGIN_HOOKS[Hooks::ITEM_PURGE]['xentitymail'] = [
        Entity::class => 'plugin_xentitymail_entity_purge',
    ];

    // Match sender email or domain during mail-collected ticket creation
    $PLUGIN_HOOKS[Hooks::PRE_ITEM_ADD]['xentitymail'] = [
        Ticket::class => 'plugin_xentitymail_pre_ticket_add',
    ];
}

function plugin_version_xentitymail(): array
{
    return [
        'name'         => 'x-entitymail',
        'version'      => PLUGIN_XENTITYMAIL_VERSION,
        'author'       => '3GM',
        'license'      => 'GPLv3+',
        'homepage'     => 'https://github.com/3gmgithub/x-glpi-plugins/tree/main/xentitymail',
        'requirements' => [
            'glpi' => [
                'min' => '12.0.0',
                'max' => '12.99.99',
            ],
            'php' => [
                'min' => '8.3',
            ],
        ],
    ];
}