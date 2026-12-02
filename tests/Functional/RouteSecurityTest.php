<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RouteSecurityTest extends WebTestCase
{
    public function testApiMutationRequiresAuthentication(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/absence-types');

        self::assertResponseStatusCodeSame(401);
    }

    public function testLoginPageIsPublicAndLogoutRequiresAnAuthenticatedSession(): void
    {
        $client = static::createClient();
        $client->request('GET', '/login');

        self::assertResponseIsSuccessful();

        $client->request('GET', '/logout');
        self::assertResponseRedirects('/login');
    }

}
