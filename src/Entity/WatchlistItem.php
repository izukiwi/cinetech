<?php

namespace App\Entity;

use App\Repository\WatchlistItemRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WatchlistItemRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_user_movie', columns: ['user_id', 'movie_id'])]
#[UniqueEntity(fields: ['user', 'movie'], message: 'Ce film est déjà dans votre watchlist.')]
class WatchlistItem
{
    public const STATUS_TO_WATCH = 'to_watch';
    public const STATUS_WATCHED = 'watched';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Veuillez choisir un film.')]
    private ?Movie $movie = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: [self::STATUS_TO_WATCH, self::STATUS_WATCHED], message: 'Statut invalide.')]
    private string $status = self::STATUS_TO_WATCH;

    #[ORM\Column]
    private ?\DateTimeImmutable $addedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $watchedAt = null;

    public function getId(): ?int { return $this->id; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }

    public function getMovie(): ?Movie { return $this->movie; }
    public function setMovie(?Movie $movie): static { $this->movie = $movie; return $this; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }

    public function getAddedAt(): ?\DateTimeImmutable { return $this->addedAt; }
    public function setAddedAt(\DateTimeImmutable $addedAt): static { $this->addedAt = $addedAt; return $this; }

    public function getWatchedAt(): ?\DateTimeImmutable { return $this->watchedAt; }

    public function isWatched(): bool
    {
        return $this->status === self::STATUS_WATCHED;
    }

    /** Logique métier : passer en "vu" renseigne automatiquement la date. */
    public function markAsWatched(): static
    {
        $this->status = self::STATUS_WATCHED;
        $this->watchedAt = new \DateTimeImmutable();

        return $this;
    }

    public function markAsToWatch(): static
    {
        $this->status = self::STATUS_TO_WATCH;
        $this->watchedAt = null;

        return $this;
    }
}