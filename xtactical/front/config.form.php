<?php

include('../../../inc/includes.php');

Session::checkRight('config', UPDATE);

if (isset($_POST['update'])) {
    Config::setConfigurationValues('plugin:xtactical', [
        'url_template' => trim((string) ($_POST['url_template'] ?? '')),
        'button_label' => trim((string) ($_POST['button_label'] ?? 'Open in Tactical RMM')),
    ]);

    Session::addMessageAfterRedirect(__('Configuration updated successfully.'), false, INFO);
    Html::back();
}

$config   = Config::getConfigurationValues('plugin:xtactical');
$template = $config['url_template'] ?? 'https://rmm.yourdomain.com/?agent={remoteid}';
$label    = $config['button_label'] ?? 'Open in Tactical RMM';

Html::header('x-tactical', $_SERVER['PHP_SELF'], 'config', 'plugins');

echo '<div class="container mt-4" style="max-width: 720px;">';
echo '<form method="post" action="' . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . '">';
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