<?php

return [
    'paths'                    => ['graphql', 'api/*'],
    'allowed_methods'          => ['*'],
    'allowed_origins'          => ['*', 'localhost:3000'],
    'allowed_origins_patterns' => [],
    'allowed_headers'          => ['*'],
    'supports_credentials'     => true,
];
