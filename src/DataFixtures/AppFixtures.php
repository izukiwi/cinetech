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
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // 1. Créer 5 catégories et les conserver dans un tableau
        $categories = [];
        foreach (['Science-Fiction', 'Action', 'Thriller', 'Comédie', 'Drame'] as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        // 2. Créer 30 films reliés aléatoirement à une catégorie
        for ($i = 0; $i < 30; $i++) {
            $releaseDate = \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-15 years', 'now')
            );

            $movie = new Movie();
            $movie->setTitle(ucfirst($faker->words(3, true)))
                ->setSynopsis($faker->paragraphs(2, true))
                ->setDuration($faker->numberBetween(75, 195))
                ->setReleaseDate($releaseDate)
                ->setRating($faker->randomFloat(1, 0, 5))
                ->setPoster('https://picsum.photos/seed/movie' . $i . '/400/600')
                ->setCategory($faker->randomElement($categories));

            $manager->persist($movie);
        }

        // 3. Créer un compte Admin et un compte Utilisateur standard
        $admin = new User();
        $admin->setEmail('admin@cinetech.fr');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('user@cinetech.fr');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'user123'));
        $manager->persist($user);

        // Un seul flush en sortie
        $manager->flush();
    }
}
