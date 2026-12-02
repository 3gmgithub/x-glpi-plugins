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
    Config::setConfigurationValues('plugin:xtactical', [
        'url_template' => trim((string) ($_POST['url_template'] ?? '')),
        'button_label' => trim((string) ($_POST['button_label'] ?? 'Open in Tactical RMM')),
    ]);

    Session::addMessageAfterRedirect(__('Configuration updated successfully.'), false, INFO);
    Html::redirect($formUrl);
}

$config   = Config::getConfigurationValues('plugin:xtactical');
$template = $config['url_template'] ?? 'https://rmm.yourdomain.com/takecontrol/{remoteid}';
$label    = $config['button_label'] ?? 'Open in Tactical RMM';

Html::header('x-tactical', $formUrl, 'config', 'plugins');

echo '<div class="container mt-4" style="max-width: 720px;">';
echo '<form method="post" action="' . htmlspecialchars($formUrl, ENT_QUOTES, 'UTF-8') . '">';
echo '<div class="card">';
echo '<div class="card-header"><h3 class="card-title">x-tactical Configuration</h3></div>';
echo '<div class="card-body">';

echo '<div class="mb-3">';
echo '<label class="form-label" for="url_template">URL Template</label>';
echo '<input type="text" class="form-control" id="url_template" name="url_template" value="'
   . htmlspecialchars($template, ENT_QUOTES, 'UTF-8') . '" required>';
echo '<div class="form-text">Use <code>{remoteid}</code> where the Tactical RMM Remote ID should be inserted.</div>';
echo '</div>';

echo '<div class="mb-3">';
echo '<label class="form-label" for="button_label">Button Label</label>';
echo '<input type="text" class="form-control" id="button_label" name="button_label" value="'
   . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '" required>';
echo '</div>';

echo '</div>';
echo '<div class="card-footer text-end">';
echo '<button type="submit" name="update" value="1" class="btn btn-primary">Save</button>';
echo '</div>';
echo '</div>';
Html::closeForm();
echo '</div>';

Html::footer();