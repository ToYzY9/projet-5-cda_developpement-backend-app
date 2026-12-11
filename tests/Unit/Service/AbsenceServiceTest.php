<?php

// tests/Unit/Service/AbsenceServiceTest.php

namespace App\Tests\Unit\Service;

use App\Dto\CreateAbsenceRequest;
use App\Entity\Absence;
use App\Entity\AbsenceType;
use App\Entity\User;
use App\Enum\AbsenceStatus;
use App\Exception\BusinessRuleException;
use App\Repository\AbsenceRepository;
use App\Repository\AbsenceTypeRepository;
use App\Service\AbsenceService;
use App\Service\WorkingDaysCalculator;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class AbsenceServiceTest extends TestCase
{
    public function testCreateWithInactiveTypeThrowsException(): void
    {
        // Arrange
        $type = new AbsenceType('Congés payés', 'Congés annuels', true);
        $type->setIsActive(false);

        $typeRepository = $this->createStub(AbsenceTypeRepository::class);
        $typeRepository->method('find')->willReturn($type);

        $service = new AbsenceService(
            $this->createStub(AbsenceRepository::class),
            $typeRepository,
            new WorkingDaysCalculator(),
            $this->createStub(EntityManagerInterface::class),
        );

        // Assert
        $this->expectException(BusinessRuleException::class);
        $this->expectExceptionMessage('Invalid absence type.');

        // Act
        $service->create($this->createUser(), $this->createRequest('next monday', 'next monday +4 days'));
    }

    public function testCreateWithPastStartDateThrowsException(): void
    {
        // Arrange
        $typeRepository = $this->createStub(AbsenceTypeRepository::class);
        $typeRepository->method('find')->willReturn($this->createActiveType());

        $service = new AbsenceService(
            $this->createStub(AbsenceRepository::class),
            $typeRepository,
            new WorkingDaysCalculator(),
            $this->createStub(EntityManagerInterface::class),
        );

        // Assert
        $this->expectException(BusinessRuleException::class);
        $this->expectExceptionMessage('Start date cannot be in the past.');

        // Act
        $service->create($this->createUser(), $this->createRequest('-7 days', 'tomorrow'));
    }

    public function testCreateWithOverlapThrowsException(): void
    {
        // Arrange
        $user = $this->createUser();
        $type = $this->createActiveType();

        $typeRepository = $this->createStub(AbsenceTypeRepository::class);
        $typeRepository->method('find')->willReturn($type);

        // Une absence existe déjà sur la période
        $existing = new Absence(
            $user,
            $type,
            new \DateTimeImmutable('next monday'),
            new \DateTimeImmutable('next monday +4 days'),
        );
        $absenceRepository = $this->createStub(AbsenceRepository::class);
        $absenceRepository->method('findOverlapping')->willReturn([$existing]);

        $service = new AbsenceService(
            $absenceRepository,
            $typeRepository,
            new WorkingDaysCalculator(),
            $this->createStub(EntityManagerInterface::class),
        );

        // Assert
        $this->expectException(BusinessRuleException::class);
        $this->expectExceptionMessage('The absence period overlaps with an existing absence.');

        // Act
        $service->create($user, $this->createRequest('next monday', 'next monday +4 days'));
    }

    public function testCreateValidRequestReturnsPendingAbsence(): void
    {
        // Arrange
        $typeRepository = $this->createStub(AbsenceTypeRepository::class);
        $typeRepository->method('find')->willReturn($this->createActiveType());

        $absenceRepository = $this->createStub(AbsenceRepository::class);
        $absenceRepository->method('findOverlapping')->willReturn([]);

        // Mock (et pas stub) : on vérifie que l'absence est bien enregistrée
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('persist')->with($this->isInstanceOf(Absence::class));
        $entityManager->expects($this->once())->method('flush');

        $service = new AbsenceService(
            $absenceRepository,
            $typeRepository,
            new WorkingDaysCalculator(),
            $entityManager,
        );

        // Act : du lundi au vendredi de la semaine prochaine
        $absence = $service->create($this->createUser(), $this->createRequest('next monday', 'next monday +4 days'));

        // Assert
        $this->assertSame(AbsenceStatus::PENDING, $absence->getStatus());
        $this->assertSame(5, $absence->getWorkingDays());
    }

    private function createUser(): User
    {
        return new User('jean.dupont@example.com', 'Jean', 'Dupont');
    }

    private function createActiveType(): AbsenceType
    {
        return new AbsenceType('Congés payés', 'Congés annuels', true);
    }

    private function createRequest(string $start, string $end): CreateAbsenceRequest
    {
        return new CreateAbsenceRequest(
            absenceTypeId: 1,
            startDate: new \DateTimeImmutable($start)->format('Y-m-d'),
            endDate: new \DateTimeImmutable($end)->format('Y-m-d'),
        );
    }
}
