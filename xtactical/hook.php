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
        'bg_url_template' => 'https://rmm.yourdomain.com/remotebackground/{remoteid}?agentPlatform={platform}',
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

function plugin_xtactical_get_os_info(Computer $computer): array
{
    $ios = new Item_OperatingSystem();
    $found = $ios->find([
        'itemtype'   => Computer::class,
        'items_id'   => $computer->getID(),
        'is_deleted' => 0,
    ]);

    if (empty($found)) {
        return ['os' => '', 'platform' => ''];
    }

    $first  = reset($found);
    $osId   = (int) ($first['operatingsystems_id'] ?? 0);
    $osName = $osId > 0 ? trim((string) Dropdown::getDropdownName('glpi_operatingsystems', $osId)) : '';

    if ($osName === '' || $osName === '&nbsp;') {
        return ['os' => '', 'platform' => ''];
    }

    $lower = strtolower($osName);

    if (str_contains($lower, 'windows')) {
        $platform = 'windows';
    } elseif (str_contains($lower, 'mac') || str_contains($lower, 'darwin') || str_contains($lower, 'os x')) {
        $platform = 'darwin';
    } else {
        $platform = 'linux';
    }

    return [
        'os'       => $osName,
        'platform' => $platform,
    ];
}

function plugin_xtactical_render_button(
    string $urlTemplate,
    string $label,
    string $openMode,
    array $variables,
    string $btnClass,
    string $iconClass
): string {
    $urlTemplate = trim($urlTemplate);
    if ($urlTemplate === '') {
        return '';
    }

    $encoded = [];
    foreach ($variables as $placeholder => $value) {
        $encoded[$placeholder] = rawurlencode((string) $value);
    }

    $url          = str_replace(array_keys($encoded), array_values($encoded), $urlTemplate);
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

    $osInfo = plugin_xtactical_get_os_info($item);

    $variables = [
        '{remoteid}' => $remoteId,
        '{platform}' => $osInfo['platform'],
        '{os}'       => $osInfo['os'],
        '{name}'     => trim((string) ($item->fields['name'] ?? '')),
        '{serial}'   => trim((string) ($item->fields['serial'] ?? '')),
    ];

    $config = Config::getConfigurationValues('plugin:xtactical');

    $takeControlBtn = plugin_xtactical_render_button(
        (string) ($config['url_template'] ?? 'https://rmm.yourdomain.com/takecontrol/{remoteid}'),
        (string) ($config['button_label'] ?? 'Open Tactical Take Control'),
        (string) ($config['open_mode'] ?? 'tab'),
        $variables,
        'btn-primary',
        'ti ti-device-desktop'
    );

    $remoteBgBtn = plugin_xtactical_render_button(
        (string) ($config['bg_url_template'] ?? 'https://rmm.yourdomain.com/remotebackground/{remoteid}?agentPlatform={platform}'),
        (string) ($config['bg_button_label'] ?? 'Open Tactical Remote Background'),
        (string) ($config['bg_open_mode'] ?? 'tab'),
        $variables,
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