<?php

declare(strict_types=1);

return [
    'whitelisted_ips' => [],
    'blacklisted_ips' => [],
    'blacklisted_links' => [
        '.env',
        '.vscode',
        '.idea',
        '.husky',
        '.git',
        '.git/HEAD',
        '_ignition/execute-solution',
    ],
];
