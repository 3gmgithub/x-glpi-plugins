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

Session::checkRight('config', UPDATE);

$formUrl = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/plugins/xentitymail/front/config.form.php';

if (isset($_POST['update'])) {
    $autoTag = !empty($_POST['auto_tag_on_create']) ? '1' : '0';

    Config::setConfigurationValues('plugin:xentitymail', [
        'auto_tag_on_create' => $autoTag,
    ]);

    Session::addMessageAfterRedirect(__('Configuration updated successfully.'), false, INFO);
    Html::redirect($formUrl);
}

$config  = Config::getConfigurationValues('plugin:xentitymail');
$autoTag = ($config['auto_tag_on_create'] ?? '1') === '1';

Html::header('x-entitymail', $formUrl, 'config', 'plugins');

echo '<div class="container mt-4" style="max-width: 720px;">';
echo '<form method="post" action="' . htmlspecialchars($formUrl, ENT_QUOTES, 'UTF-8') . '">';
echo '<div class="card">';
echo '<div class="card-header"><h3 class="card-title">x-entitymail Configuration</h3></div>';
echo '<div class="card-body">';

echo '<div class="form-check mb-2">';
echo '<input class="form-check-input" type="checkbox" id="auto_tag_on_create" name="auto_tag_on_create" value="1"'
   . ($autoTag ? ' checked' : '') . '>';
echo '<label class="form-check-label" for="auto_tag_on_create">Auto-populate Entity TAG with Entity ID on creation</label>';
echo '</div>';
echo '<div class="form-text">When enabled, creating a new Entity automatically populates the <strong>Information in inventory tool (TAG) representing the entity</strong> field with the new Entity\'s ID number (if left blank). Existing entities are not modified.</div>';

echo '</div>';
echo '<div class="card-footer text-end">';
echo '<button type="submit" name="update" value="1" class="btn btn-primary">Save</button>';
echo '</div>';
echo '</div>';
Html::closeForm();
echo '</div>';

Html::footer();