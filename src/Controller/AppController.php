<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Sirve la aplicación Vue. Cualquier ruta que no sea de la API ni de los
 * assets devuelve la misma página, y es Vue Router quien decide qué mostrar.
 */
final class AppController extends AbstractController
{
    #[Route('/{ruta}', name: 'app', requirements: ['ruta' => '(?!api/|build/|_).*'], defaults: ['ruta' => ''], methods: ['GET'], priority: -10)]
    public function index(): Response
    {
        return $this->render('app.html.twig');
    }
}
