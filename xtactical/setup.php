<?php

use Glpi\Plugin\Hooks;

define('PLUGIN_XTACTICAL_VERSION', '1.0.0');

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
        'author'       => 'Custom',
        'license'      => 'GPLv3+',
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