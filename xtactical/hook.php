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
    $existing = Config::getConfigurationValues('plugin:xtactical');

    $defaults = [
        'url_template'    => 'https://rmm.yourdomain.com/takecontrol/{remoteid}',
        'button_label'    => 'Open Tactical Take Control',
        'open_mode'       => 'tab',
        'bg_url_template' => 'https://rmm.yourdomain.com/remotebackground/{remoteid}',
        'bg_button_label' => 'Open Tactical Remote Background',
        'bg_open_mode'    => 'tab',
    ];

    $toSave = [];
    foreach ($defaults as $key => $value) {
        if (!isset($existing[$key]) || $existing[$key] === '') {
            $toSave[$key] = $value;
        }
    }

    if (!empty($toSave)) {
        Config::setConfigurationValues('plugin:xtactical', $toSave);
    }

    return true;
}

function plugin_xtactical_uninstall(): bool
{
    Config::deleteConfigurationValues('plugin:xtactical', [
        'url_template',
        'button_label',
        'open_mode',
        'bg_url_template',
        'bg_button_label',
        'bg_open_mode',
    ]);

    return true;
}

function plugin_xtactical_render_button(
    string $urlTemplate,
    string $label,
    string $openMode,
    string $remoteId,
    string $btnClass,
    string $iconClass
): string {
    $urlTemplate = trim($urlTemplate);
    if ($urlTemplate === '') {
        return '';
    }

    $url = str_replace('{remoteid}', rawurlencode($remoteId), $urlTemplate);
    $escapedUrl   = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    $escapedLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

    $onclick = '';
    if ($openMode === 'popup') {
        $onclick = ' onclick="window.open(this.href, \'_blank\', \'width=1280,height=800,resizable=yes,scrollbars=yes,noopener,noreferrer\'); return false;"';
    }

    return '<a href="' . $escapedUrl . '" '
        . 'target="_blank" rel="noopener noreferrer"'
        . $onclick . ' '
        . 'class="btn ' . $btnClass . '">'
        . '<i class="' . $iconClass . ' me-1"></i>'
        . $escapedLabel
        . '</a>';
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

    $config = Config::getConfigurationValues('plugin:xtactical');

    $takeControlBtn = plugin_xtactical_render_button(
        (string) ($config['url_template'] ?? 'https://rmm.yourdomain.com/takecontrol/{remoteid}'),
        (string) ($config['button_label'] ?? 'Open Tactical Take Control'),
        (string) ($config['open_mode'] ?? 'tab'),
        $remoteId,
        'btn-primary',
        'ti ti-device-desktop'
    );

    $remoteBgBtn = plugin_xtactical_render_button(
        (string) ($config['bg_url_template'] ?? 'https://rmm.yourdomain.com/remotebackground/{remoteid}'),
        (string) ($config['bg_button_label'] ?? 'Open Tactical Remote Background'),
        (string) ($config['bg_open_mode'] ?? 'tab'),
        $remoteId,
        'btn-outline-primary',
        'ti ti-terminal-2'
    );

    if ($takeControlBtn === '' && $remoteBgBtn === '') {
        return;
    }

    echo '<div class="mt-3 mb-2 d-flex flex-wrap gap-2">';
    echo $takeControlBtn;
    echo $remoteBgBtn;
    echo '</div>';
}