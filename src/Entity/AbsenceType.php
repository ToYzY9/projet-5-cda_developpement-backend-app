<?php

namespace App\Entity;

use App\Repository\AbsenceTypeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: AbsenceTypeRepository::class)]
#[ORM\Table(name: 'absence_types')]
class AbsenceType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Groups(['absence:read'])]
    private string $label;

    #[ORM\Column(length: 255)]
    private string $description;

    #[ORM\Column]
    private bool $deductsBalance;

    #[ORM\Column]
    private bool $isActive = true;

    public function __construct(string $label, string $description, bool $deductsBalance)
    {
        $this->label = $label;
        $this->description = $description;
        $this->deductsBalance = $deductsBalance;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
    public function setLabel(string $label): void
    {
        $this->label = $label;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function deductsBalance(): bool
    {
        return $this->deductsBalance;
    }
    public function setDeductsBalance(bool $deductsBalance): void
    {
        $this->deductsBalance = $deductsBalance;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }
    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }
}
