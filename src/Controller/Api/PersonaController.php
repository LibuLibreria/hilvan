<?php

namespace App\Controller\Api;

use App\Entity\Persona;
use App\Repository\PersonaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Exception\ExceptionInterface as SerializerException;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * API JSON para gestionar personas. La consume el frontend Vue.
 */
#[Route('/api/personas', name: 'api_personas_', format: 'json')]
final class PersonaController extends AbstractController
{
    private const LECTURA = ['groups' => ['persona:read']];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('', name: 'listar', methods: ['GET'])]
    public function listar(PersonaRepository $repositorio): JsonResponse
    {
        return $this->json($repositorio->findBy([], ['id' => 'ASC']), context: self::LECTURA);
    }

    #[Route('/{id<\d+>}', name: 'ver', methods: ['GET'])]
    public function ver(Persona $persona): JsonResponse
    {
        return $this->json($persona, context: self::LECTURA);
    }

    #[Route('', name: 'crear', methods: ['POST'])]
    public function crear(Request $request): JsonResponse
    {
        return $this->guardar($request, new Persona(), Response::HTTP_CREATED);
    }

    #[Route('/{id<\d+>}', name: 'editar', methods: ['PUT'])]
    public function editar(Request $request, Persona $persona): JsonResponse
    {
        return $this->guardar($request, $persona, Response::HTTP_OK);
    }

    #[Route('/{id<\d+>}', name: 'borrar', methods: ['DELETE'])]
    public function borrar(Persona $persona): Response
    {
        $this->em->remove($persona);
        $this->em->flush();

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    private function guardar(Request $request, Persona $persona, int $estadoOk): JsonResponse
    {
        try {
            $this->serializer->deserialize($request->getContent(), Persona::class, 'json', [
                'groups' => ['persona:write'],
                AbstractNormalizer::OBJECT_TO_POPULATE => $persona,
            ]);
        } catch (NotNormalizableValueException $e) {
            $campo = $e->getPath() ?? 'general';

            return $this->errores([$campo => ['El valor no tiene un formato válido.']]);
        } catch (SerializerException) {
            return $this->errores(['general' => ['Los datos enviados no son JSON válido.']], Response::HTTP_BAD_REQUEST);
        }

        $violaciones = $this->validator->validate($persona);
        if (\count($violaciones) > 0) {
            $errores = [];
            foreach ($violaciones as $violacion) {
                $errores[$violacion->getPropertyPath()][] = $violacion->getMessage();
            }

            return $this->errores($errores);
        }

        $this->em->persist($persona);
        $this->em->flush();

        return $this->json($persona, $estadoOk, context: self::LECTURA);
    }

    /**
     * @param array<string, string[]> $errores
     */
    private function errores(array $errores, int $estado = Response::HTTP_UNPROCESSABLE_ENTITY): JsonResponse
    {
        return $this->json(['errores' => $errores], $estado);
    }
}
