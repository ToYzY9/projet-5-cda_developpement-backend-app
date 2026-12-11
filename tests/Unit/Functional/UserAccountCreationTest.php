<?php

namespace App\Tests\Functional;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\DBAL\Connection;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Création d'un compte : POST /api/users
 *
 * Prérequis : base de test remplie avec les fixtures
 *   php bin/console --env=test doctrine:fixtures:load -n
 */
class UserAccountCreationTest extends WebTestCase
{
    private const string URL = '/api/users';

    private const string NEW_EMAIL = 'nouveau.salarie@test.fr';

    private const string NEW_PASSWORD = 'MotDePasse123!';

    private KernelBrowser $client;

    private int $lastUserIdBeforeTest;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->lastUserIdBeforeTest = (int) $this->connection()->fetchOne('SELECT COALESCE(MAX(id), 0) FROM users');
    }

    protected function tearDown(): void
    {
        // On remet la base de test dans l'état des fixtures
        $this->connection()->executeStatement('DELETE FROM users WHERE id > ?', [$this->lastUserIdBeforeTest]);

        parent::tearDown();
    }

    public function testHrCreatesEmployeeAccount(): void
    {
        $this->postUser('rh@test.fr', $this->validPayload());

        self::assertResponseStatusCodeSame(201);
        $data = $this->responseData();
        self::assertSame(self::NEW_EMAIL, $data['email']);
        self::assertSame('Nina', $data['firstname']);
        self::assertSame('Nouvelle', $data['lastname']);
        self::assertContains('ROLE_EMPLOYEE', $data['roles']);
    }

    public function testResponseNeverExposesThePassword(): void
    {
        $this->postUser('rh@test.fr', $this->validPayload());

        self::assertResponseStatusCodeSame(201);
        $data = $this->responseData();
        self::assertArrayNotHasKey('password', $data);
        self::assertArrayNotHasKey('plainPassword', $data);
    }

    public function testPasswordIsHashedInDatabase(): void
    {
        $this->postUser('rh@test.fr', $this->validPayload());
        self::assertResponseStatusCodeSame(201);

        $stored = $this->connection()->fetchOne('SELECT password FROM users WHERE email = ?', [self::NEW_EMAIL]);

        self::assertIsString($stored);
        self::assertNotSame(self::NEW_PASSWORD, $stored);
        self::assertTrue(password_verify(self::NEW_PASSWORD, $stored));
    }

    public function testCreatedAccountCanLogIn(): void
    {
        $this->postUser('rh@test.fr', $this->validPayload());
        self::assertResponseStatusCodeSame(201);

        $this->client->request('POST', '/api/login_check', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => self::NEW_EMAIL,
            'password' => self::NEW_PASSWORD,
        ]));

        self::assertResponseIsSuccessful();
        self::assertArrayHasKey('token', $this->responseData());
    }

    public function testAdminCanCreateAccount(): void
    {
        $this->postUser('admin@test.fr', $this->validPayload());

        self::assertResponseStatusCodeSame(201);
    }

    public function testEmployeeCanBeAttachedToAManager(): void
    {
        $managerId = $this->userId('manager@test.fr');

        $this->postUser('rh@test.fr', [
            'manager' => self::URL.'/'.$managerId,
        ] + $this->validPayload());

        self::assertResponseStatusCodeSame(201);
        self::assertStringEndsWith(self::URL.'/'.$managerId, $this->responseData()['manager']);
    }

    public function testManagerMustHaveManagerRole(): void
    {
        // salarie1@test.fr n'a pas le rôle ROLE_MANAGER
        $employeeId = $this->userId('salarie1@test.fr');

        $this->postUser('rh@test.fr', [
            'manager' => self::URL.'/'.$employeeId,
        ] + $this->validPayload());

        self::assertResponseStatusCodeSame(422);
    }

    public function testDuplicateEmailReturns422(): void
    {
        $this->postUser('rh@test.fr', [
            'email' => 'salarie1@test.fr',
        ] + $this->validPayload());

        self::assertResponseStatusCodeSame(422);
    }

    public function testMissingPasswordReturns422(): void
    {
        $payload = $this->validPayload();
        unset($payload['plainPassword']);

        $this->postUser('rh@test.fr', $payload);

        self::assertResponseStatusCodeSame(422);
    }

    public function testUnknownRoleReturns422(): void
    {
        $this->postUser('rh@test.fr', [
            'roles' => ['ROLE_BOSS'],
        ] + $this->validPayload());

        self::assertResponseStatusCodeSame(422);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'email' => self::NEW_EMAIL,
            'plainPassword' => self::NEW_PASSWORD,
            'firstname' => 'Nina',
            'lastname' => 'Nouvelle',
            'roles' => ['ROLE_EMPLOYEE'],
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function postUser(string $email, array $payload): void
    {
        $this->client->request('POST', self::URL, [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->createToken($email),
        ], json_encode($payload));
    }

    private function createToken(string $email): string
    {
        $user = static::getContainer()->get(UserRepository::class)->findOneBy([
            'email' => $email,
        ]);
        self::assertInstanceOf(User::class, $user, "Utilisateur {$email} absent : as-tu chargé les fixtures en env test ?");

        return static::getContainer()->get(JWTTokenManagerInterface::class)->create($user);
    }

    private function userId(string $email): int
    {
        return (int) $this->connection()->fetchOne('SELECT id FROM users WHERE email = ?', [$email]);
    }

    private function connection(): Connection
    {
        return static::getContainer()->get('doctrine')->getConnection();
    }

    /**
     * @return array<string, mixed>
     */
    private function responseData(): array
    {
        return json_decode($this->client->getResponse()->getContent(), true);
    }
}
