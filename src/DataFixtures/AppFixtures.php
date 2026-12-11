<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Absence;
use App\Entity\AbsenceType;
use App\Entity\Balance;
use App\Entity\User;
use App\Entity\Validation;
use App\Enum\AbsenceStatus;
use App\Enum\Role;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private const string PASSWORD = 'password';

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Utilisateurs
        $admin = $this->createUser('admin@test.fr', 'Alice', 'Admin', Role::ADMIN);
        $hr = $this->createUser('rh@test.fr', 'Hugo', 'Rh', Role::HR);
        $teamManager = $this->createUser('manager@test.fr', 'Marie', 'Manager', Role::MANAGER);
        $employee1 = $this->createUser('salarie1@test.fr', 'Sam', 'Salarie', Role::EMPLOYEE, $teamManager);
        $employee2 = $this->createUser('salarie2@test.fr', 'Emma', 'Employee', Role::EMPLOYEE, $teamManager);

        foreach ([$admin, $hr, $teamManager, $employee1, $employee2] as $user) {
            $manager->persist($user);
        }

        // Types d'absence
        $paidBalance = new AbsenceType('Congés payés', 'Congés payés annuels', true);
        $rtt = new AbsenceType('RTT', 'Réduction du temps de travail', true);
        $sickBalance = new AbsenceType('Maladie', 'Arrêt maladie justifié', false);

        foreach ([$paidBalance, $rtt, $sickBalance] as $type) {
            $manager->persist($type);
        }

        // Soldes 2027
        foreach ([$teamManager, $employee1, $employee2] as $user) {
            $manager->persist(new Balance($user, $paidBalance, 2027, 25));
            $manager->persist(new Balance($user, $rtt, 2027, 10));
        }

        // Demandes : une par statut
        $pending = $this->createAbsence($employee1, $paidBalance, '2027-02-15', '2027-02-19', 5);
        $approved = $this->createAbsence($employee2, $rtt, '2027-03-01', '2027-03-02', 2, AbsenceStatus::APPROVED);
        $rejected = $this->createAbsence($employee1, $paidBalance, '2027-04-05', '2027-04-09', 5, AbsenceStatus::REJECTED, 'Vacances de printemps');

        foreach ([$pending, $approved, $rejected] as $absence) {
            $manager->persist($absence);
        }

        // Historique des décisions
        $manager->persist(new Validation($approved, $teamManager, true));
        $manager->persist(new Validation($rejected, $teamManager, false, 'Période de forte activité'));

        $manager->flush();
    }

    private function createUser(string $email, string $firstname, string $lastname, Role $role, ?User $teamManager = null): User
    {
        $user = new User($email, $firstname, $lastname);
        $user->setRoles([$role->value]);
        $user->setPassword($this->passwordHasher->hashPassword($user, self::PASSWORD));
        $user->setManager($teamManager);

        return $user;
    }

    private function createAbsence(
        User $user,
        AbsenceType $type,
        string $start,
        string $end,
        int $workingDays,
        AbsenceStatus $status = AbsenceStatus::PENDING,
        ?string $comment = null,
    ): Absence {
        $absence = new Absence($user, $type, new \DateTimeImmutable($start), new \DateTimeImmutable($end), $comment);
        $absence->setWorkingDays($workingDays);
        $absence->setStatus($status);

        return $absence;
    }
}
