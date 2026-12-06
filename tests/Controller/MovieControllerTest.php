<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MovieControllerTest extends WebTestCase
{
    private function createUser(KernelBrowser $client, string $role): User
    {
        /** @var EntityManagerInterface $em */
        $em = static::getContainer()->get('doctrine.orm.entity_manager');

        $user = (new User())
            ->setEmail(uniqid('test_', true) . '@example.com')
            ->setRoles([$role])
            ->setPassword('not-used-in-tests');

        $em->persist($user);
        $em->flush();

        return $user;
    }

    public function testCatalogueIsPublic(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalogue');

        self::assertResponseIsSuccessful();
    }

    public function testNewRedirectsAnonymousToLogin(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalogue/nouveau');

        self::assertResponseStatusCodeSame(302);
    }

    public function testNewIsForbiddenForSimpleUser(): void
    {
        $client = static::createClient();
        $client->loginUser($this->createUser($client, 'ROLE_USER'));
        $client->request('GET', '/catalogue/nouveau');

        self::assertResponseStatusCodeSame(403);
    }

    public function testNewIsAccessibleForAdmin(): void
    {
        $client = static::createClient();
        $client->loginUser($this->createUser($client, 'ROLE_ADMIN'));
        $client->request('GET', '/catalogue/nouveau');

        self::assertResponseIsSuccessful();
    }

    public function testDeleteInGetIsRejectedWith405(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalogue/1/supprimer');

        self::assertResponseStatusCodeSame(405);
    }
}
