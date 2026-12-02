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

function plugin_xtactical_install(): bool
{
    Config::setConfigurationValues('plugin:xtactical', [
        'url_template' => 'https://rmm.yourdomain.com/takecontrol/{remoteid}',
        'button_label' => 'Open in Tactical RMM',
    ]);

    return true;
}

function plugin_xtactical_uninstall(): bool
{
    Config::deleteConfigurationValues('plugin:xtactical', [
        'url_template',
        'button_label',
    ]);

    return true;
}

function plugin_xtactical_post_item_form(array $params): void
{
    $item = $params['item'] ?? null;

    if (!($item instanceof Computer) || $item->isNewItem()) {
        return;
    }

    $rm = new Item_RemoteManagement();
    $found = $rm->find([
        'itemtype' => Computer::class,
        'items_id' => $item->getID(),
        'type'     => 'tacticalrmm',
    ]);

    if (empty($found)) {
        return;
    }

    $first    = reset($found);
    $remoteId = trim((string) ($first['remoteid'] ?? ''));

    if ($remoteId === '') {
        return;
    }

    $config   = Config::getConfigurationValues('plugin:xtactical');
    $template = $config['url_template'] ?? 'https://rmm.yourdomain.com/takecontrol/{remoteid}';
    $label    = $config['button_label'] ?? 'Open in Tactical RMM';

    $url = str_replace('{remoteid}', rawurlencode($remoteId), $template);

    echo '<div class="mt-3 mb-2">';
    echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" '
       . 'target="_blank" rel="noopener noreferrer" '
       . 'class="btn btn-primary">'
       . '<i class="ti ti-device-desktop me-1"></i>'
       . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
       . '</a>';
    echo '</div>';
}