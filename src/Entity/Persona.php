<?php

namespace App\Entity;

use App\Repository\PersonaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PersonaRepository::class)]
class Persona
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['persona:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'El nombre es obligatorio.')]
    #[Assert\Length(max: 100, maxMessage: 'El nombre no puede pasar de {{ limit }} caracteres.')]
    #[Groups(['persona:read', 'persona:write'])]
    private ?string $nombre = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\Length(max: 150, maxMessage: 'Los apellidos no pueden pasar de {{ limit }} caracteres.')]
    #[Groups(['persona:read', 'persona:write'])]
    private ?string $apellidos = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    #[Assert\LessThanOrEqual('today', message: 'La fecha de nacimiento no puede ser futura.')]
    #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
    #[Groups(['persona:read', 'persona:write'])]
    private ?\DateTimeImmutable $fechaNacimiento = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['persona:read', 'persona:write'])]
    private ?string $observaciones = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(?string $nombre): static
    {
        $this->nombre = self::limpiar($nombre);

        return $this;
    }

    public function getApellidos(): ?string
    {
        return $this->apellidos;
    }

    public function setApellidos(?string $apellidos): static
    {
        $this->apellidos = self::limpiar($apellidos);

        return $this;
    }

    public function getFechaNacimiento(): ?\DateTimeImmutable
    {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento(?\DateTimeImmutable $fechaNacimiento): static
    {
        $this->fechaNacimiento = $fechaNacimiento;

        return $this;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function setObservaciones(?string $observaciones): static
    {
        $this->observaciones = self::limpiar($observaciones);

        return $this;
    }

    /**
     * Quita espacios sobrantes y convierte las cadenas vacías en null.
     */
    private static function limpiar(?string $valor): ?string
    {
        if (null === $valor) {
            return null;
        }
        $valor = trim($valor);

        return '' === $valor ? null : $valor;
    }
}
