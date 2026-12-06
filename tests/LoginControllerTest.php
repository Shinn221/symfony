<?php

namespace App\Tests;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class LoginControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private string $email;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $container = static::getContainer();
        $em = $container->get('doctrine.orm.entity_manager');

        /** @var UserPasswordHasherInterface $passwordHasher */
        $passwordHasher = $container->get('security.user_password_hasher');

        // Email unique : on ne supprime plus les autres utilisateurs de la base de test
        $this->email = uniqid('login_', true) . '@example.com';

        $user = (new User())->setEmail($this->email);
        $user->setPassword($passwordHasher->hashPassword($user, 'password'));

        $em->persist($user);
        $em->flush();
    }

    public function testLogin(): void
    {
        // Refusé : email inconnu
        $this->client->request('GET', '/login');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Sign in', [
            '_username' => 'doesNotExist@example.com',
            '_password' => 'password',
        ]);

        self::assertResponseRedirects('/login');
        $this->client->followRedirect();
        self::assertSelectorExists('.alert-danger');

        // Refusé : mauvais mot de passe
        $this->client->request('GET', '/login');
        $this->client->submitForm('Sign in', [
            '_username' => $this->email,
            '_password' => 'bad-password',
        ]);

        self::assertResponseRedirects('/login');
        $this->client->followRedirect();
        self::assertSelectorExists('.alert-danger');

        // Accepté : bons identifiants, redirection vers le catalogue
        $this->client->request('GET', '/login');
        $this->client->submitForm('Sign in', [
            '_username' => $this->email,
            '_password' => 'password',
        ]);

        self::assertResponseRedirects('/catalogue');
        $this->client->followRedirect();
        self::assertSelectorNotExists('.alert-danger');
    }
}