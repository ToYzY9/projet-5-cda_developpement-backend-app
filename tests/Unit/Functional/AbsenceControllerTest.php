<?php

// tests/Functional/AbsenceControllerTest.php

namespace App\Tests\Functional;

use App\Entity\Absence;
use App\Entity\User;
use App\Repository\AbsenceRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Prérequis : base de test remplie avec les fixtures
 *   php bin/console --env=test doctrine:fixtures:load -n
 *
 * Fixtures utilisées :
 *   - salarie1@test.fr a une absence PENDING du 15/02/2027 au 19/02/2027
 *   - salarie1@test.fr a une absence REJECTED du 05/04/2027 au 09/04/2027
 *   - salarie2@test.fr a une absence APPROVED du 01/03/2027 au 02/03/2027
 *   - type d'absence id 1 = Congés payés (actif)
 */
class AbsenceControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    private int $lastAbsenceIdBeforeTest;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        // On retient le dernier id pour supprimer ensuite les absences créées par le test
        $this->lastAbsenceIdBeforeTest = (int) $this->entityManager()->getConnection()
            ->fetchOne('SELECT COALESCE(MAX(id), 0) FROM absences');
    }

    protected function tearDown(): void
    {
        // On remet la base de test dans l'état des fixtures
        $this->entityManager()->getConnection()
            ->executeStatement('DELETE FROM absences WHERE id > ?', [$this->lastAbsenceIdBeforeTest]);

        parent::tearDown();
    }

    public function testEmployeeCreatesValidAbsence(): void
    {
        $this->postAbsence('salarie1@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-01-04', // lundi
            'endDate' => '2027-01-08',   // vendredi
            'comment' => 'Vacances',
        ]);

        self::assertResponseStatusCodeSame(201);
        $data = $this->responseData();
        self::assertSame('Congés payés', $data['type']);
        self::assertSame('2027-01-04', $data['startDate']);
        self::assertSame('2027-01-08', $data['endDate']);
        self::assertSame(5, $data['workingDays']);
        self::assertSame('PENDING', $data['status']);
        self::assertIsInt($data['id']);
    }

    public function testOverlapWithPendingAbsenceReturns409(): void
    {
        $this->postAbsence('salarie1@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-02-17',
            'endDate' => '2027-02-22',
        ]);

        self::assertResponseStatusCodeSame(409);
        self::assertSame(
            'The absence period overlaps with an existing absence.',
            $this->responseData()['error'],
        );
    }

    public function testSamePeriodAsRejectedAbsenceIsAllowed(): void
    {
        $this->postAbsence('salarie1@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-04-05',
            'endDate' => '2027-04-09',
        ]);

        self::assertResponseStatusCodeSame(201);
    }

    public function testPastStartDateReturns422(): void
    {
        $this->postAbsence('salarie1@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2020-01-06',
            'endDate' => '2020-01-10',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSame('Start date cannot be in the past.', $this->responseData()['error']);
    }

    public function testWeekendOnlyReturns422(): void
    {
        $this->postAbsence('salarie1@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-01-16', // samedi
            'endDate' => '2027-01-17',   // dimanche
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSame(
            'The absence period must include at least one working day.',
            $this->responseData()['error'],
        );
    }

    public function testUnknownAbsenceTypeReturns422(): void
    {
        $this->postAbsence('salarie1@test.fr', [
            'absenceTypeId' => 999,
            'startDate' => '2027-01-18',
            'endDate' => '2027-01-19',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSame('Invalid absence type.', $this->responseData()['error']);
    }

    public function testEndDateBeforeStartDateReturns422(): void
    {
        $this->postAbsence('salarie1@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-01-20',
            'endDate' => '2027-01-18',
        ]);

        self::assertResponseStatusCodeSame(422);
    }

    public function testManagerCanCreateAbsence(): void
    {
        $this->postAbsence('manager@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-05-03',
            'endDate' => '2027-05-04',
        ]);

        self::assertResponseStatusCodeSame(201);
    }

    public function testHrCanCreateAbsence(): void
    {
        $this->postAbsence('rh@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-05-03',
            'endDate' => '2027-05-04',
        ]);

        self::assertResponseStatusCodeSame(201);
    }

    public function testAdminCannotCreateAbsence(): void
    {
        $this->postAbsence('admin@test.fr', [
            'absenceTypeId' => 1,
            'startDate' => '2027-05-03',
            'endDate' => '2027-05-04',
        ]);

        self::assertResponseStatusCodeSame(403);
    }

    public function testAnonymousUserGets401(): void
    {
        $this->postAbsence(null, [
            'absenceTypeId' => 1,
            'startDate' => '2027-05-03',
            'endDate' => '2027-05-04',
        ]);

        self::assertResponseStatusCodeSame(401);
    }

    public function testEmployeeListsOnlyOwnAbsences(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $absenceRepository = static::getContainer()->get(AbsenceRepository::class);

        $employeeA = $userRepository->findOneBy([
            'email' => 'salarie1@test.fr',
        ]);
        $employeeB = $userRepository->findOneBy([
            'email' => 'salarie2@test.fr',
        ]);

        self::assertInstanceOf(User::class, $employeeA);
        self::assertInstanceOf(User::class, $employeeB);

        $employeeAAbsences = $absenceRepository->findBy([
            'user' => $employeeA,
        ]);
        $employeeBAbsences = $absenceRepository->findBy([
            'user' => $employeeB,
        ]);
        self::assertNotEmpty($employeeAAbsences);
        self::assertNotEmpty($employeeBAbsences);

        $this->client->request('GET', '/api/absences/me', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer ' . $this->createToken('salarie1@test.fr'),
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        self::assertResponseIsSuccessful();
        $data = $this->responseData();
        self::assertArrayHasKey('member', $data);
        $members = $data['member'];

        self::assertCount(count($employeeAAbsences), $members);
        foreach ($members as $absence) {
            self::assertSame('salarie1@test.fr', $absence['user']['email']);
        }
    }

    public function testEmployeeCannotViewAnotherEmployeesAbsence(): void
    {
        $employeeB = static::getContainer()->get(UserRepository::class)
            ->findOneBy([
                'email' => 'salarie2@test.fr',
            ]);
        self::assertInstanceOf(User::class, $employeeB);

        $absenceB = static::getContainer()->get(AbsenceRepository::class)
            ->findOneBy([
                'user' => $employeeB,
            ]);
        self::assertInstanceOf(Absence::class, $absenceB);
        self::assertNotNull($absenceB->getId());

        $this->client->request('GET', '/api/absences/' . $absenceB->getId(), [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer ' . $this->createToken('salarie1@test.fr'),
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        self::assertContains($this->client->getResponse()->getStatusCode(), [403, 404]);
    }

    /**
     * Envoie POST /api/absences, connecté avec un JWT si un email est donné.
     *
     * @param array<string, mixed> $payload
     */
    private function postAbsence(?string $email, array $payload): void
    {
        $headers = [
            'CONTENT_TYPE' => 'application/json',
        ];

        if ($email !== null) {
            $headers['HTTP_AUTHORIZATION'] = 'Bearer ' . $this->createToken($email);
        }

        $this->client->request('POST', '/api/absences', [], [], $headers, json_encode($payload));
    }

    private function createToken(string $email): string
    {
        $user = static::getContainer()->get(UserRepository::class)->findOneBy([
            'email' => $email,
        ]);
        self::assertInstanceOf(User::class, $user, "Utilisateur {$email} absent : as-tu chargé les fixtures en env test ?");

        return static::getContainer()->get(JWTTokenManagerInterface::class)->create($user);
    }

    private function entityManager(): EntityManagerInterface
    {
        return static::getContainer()->get(EntityManagerInterface::class);
    }

    /**
     * @return array<string, mixed>
     */
    private function responseData(): array
    {
        return json_decode($this->client->getResponse()->getContent(), true);
    }
}
