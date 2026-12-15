<?php

declare(strict_types=1);

/*
 * Config PHP-CS-Fixer commune à morhent, flottesimu et navettesimu.
 * Les apps sont indépendantes : ce fichier est copié à l'identique à la racine de chacune.
 * Toute modification se reporte dans les trois.
 */

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

$finder = (new Finder())
    ->in(__DIR__)
    ->exclude([
        'var',
        'public/bundles',
        'assets/vendor',
    ])
    // Fichiers générés ou réécrits par Symfony Flex et AssetMapper
    ->notPath([
        'config/bundles.php',
        'config/reference.php',
        'importmap.php',
    ]);

return (new Config())
    ->setParallelConfig(ParallelConfigFactory::detect())
    ->setRiskyAllowed(false)
    ->setFinder($finder)
    ->setRules([
        '@PER-CS' => true,

        // Pas d'espace autour du point de concaténation : $a.$b
        'concat_space' => [
            'spacing' => 'none',
        ],

        // Virgule finale dès qu'une liste tient sur plusieurs lignes
        'trailing_comma_in_multiline' => [
            'elements' => [
                'arguments',
                'array_destructuring',
                'arrays',
                'match',
                'parameters',
            ],
        ],

        // Ligne vide avant chaque return (sauf en tête de bloc)
        'blank_line_before_statement' => [
            'statements' => [
                'return',
            ],
        ],

        // Appel ou signature sur plusieurs lignes : un argument par ligne
        'method_argument_space' => [
            'on_multiline' => 'ensure_fully_multiline',
        ],

        // `elseif` reste actif (hérité de @PER-CS via PSR-12) : `else if` devient `elseif`
    ]);
