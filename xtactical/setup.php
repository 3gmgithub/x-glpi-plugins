<?php

/**
 * x-tactical - GLPI 12 plugin for linking to Tactical RMM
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

define('PLUGIN_XTACTICAL_VERSION', '1.4');

function plugin_init_xtactical(): void
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['xtactical'] = true;

    if (Session::haveRight('config', UPDATE)) {
        $PLUGIN_HOOKS[Hooks::CONFIG_PAGE]['xtactical'] = 'front/config.form.php';
    }

    $PLUGIN_HOOKS[Hooks::POST_ITEM_FORM]['xtactical'] = 'plugin_xtactical_post_item_form';
}

function plugin_version_xtactical(): array
{
    return [
        'name'         => 'x-tactical',
        'version'      => PLUGIN_XTACTICAL_VERSION,
        'author'       => '3GM',
        'license'      => 'GPLv3+',
        'homepage'     => 'https://github.com/3gmgithub/x-glpi-plugins/tree/main/xtactical',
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