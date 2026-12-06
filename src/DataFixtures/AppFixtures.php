<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Movie;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // 1. Créer 5 catégories et les conserver dans un tableau indexé par nom
        $categories = [];
        foreach (['Science-Fiction', 'Action', 'Thriller', 'Comédie', 'Drame'] as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[$name] = $category;
        }

        // 2. Créer 20 vrais films : [titre, synopsis, durée (min), date de sortie, note, catégorie]
        $movies = [
            // Science-Fiction
            ['Inception', 'Un voleur spécialisé dans l\'infiltration des rêves doit implanter une idée dans l\'esprit d\'un héritier.', 148, '2010-07-21', 4.8, 'Science-Fiction'],
            ['Interstellar', 'Des astronautes traversent un trou de ver pour trouver une nouvelle planète habitable pour l\'humanité.', 169, '2014-11-05', 4.7, 'Science-Fiction'],
            ['Matrix', 'Un informaticien découvre que le monde qu\'il connaît est une simulation créée par des machines.', 136, '1999-06-23', 4.6, 'Science-Fiction'],
            ['Blade Runner 2049', 'Un officier de police découvre un secret enfoui qui pourrait faire basculer ce qu\'il reste de la société.', 164, '2017-10-04', 4.3, 'Science-Fiction'],

            // Action
            ['Mad Max: Fury Road', 'Dans un désert post-apocalyptique, une guerrière tente de fuir un tyran avec cinq captives.', 120, '2015-05-14', 4.2, 'Action'],
            ['John Wick', 'Un ancien tueur à gages reprend les armes pour venger la mort de son chien.', 101, '2014-10-24', 4.0, 'Action'],
            ['Gladiator', 'Un général romain trahi devient gladiateur et cherche à venger sa famille.', 155, '2000-06-20', 4.5, 'Action'],
            ['Piège de cristal', 'Un policier new-yorkais affronte seul des terroristes qui ont pris une tour en otage.', 132, '1988-07-20', 4.3, 'Action'],

            // Thriller
            ['Parasite', 'Une famille pauvre s\'infiltre peu à peu dans la vie d\'une riche famille de Séoul.', 132, '2019-05-30', 4.6, 'Thriller'],
            ['Seven', 'Deux inspecteurs traquent un tueur en série qui s\'inspire des sept péchés capitaux.', 127, '1995-09-22', 4.5, 'Thriller'],
            ['Le Silence des agneaux', 'Une jeune recrue du FBI demande l\'aide d\'un psychiatre cannibale pour retrouver un tueur.', 118, '1991-02-14', 4.6, 'Thriller'],
            ['Shutter Island', 'Un marshal enquête sur la disparition d\'une patiente dans un hôpital psychiatrique isolé.', 138, '2010-02-19', 4.3, 'Thriller'],

            // Comédie
            ['Le Fabuleux Destin d\'Amélie Poulain', 'Une jeune serveuse parisienne décide de changer en secret la vie des gens qui l\'entourent.', 122, '2001-04-25', 4.3, 'Comédie'],
            ['Intouchables', 'Un homme riche et paralysé engage un jeune de banlieue comme aide à domicile.', 112, '2011-11-02', 4.5, 'Comédie'],
            ['Les Visiteurs', 'Un chevalier du Moyen Âge et son écuyer sont projetés dans la France du XXe siècle.', 107, '1993-02-17', 3.9, 'Comédie'],
            ['La Grande Vadrouille', 'Trois Français aident des aviateurs anglais à traverser la France occupée.', 132, '1966-12-01', 4.1, 'Comédie'],

            // Drame
            ['Le Parrain', 'Le patriarche d\'une famille mafieuse new-yorkaise transmet peu à peu son empire à son fils.', 175, '1972-03-24', 4.9, 'Drame'],
            ['La Ligne verte', 'Un gardien de prison découvre qu\'un condamné à mort possède un don extraordinaire.', 189, '1999-12-10', 4.6, 'Drame'],
            ['Forrest Gump', 'Un homme simple d\'esprit traverse plusieurs décennies de l\'histoire américaine.', 142, '1994-07-06', 4.6, 'Drame'],
            ['Les Évadés', 'Un banquier condamné à tort se lie d\'amitié avec un détenu et prépare son évasion.', 142, '1994-09-23', 4.8, 'Drame'],
        ];

        foreach ($movies as $i => [$title, $synopsis, $duration, $date, $rating, $categoryName]) {
            $movie = new Movie();
            $movie->setTitle($title)
                ->setSynopsis($synopsis)
                ->setDuration($duration)
                ->setReleaseDate(new \DateTimeImmutable($date))
                ->setRating($rating)
                ->setPoster('https://picsum.photos/seed/movie' . $i . '/400/600')
                ->setCategory($categories[$categoryName]);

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