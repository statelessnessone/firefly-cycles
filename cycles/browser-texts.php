<?php

/*
 * browser-texts.php
 *
 * This file is part of firefly-cycles, an unofficial fork of Firefly III. Licensed under the AGPL, see COPYING.
 */

// The browser reads its wording from public/v3/i18n/en-US.json. That file ships with a Firefly III release and is not in
// the source code, so it still has the original wording. This copies the English texts of this fork into it. The keys come
// from config/translations.php. Run it from anywhere: php cycles/browser-texts.php

declare(strict_types=1);

$root   = dirname(__DIR__);
$target = $root.'/public/v3/i18n/en-US.json';
$result = is_file($target) ? json_decode((string) file_get_contents($target), true, 512, JSON_THROW_ON_ERROR) : [];
$config = require $root.'/config/translations.php';
$count  = 0;
foreach ($config['json']['v3'] as $group => $keys) {
    $texts = require sprintf('%s/resources/lang/en_US/%s.php', $root, $group);
    foreach ($keys as $key) {
        if (is_string($texts[$key] ?? null) && $texts[$key] !== ($result[$group][$key] ?? null)) {
            $result[$group][$key] = $texts[$key];
            ++$count;
        }
    }
}
file_put_contents($target, json_encode($result, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
printf("%d browser texts updated\n", $count);
