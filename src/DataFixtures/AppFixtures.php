<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Movie;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Comptes de test (mots de passe à documenter dans le README.md)
        $admin = new User();
        $admin->setEmail('admin@cinetech.fr')
            ->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('user@cinetech.fr')
            ->setRoles(['ROLE_USER']);
        $user->setPassword($this->hasher->hashPassword($user, 'user123'));
        $manager->persist($user);

        $categories = [];
        foreach (['Science-Fiction', 'Action', 'Thriller', 'Comédie', 'Drame'] as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        for ($i = 0; $i < 30; $i++) {
            $movie = new Movie();
            $releaseDate = $faker->dateTimeBetween('-20 years', 'now');

            $movie->setTitle(ucfirst($faker->words(3, true)))
                ->setSynopsis($faker->paragraphs(2, true))
                ->setDuration($faker->numberBetween(80, 180))
                ->setReleaseDate($releaseDate)
                ->setPressRating($faker->randomFloat(1, 1, 5))
                ->setCategory($faker->randomElement($categories));

            $manager->persist($movie);
        }

        $manager->flush();
    }
}
