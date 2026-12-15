<?php

namespace App\Tests\smoke;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Test de fumée : prouve que la chaîne de test fonctionne de bout en bout.
 * Le kernel démarre en env "test" et la base (suffixe _test) répond.
 * S'il échoue, le problème est dans l'environnement, pas dans le code métier.
 */
class ApplicationSmokeTest extends KernelTestCase
{
    public function testLeKernelDemarreEtLaBaseRepond(): void
    {
        // Démarre le kernel avec la config de l'env "test"
        self::bootKernel();

        // Connexion DBAL : on vérifie la base sans dépendre d'aucune entité
        $connection = static::getContainer()->get(Connection::class);

        // fetchOne renvoie la première colonne de la première ligne
        $resultat = $connection->fetchOne('SELECT 1');

        // Postgres renvoie un entier ; assertSame évite les comparaisons souples
        self::assertSame(1, $resultat);
    }
}
