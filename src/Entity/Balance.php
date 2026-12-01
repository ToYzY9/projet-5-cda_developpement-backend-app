<?php

namespace App\Entity;

use App\Repository\BalanceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BalanceRepository::class)]
#[ORM\Table(name: 'balances')]
#[ORM\UniqueConstraint(name: 'UNIQ_BALANCE_USER_TYPE_YEAR', columns: ['user_id', 'absence_type_id', 'year'])]
class Balance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private AbsenceType $absenceType;

    #[ORM\Column]
    private int $year;

    #[ORM\Column]
    private int $allocatedDays;

    public function __construct(User $user, AbsenceType $absenceType, int $year, int $allocatedDays)
    {
        $this->user = $user;
        $this->absenceType = $absenceType;
        $this->year = $year;
        $this->allocatedDays = $allocatedDays;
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
    public function getYear(): int
    {
        return $this->year;
    }

    public function getAllocatedDays(): int
    {
        return $this->allocatedDays;
    }
    public function setAllocatedDays(int $allocatedDays): void
    {
        $this->allocatedDays = $allocatedDays;
    }
}
