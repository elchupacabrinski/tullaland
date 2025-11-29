<?php

use function Roots\view;

add_action('acf/init', function () {
  if (!function_exists('acf_register_block_type')) {
    return;
  }

  acf_register_block_type([
    'name'              => 'hero',
    'title'             => 'Hero Section',
    'description'       => 'Großer Einleitungsbereich mit Titel, Text und Button.',
    'category'          => 'formatting',
    'icon'              => 'cover-image',
    'keywords'          => ['hero', 'banner', 'intro'],
    'mode'              => 'preview',
    'supports'          => ['align' => false],
    'render_callback'   => function ($block) {
      echo view('blocks.hero', [
        'block'   => $block,
        'fields'  => get_fields(),
        'is_preview' => is_admin(), // für Editor-Vorschau
      ])->render();
    },
  ]);
});
