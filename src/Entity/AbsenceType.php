<?php

namespace App\Entity;

use App\Repository\AbsenceTypeRepository;
use Doctrine\ORM\Mapping as ORM;

use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\State\AbsenceTypeDeleteProcessor;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    operations: [
        new GetCollection(),
        new Get(),
        new Post(),
        new Put(),
        new Patch(),
        new Delete(processor: AbsenceTypeDeleteProcessor::class),
    ],
    normalizationContext: ['groups' => ['absence_type:read']],
    denormalizationContext: ['groups' => ['absence_type:write']],
    // Toutes les opérations : réservées aux RH et aux admins
    security: "is_granted('ROLE_HR') or is_granted('ROLE_ADMIN')",
)]
#[ApiFilter(BooleanFilter::class, properties: ['isActive'])]
#[UniqueEntity(fields: ['label'], message: 'Ce type d\'absence existe déjà.')]
#[ORM\Entity(repositoryClass: AbsenceTypeRepository::class)]
#[ORM\Table(name: 'absence_types')]
class AbsenceType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['absence_type:read'])]
    private ?int $id = null;

    #[Groups(['absence_type:read', 'absence_type:write', 'absence:read'])]
    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank(message: 'Le libellé est obligatoire.')]
    #[Assert\Length(max: 50, maxMessage: 'Le libellé ne doit pas dépasser {{ limit }} caractères.')]
    private string $label;

    #[Groups(['absence_type:read', 'absence_type:write'])]
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    #[Assert\Length(max: 255, maxMessage: 'La description ne doit pas dépasser {{ limit }} caractères.')]
    private string $description;

    #[Groups(['absence_type:read', 'absence_type:write'])]
    #[ORM\Column]
    #[Assert\NotNull]
    private bool $deductsBalance = false;

    #[Groups(['absence_type:read', 'absence_type:write'])]
    #[ORM\Column]
    #[Assert\NotNull]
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
