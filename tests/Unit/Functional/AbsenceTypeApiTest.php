<?php

namespace App\Tests\Functional;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Prérequis : base de test remplie avec les fixtures
 *   php bin/console --env=test doctrine:fixtures:load -n
 */
class AbsenceTypeApiTest extends WebTestCase
{
    private const string URL = '/api/absence_types';

    private KernelBrowser $client;

    private int $lastIdBeforeTest;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->lastIdBeforeTest = (int) $this->entityManager()->getConnection()
            ->fetchOne('SELECT COALESCE(MAX(id), 0) FROM absence_types');
    }

    protected function tearDown(): void
    {
        $this->entityManager()->getConnection()
            ->executeStatement('DELETE FROM absence_types WHERE id > ?', [$this->lastIdBeforeTest]);

        parent::tearDown();
    }

    public function testHrCreatesAbsenceType(): void
    {
        $this->postAbsenceType('rh@test.fr', $this->validPayload());

        self::assertResponseStatusCodeSame(201);
        $data = $this->responseData();
        self::assertSame('Type de test', $data['label']);
        self::assertSame('Description de test', $data['description']);
        self::assertTrue($data['deductsBalance']);
        self::assertTrue($data['isActive']);
        self::assertIsInt($data['id']);
    }

    public function testAdminCreatesAbsenceType(): void
    {
        $this->postAbsenceType('admin@test.fr', $this->validPayload());

        self::assertResponseStatusCodeSame(201);
    }

    public function testEmployeeCannotCreateAbsenceType(): void
    {
        $this->postAbsenceType('salarie1@test.fr', $this->validPayload());

        self::assertResponseStatusCodeSame(403);
    }

    public function testManagerCannotCreateAbsenceType(): void
    {
        $this->postAbsenceType('manager@test.fr', $this->validPayload());

        self::assertResponseStatusCodeSame(403);
    }

    public function testAnonymousGets401(): void
    {
        $this->postAbsenceType(null, $this->validPayload());

        self::assertResponseStatusCodeSame(401);
    }

    public function testDuplicateLabelReturns422(): void
    {
        $this->postAbsenceType('rh@test.fr', $this->validPayload());
        self::assertResponseStatusCodeSame(201);

        $this->postAbsenceType('rh@test.fr', $this->validPayload());
        self::assertResponseStatusCodeSame(422);
    }

    public function testBlankLabelReturns422(): void
    {
        $this->postAbsenceType('rh@test.fr', [
            'label' => '',
        ] + $this->validPayload());

        self::assertResponseStatusCodeSame(422);
    }

    public function testHrAndAdminCanListAbsenceTypes(): void
    {
        foreach (['rh@test.fr', 'admin@test.fr'] as $email) {
            $this->request('GET', $email);

            self::assertResponseIsSuccessful();
        }
    }

    public function testEmployeeAndManagerCannotListAbsenceTypes(): void
    {
        foreach (['salarie1@test.fr', 'manager@test.fr'] as $email) {
            $this->request('GET', $email);

            self::assertResponseStatusCodeSame(403);
        }
    }

    public function testAnonymousCannotListAbsenceTypes(): void
    {
        $this->request('GET', null);

        self::assertResponseStatusCodeSame(401);
    }

    public function testHrCanGetOneAbsenceType(): void
    {
        $this->request('GET', 'rh@test.fr', null, self::URL.'/1');

        self::assertResponseIsSuccessful();
        self::assertSame(1, $this->responseData()['id']);
    }

    public function testEmployeeCannotGetOneAbsenceType(): void
    {
        $this->request('GET', 'salarie1@test.fr', null, self::URL.'/1');

        self::assertResponseStatusCodeSame(403);
    }

    public function testUnknownAbsenceTypeReturns404(): void
    {
        $this->request('GET', 'rh@test.fr', null, self::URL.'/999999');

        self::assertResponseStatusCodeSame(404);
    }

    public function testCollectionCanBeFilteredByIsActive(): void
    {
        $this->request('GET', 'rh@test.fr', null, self::URL.'?isActive=true');

        self::assertResponseIsSuccessful();
        foreach ($this->responseData() as $absenceType) {
            self::assertTrue($absenceType['isActive']);
        }
    }

    public function testHrCanPatchAbsenceType(): void
    {
        $id = $this->createAbsenceType();

        $this->request('PATCH', 'rh@test.fr', [
            'isActive' => false,
        ], self::URL.'/'.$id, 'application/merge-patch+json');

        self::assertResponseIsSuccessful();
        self::assertFalse($this->responseData()['isActive']);
    }

    public function testHrCanPutAbsenceType(): void
    {
        $id = $this->createAbsenceType();

        $this->request('PUT', 'rh@test.fr', [
            'label' => 'Type modifié',
            'description' => 'Nouvelle description',
            'deductsBalance' => false,
            'isActive' => true,
        ], self::URL.'/'.$id);

        self::assertResponseIsSuccessful();
        self::assertSame('Type modifié', $this->responseData()['label']);
    }

    public function testEmployeeCannotPatchAbsenceType(): void
    {
        $id = $this->createAbsenceType();

        $this->request('PATCH', 'salarie1@test.fr', [
            'isActive' => false,
        ], self::URL.'/'.$id, 'application/merge-patch+json');

        self::assertResponseStatusCodeSame(403);
    }

    public function testEmployeeCannotDeleteAbsenceType(): void
    {
        $id = $this->createAbsenceType();

        $this->request('DELETE', 'salarie1@test.fr', null, self::URL.'/'.$id);

        self::assertResponseStatusCodeSame(403);
    }

    public function testAdminCanDeleteUnusedAbsenceType(): void
    {
        $id = $this->createAbsenceType();

        $this->request('DELETE', 'admin@test.fr', null, self::URL.'/'.$id);

        self::assertResponseStatusCodeSame(204);
    }

    public function testHrCanDeleteUnusedAbsenceType(): void
    {
        $id = $this->createAbsenceType();

        $this->request('DELETE', 'rh@test.fr', null, self::URL.'/'.$id);

        self::assertResponseStatusCodeSame(204);
    }

    public function testDeletingUsedAbsenceTypeReturns409(): void
    {
        // Le type 1 (Congés payés) est utilisé par les absences et les soldes des fixtures
        $this->request('DELETE', 'rh@test.fr', null, self::URL.'/1');

        self::assertResponseStatusCodeSame(409);
    }

    private function createAbsenceType(): int
    {
        $this->postAbsenceType('rh@test.fr', $this->validPayload());
        self::assertResponseStatusCodeSame(201);

        return $this->responseData()['id'];
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'label' => 'Type de test',
            'description' => 'Description de test',
            'deductsBalance' => true,
            'isActive' => true,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function postAbsenceType(?string $email, array $payload): void
    {
        $this->request('POST', $email, $payload);
    }

    /**
     * Envoie une requête sur l'API des types d'absence (par défaut la collection), connecté avec un JWT si un email est donné.
     *
     * @param array<string, mixed>|null $payload
     */
    private function request(string $method, ?string $email, ?array $payload = null, string $url = self::URL, string $contentType = 'application/json'): void
    {
        $headers = [
            'CONTENT_TYPE' => $contentType,
            'HTTP_ACCEPT' => 'application/json',
        ];

        if ($email !== null) {
            $headers['HTTP_AUTHORIZATION'] = 'Bearer '.$this->createToken($email);
        }

        $this->client->request($method, $url, [], [], $headers, $payload === null ? null : json_encode($payload));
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
