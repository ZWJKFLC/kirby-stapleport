<?php
declare(strict_types=1);

use Kirby\Cms\App as Kirby;
use Kirby\Text\KirbyTag;
use Stapleport\Tips\Tips;

require_once __DIR__ . '/src/Tips.php';

Kirby::plugin('stapleport/tips', [
    'tags' => [
        'stapleport' => [
            'html' => fn (KirbyTag $tag): string => $tag->value === 'tip' ? Tips::button() : '',
        ],
    ],
    'hooks' => [
        'route:before' => function (): void {
            Tips::route();
        },
    ],
]);
