<?php

namespace App\Entity;

use App\Enum\AbsenceStatus;
use App\Repository\AbsenceRepository;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\State\ListAllMyAbsencesProvider;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            uriTemplate: '/absences/me',
            provider: ListAllMyAbsencesProvider::class,
            security: "is_granted('ROLE_USER')",
            normalizationContext: ['groups' => ['absence:read', 'user:read']]
        ),
        new Get(
            security: "is_granted('ROLE_HR') or object.getUser()==user",
            normalizationContext: ['groups' => ['absence:read', 'user:read']]
        )
    ]
)]
#[ORM\Entity(repositoryClass: AbsenceRepository::class)]
#[ORM\Table(name: 'absences')]
class Absence
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['absence:read', 'user:read'])]
    private User $user;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['absence:read'])]
    private AbsenceType $absenceType;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Groups(['absence:read'])]
    private \DateTimeImmutable $startDate;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Groups(['absence:read'])]
    private \DateTimeImmutable $endDate;

    #[ORM\Column]
    #[Groups(['absence:read'])]
    private int $workingDays = 0;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['absence:read'])]
    private ?string $comment;

    #[ORM\Column(length: 20, enumType: AbsenceStatus::class)]
    #[Groups(['absence:read'])]
    private AbsenceStatus $status;

    #[ORM\Column]
    #[Groups(['absence:read'])]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct(
        User $user,
        AbsenceType $absenceType,
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDate,
        ?string $comment = null,
    ) {
        $this->user = $user;
        $this->absenceType = $absenceType;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->comment = $comment;
        $this->status = AbsenceStatus::PENDING;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getUser(): User
    {
        return $this->user;
    }

    public function getAbsenceType(): AbsenceType
    {
        return $this->absenceType;
    }
    public function setAbsenceType(AbsenceType $absenceType): void
    {
        $this->absenceType = $absenceType;
    }

    public function getStartDate(): \DateTimeImmutable
    {
        return $this->startDate;
    }
    public function setStartDate(\DateTimeImmutable $startDate): void
    {
        $this->startDate = $startDate;
    }

    public function getEndDate(): \DateTimeImmutable
    {
        return $this->endDate;
    }
    public function setEndDate(\DateTimeImmutable $endDate): void
    {
        $this->endDate = $endDate;
    }

    public function getWorkingDays(): int
    {
        return $this->workingDays;
    }
    public function setWorkingDays(int $workingDays): void
    {
        $this->workingDays = $workingDays;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }
    public function setComment(?string $comment): void
    {
        $this->comment = $comment;
    }

    public function getStatus(): AbsenceStatus
    {
        return $this->status;
    }
    public function setStatus(AbsenceStatus $status): void
    {
        $this->status = $status;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }
    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }
}
