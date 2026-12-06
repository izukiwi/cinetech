<?php

namespace App\Tests\Controller;

use App\Entity\Category;
use App\Entity\Movie;
use App\Entity\User;
use App\Entity\WatchlistItem;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class WatchlistControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);

        // Base de test propre avant chaque test (ordre : enfants avant parents)
        $connection = $this->em->getConnection();
        foreach (['watchlist_item', 'review', 'movie', 'category', '`user`'] as $table) {
            $connection->executeStatement('DELETE FROM '.$table);
        }
    }

    private function createUser(string $email): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setRoles(['ROLE_USER']);
        $user->setPassword('not-used-in-tests');
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    private function createItemFor(User $owner): WatchlistItem
    {
        $category = new Category();
        $category->setName('Test');
        $this->em->persist($category);

        $movie = new Movie();
        $movie->setTitle('Film de test');
        $movie->setDuration(100);
        $movie->setReleaseDate(new \DateTimeImmutable('2020-01-01'));
        $movie->setCategory($category);
        $this->em->persist($movie);

        $item = new WatchlistItem();
        $item->setUser($owner);
        $item->setMovie($movie);
        $item->setAddedAt(new \DateTimeImmutable());
        $this->em->persist($item);
        $this->em->flush();

        return $item;
    }

    public function testOwnerCanViewHisWatchlist(): void
    {
        $owner = $this->createUser('owner@test.fr');
        $this->createItemFor($owner);

        $this->client->loginUser($owner);
        $this->client->request('GET', '/watchlist');

        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('body', 'Film de test');
    }

    public function testAnotherUserCannotEditSomeoneElsesItem(): void
    {
        $owner = $this->createUser('owner@test.fr');
        $intruder = $this->createUser('intruder@test.fr');
        $item = $this->createItemFor($owner);

        $this->client->loginUser($intruder);
        $this->client->request('GET', '/watchlist/'.$item->getId().'/edit');

        $this->assertResponseStatusCodeSame(403);
    }

    public function testDeleteIsRefusedInGet(): void
    {
        $owner = $this->createUser('owner@test.fr');
        $item = $this->createItemFor($owner);

        $this->client->loginUser($owner);
        $this->client->request('GET', '/watchlist/'.$item->getId().'/delete');

        $this->assertResponseStatusCodeSame(405);
    }
}