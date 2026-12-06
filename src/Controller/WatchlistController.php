<?php

namespace App\Controller;

use App\Entity\WatchlistItem;
use App\Form\WatchlistItemType;
use App\Repository\WatchlistItemRepository;
use App\Service\WatchlistStats;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/watchlist')]
#[IsGranted('ROLE_USER')]
final class WatchlistController extends AbstractController
{
    #[Route(name: 'app_watchlist_index', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        WatchlistItemRepository $repository,
        WatchlistStats $stats,
        EntityManagerInterface $entityManager,
    ): Response {
        // L'utilisateur est fixé côté serveur AVANT le formulaire (jamais depuis le client)
        $item = new WatchlistItem();
        $item->setUser($this->getUser())->setAddedAt(new \DateTimeImmutable());

        $form = $this->createForm(WatchlistItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->syncWatchedDate($item);
            $entityManager->persist($item);
            $entityManager->flush();

            $this->addFlash('success', 'Film ajouté à votre watchlist.');

            return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
        }

        $items = $repository->findByUser($this->getUser());

        return $this->render('watchlist/index.html.twig', [
            'items' => $items,
            'form' => $form,
            'totalDuration' => $stats->totalDuration($items),
            'completionRate' => $stats->completionRate($items),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_watchlist_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(WatchlistItem $item, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->assertOwner($item);

        $form = $this->createForm(WatchlistItemType::class, $item, ['include_movie' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->syncWatchedDate($item);
            $entityManager->flush();

            $this->addFlash('success', 'Statut mis à jour.');

            return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('watchlist/edit.html.twig', [
            'item' => $item,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_watchlist_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(WatchlistItem $item, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->assertOwner($item);

        if ($this->isCsrfTokenValid('delete_watchlist'.$item->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($item);
            $entityManager->flush();

            $this->addFlash('warning', 'Film retiré de votre watchlist.');
        }

        return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
    }

    /** Anti-IDOR : on refuse l'accès à l'élément d'un autre utilisateur (403). */
    private function assertOwner(WatchlistItem $item): void
    {
        if ($item->getUser()?->getUserIdentifier() !== $this->getUser()?->getUserIdentifier()) {
            throw $this->createAccessDeniedException('Cet élément ne vous appartient pas.');
        }
    }

    /** Règle métier : la date de visionnage suit automatiquement le statut. */
    private function syncWatchedDate(WatchlistItem $item): void
    {
        if ($item->isWatched()) {
            if (null === $item->getWatchedAt()) {
                $item->markAsWatched();
            }
        } else {
            $item->markAsToWatch();
        }
    }
}