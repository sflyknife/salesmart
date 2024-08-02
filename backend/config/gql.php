<?php

return [
    'scalar_mapping' => [
        'column_name' => [
            'timezone' => 'Timezone',
        ],
        'column_type' => [
            'Doctrine\DBAL\Types\IntegerType'    => 'Int',
            'Doctrine\DBAL\Types\BigIntType'     => 'Int',
            'Doctrine\DBAL\Types\DateTimeTzType' => 'Timestamp',
            'Doctrine\DBAL\Types\BooleanType'    => 'Boolean',
            'Doctrine\DBAL\Types\StringType'     => 'String',
            'Doctrine\DBAL\Types\DecimalType'    => 'Float',
            'Doctrine\DBAL\Types\IDType'         => 'ID',
            'Doctrine\DBAL\Types\DateTimeType:'  => 'Timestamp',
        ],
    ],
    'ignored_column_patterns' => [
        '/_id$/',
        '/created_at/',
        '/updated_at/',
        '/deleted_at/',
        '/password/',
        '/_token$/',
    ],
    'schema' => [
        'path'   => 'graphql',
        'indent' => 4,
    ],
];
