<?php

namespace App\DataFixtures;

use App\Entity\Persona;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/**
 * Personas inventadas para probar la aplicación en local.
 * Cargar con: php bin/console doctrine:fixtures:load
 * (¡borra todo lo que haya en la base de datos!)
 */
class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $personas = [
            ['Lucía', 'Ferrer Soto', '1975-02-14', 'Compañera del coro.'],
            ['Andrés', 'Ibáñez', '1968-11-30', null],
            ['Nerea', 'Ferrer Ibáñez', '2004-07-09', 'Hija de Lucía y Andrés.'],
            ['Tomás', null, null, 'Vecino del tercero. No sé su apellido.'],
        ];

        foreach ($personas as [$nombre, $apellidos, $fecha, $observaciones]) {
            $manager->persist((new Persona())
                ->setNombre($nombre)
                ->setApellidos($apellidos)
                ->setFechaNacimiento($fecha ? new \DateTimeImmutable($fecha) : null)
                ->setObservaciones($observaciones));
        }

        $manager->flush();
    }
}
