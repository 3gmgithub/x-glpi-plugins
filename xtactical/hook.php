<?php

function plugin_xtactical_install(): bool
{
    Config::setConfigurationValues('plugin:xtactical', [
        'url_template' => 'https://rmm.yourdomain.com/?agent={remoteid}',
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
    $template = $config['url_template'] ?? 'https://rmm.yourdomain.com/?agent={remoteid}';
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