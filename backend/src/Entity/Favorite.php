<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'favoris')]
class Favorite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['favorite:read'])]
    private int $id;

    #[ORM\Column(type: 'float')]
    #[Groups(['favorite:read', 'favorite:write'])]
    private float $latitude;

    #[ORM\Column(type: 'float')]
    #[Groups(['favorite:read', 'favorite:write'])]
    private float $longitude;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['favorite:read', 'favorite:write'])]
    private string $name;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups(['favorite:read'])]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLatitude(): float
    {
        return $this->latitude;
    }

    public function setLatitude(float $latitude): self
    {
        $this->latitude = $latitude;
        return $this;
    }

    public function getLongitude(): float
    {
        return $this->longitude;
    }

    public function setLongitude(float $longitude): self
    {
        $this->longitude = $longitude;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
