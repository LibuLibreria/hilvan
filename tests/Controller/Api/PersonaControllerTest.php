<?php

namespace App\Tests\Controller\Api;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PersonaControllerTest extends WebTestCase
{
    private KernelBrowser $cliente;

    protected function setUp(): void
    {
        $this->cliente = static::createClient();

        // Base de datos limpia en cada test.
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $metadatos = $em->getMetadataFactory()->getAllMetadata();
        $herramienta = new SchemaTool($em);
        $herramienta->dropSchema($metadatos);
        $herramienta->createSchema($metadatos);
    }

    public function testCrearListarEditarYBorrar(): void
    {
        $creada = $this->enviar('POST', '/api/personas', [
            'nombre' => '  María ',
            'apellidos' => 'Álvarez Ruiz',
            'fechaNacimiento' => '1980-05-03',
            'observaciones' => '',
        ]);
        self::assertResponseStatusCodeSame(201);
        self::assertSame('María', $creada['nombre']);
        self::assertSame('1980-05-03', $creada['fechaNacimiento']);
        self::assertNull($creada['observaciones']);

        $lista = $this->enviar('GET', '/api/personas');
        self::assertCount(1, $lista);

        $editada = $this->enviar('PUT', '/api/personas/'.$creada['id'], [
            'nombre' => 'María',
            'apellidos' => 'Álvarez',
            'fechaNacimiento' => null,
            'observaciones' => 'Prima de Juan',
        ]);
        self::assertResponseIsSuccessful();
        self::assertSame('Álvarez', $editada['apellidos']);
        self::assertNull($editada['fechaNacimiento']);

        $this->cliente->request('DELETE', '/api/personas/'.$creada['id']);
        self::assertResponseStatusCodeSame(204);

        $this->cliente->request('GET', '/api/personas/'.$creada['id']);
        self::assertResponseStatusCodeSame(404);
    }

    public function testValidacion(): void
    {
        $respuesta = $this->enviar('POST', '/api/personas', [
            'nombre' => '   ',
            'fechaNacimiento' => (new \DateTimeImmutable('+1 day'))->format('Y-m-d'),
        ]);
        self::assertResponseStatusCodeSame(422);
        self::assertArrayHasKey('nombre', $respuesta['errores']);
        self::assertArrayHasKey('fechaNacimiento', $respuesta['errores']);
    }

    public function testFechaConFormatoIncorrecto(): void
    {
        $respuesta = $this->enviar('POST', '/api/personas', ['nombre' => 'Ana', 'fechaNacimiento' => '31/12/1990']);
        self::assertResponseStatusCodeSame(422);
        self::assertArrayHasKey('fechaNacimiento', $respuesta['errores']);
    }

    public function testLaPaginaDeInicioSirveLaAplicacionVue(): void
    {
        $this->cliente->request('GET', '/personas/7/editar');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('#app');
    }

    /**
     * @return array<mixed>|null
     */
    private function enviar(string $metodo, string $url, ?array $datos = null): ?array
    {
        $this->cliente->request($metodo, $url, server: ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'], content: null === $datos ? null : json_encode($datos));

        return json_decode($this->cliente->getResponse()->getContent(), true);
    }
}
