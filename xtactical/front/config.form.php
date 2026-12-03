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

Session::checkRight('config', UPDATE);

$formUrl = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/plugins/xtactical/front/config.form.php';

if (isset($_POST['update'])) {
    $openMode   = ($_POST['open_mode'] ?? 'tab') === 'popup' ? 'popup' : 'tab';
    $bgOpenMode = ($_POST['bg_open_mode'] ?? 'tab') === 'popup' ? 'popup' : 'tab';

    Config::setConfigurationValues('plugin:xtactical', [
        'url_template'    => trim((string) ($_POST['url_template'] ?? '')),
        'button_label'    => trim((string) ($_POST['button_label'] ?? 'Open Tactical Take Control')),
        'open_mode'       => $openMode,
        'bg_url_template' => trim((string) ($_POST['bg_url_template'] ?? '')),
        'bg_button_label' => trim((string) ($_POST['bg_button_label'] ?? 'Open Tactical Remote Background')),
        'bg_open_mode'    => $bgOpenMode,
    ]);

    Session::addMessageAfterRedirect(__('Configuration updated successfully.'), false, INFO);
    Html::redirect($formUrl);
}

$config = Config::getConfigurationValues('plugin:xtactical');

$template   = $config['url_template'] ?? 'https://rmm.yourdomain.com/takecontrol/{remoteid}';
$label      = $config['button_label'] ?? 'Open Tactical Take Control';
$openMode   = $config['open_mode'] ?? 'tab';

$bgTemplate = $config['bg_url_template'] ?? 'https://rmm.yourdomain.com/remotebackground/{remoteid}?agentPlatform={platform}';
$bgLabel    = $config['bg_button_label'] ?? 'Open Tactical Remote Background';
$bgOpenMode = $config['bg_open_mode'] ?? 'tab';

$varsHelp = 'Available variables: <code>{remoteid}</code>, <code>{platform}</code> (windows/linux/darwin), '
          . '<code>{os}</code>, <code>{name}</code>, <code>{serial}</code>. Leave blank to hide this button.';

Html::header('x-tactical', $formUrl, 'config', 'plugins');

echo '<div class="container mt-4" style="max-width: 720px;">';
echo '<form method="post" action="' . htmlspecialchars($formUrl, ENT_QUOTES, 'UTF-8') . '">';
echo '<div class="card">';
echo '<div class="card-header"><h3 class="card-title">x-tactical Configuration</h3></div>';
echo '<div class="card-body">';

// Button 1: Take Control
echo '<h4 class="mb-3">Take Control Button</h4>';

echo '<div class="mb-3">';
echo '<label class="form-label" for="url_template">URL Template</label>';
echo '<input type="text" class="form-control" id="url_template" name="url_template" value="'
   . htmlspecialchars($template, ENT_QUOTES, 'UTF-8') . '">';
echo '<div class="form-text">' . $varsHelp . '</div>';
echo '</div>';

echo '<div class="mb-3">';
echo '<label class="form-label" for="button_label">Button Label</label>';
echo '<input type="text" class="form-control" id="button_label" name="button_label" value="'
   . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '">';
echo '</div>';

echo '<div class="mb-4">';
echo '<label class="form-label" for="open_mode">Open Behavior</label>';
echo '<select class="form-select" id="open_mode" name="open_mode">';
echo '<option value="tab"' . ($openMode === 'tab' ? ' selected' : '') . '>New Tab</option>';
echo '<option value="popup"' . ($openMode === 'popup' ? ' selected' : '') . '>Pop-up Window</option>';
echo '</select>';
echo '</div>';

echo '<hr class="my-4">';

// Button 2: Remote Background
echo '<h4 class="mb-3">Remote Background Button</h4>';

echo '<div class="mb-3">';
echo '<label class="form-label" for="bg_url_template">URL Template</label>';
echo '<input type="text" class="form-control" id="bg_url_template" name="bg_url_template" value="'
   . htmlspecialchars($bgTemplate, ENT_QUOTES, 'UTF-8') . '">';
echo '<div class="form-text">' . $varsHelp . '</div>';
echo '</div>';

echo '<div class="mb-3">';
echo '<label class="form-label" for="bg_button_label">Button Label</label>';
echo '<input type="text" class="form-control" id="bg_button_label" name="bg_button_label" value="'
   . htmlspecialchars($bgLabel, ENT_QUOTES, 'UTF-8') . '">';
echo '</div>';

echo '<div class="mb-3">';
echo '<label class="form-label" for="bg_open_mode">Open Behavior</label>';
echo '<select class="form-select" id="bg_open_mode" name="bg_open_mode">';
echo '<option value="tab"' . ($bgOpenMode === 'tab' ? ' selected' : '') . '>New Tab</option>';
echo '<option value="popup"' . ($bgOpenMode === 'popup' ? ' selected' : '') . '>Pop-up Window</option>';
echo '</select>';
echo '</div>';

echo '</div>';
echo '<div class="card-footer text-end">';
echo '<button type="submit" name="update" value="1" class="btn btn-primary">Save</button>';
echo '</div>';
echo '</div>';
Html::closeForm();
echo '</div>';

Html::footer();