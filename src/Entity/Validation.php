<?php

namespace App\Entity;

use App\Repository\ValidationRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Absence;

#[ORM\Entity(repositoryClass: ValidationRepository::class)]
#[ORM\Table(name: 'validations')]
class Validation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Absence $absence;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $validator;

    #[ORM\Column]
    private bool $decision;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $comment;

    #[ORM\Column]
    private \DateTimeImmutable $validatedAt;

    public function __construct(Absence $absence, User $validator, bool $decision, ?string $comment = null)
    {
        $this->absence = $absence;
        $this->validator = $validator;
        $this->decision = $decision;
        $this->comment = $comment;
        $this->validatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getAbsence(): Absence
    {
        return $this->absence;
    }
    public function getValidator(): User
    {
        return $this->validator;
    }
    public function getDecision(): bool
    {
        return $this->decision;
    }
    public function getComment(): ?string
    {
        return $this->comment;
    }
    public function getValidatedAt(): \DateTimeImmutable
    {
        return $this->validatedAt;
    }
}
