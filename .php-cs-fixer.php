<?php

$finder = (new PhpCsFixer\Finder())
    ->exclude([
        'storage', 'bootstrap', 'vendor',
    ])
    ->in(__DIR__ . '/backend')
;
$config = (new PhpCsFixer\Config())
    // ->setParallelConfig(new PhpCsFixer\Runner\Parallel\ParallelConfig(16, 20))
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS'                             => true,
        'no_whitespace_before_comma_in_array' => true,
        'binary_operator_spaces'              => [
            'default'   => 'align_single_space',
            'operators' => [
                '=>' => 'align_single_space_minimal',
            ],
        ],
        'concat_space' => ['spacing' => 'one'],
    ])
    ->setFinder($finder)
;

return $config;
