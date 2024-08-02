<?php

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
;

return (new PhpCsFixer\Config())
    // ->setParallelConfig(new PhpCsFixer\Runner\Parallel\ParallelConfig(16, 20))
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS'                             => true,
        'no_whitespace_before_comma_in_array' => true,
        'binary_operator_spaces'              => [
            'operators' => ['=>' => 'align_single_space_minimal'],
        ],
    ])
;
