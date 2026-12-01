<?php

namespace App\Controller;

use App\Entity\Game;
use App\Entity\WishlistItem;
use App\Repository\WishlistItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/wishlist')]
#[IsGranted('ROLE_USER')]
final class WishlistController extends AbstractController
{
    // Afficher la wishlist de l'utilisateur connecté
    #[Route('/', name: 'app_wishlist_index', methods: ['GET'])]
    public function index(
        WishlistItemRepository $wishlistItemRepository
    ): Response {

        $wishlistItems = $wishlistItemRepository->findBy([
            'user' => $this->getUser(),
        ]);

        return $this->render('wishlist/index.html.twig', [
            'wishlistItems' => $wishlistItems,
        ]);
    }

    // Ajouter un jeu à la wishlist
    #[Route('/ajouter/{id}', name: 'app_wishlist_add', methods: ['POST'])]
    public function add(
        Game $game,
        Request $request,
        EntityManagerInterface $entityManager
    ): RedirectResponse {

        // Vérifier le jeton CSRF
        if (!$this->isCsrfTokenValid(
            'add_wishlist_' . $game->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        // Récupérer l'utilisateur connecté
        $user = $this->getUser();

        // Vérifier si le jeu existe déjà dans sa wishlist
        $existingItem = $entityManager
            ->getRepository(WishlistItem::class)
            ->findOneBy([
                'user' => $user,
                'game' => $game,
            ]);

        if ($existingItem) {
            $this->addFlash('warning', 'Ce jeu est déjà dans votre wishlist.');

            return $this->redirectToRoute('app_game_show', [
                'id' => $game->getId(),
            ]);
        }

        // Créer une nouvelle entrée dans la wishlist
        $wishlistItem = new WishlistItem();

        $wishlistItem->setUser($user);
        $wishlistItem->setGame($game);
        $wishlistItem->setAddedAt(new \DateTimeImmutable());
        $wishlistItem->setPriority('normal');
        $wishlistItem->setStatus('à acheter');

        // Enregistrer dans la base de données
        $entityManager->persist($wishlistItem);
        $entityManager->flush();

        $this->addFlash('success', 'Le jeu a été ajouté à votre wishlist.');

        return $this->redirectToRoute('app_game_show', [
            'id' => $game->getId(),
        ]);
    }

    // Modifier la priorité et le statut d'un jeu
    #[Route('/modifier/{id}', name: 'app_wishlist_edit', methods: ['POST'])]
    public function edit(
        WishlistItem $wishlistItem,
        Request $request,
        EntityManagerInterface $entityManager
    ): RedirectResponse {

        // Vérifier que l'entrée appartient à l'utilisateur connecté
        if ($wishlistItem->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // Vérifier le jeton CSRF
        if (!$this->isCsrfTokenValid(
            'edit_wishlist_' . $wishlistItem->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        // Récupérer les nouvelles valeurs
        $priority = $request->request->get('priority');
        $status = $request->request->get('status');

        // Vérifier les valeurs autorisées
        if (
            !in_array($priority, ['basse', 'normale', 'haute'], true)
            || !in_array($status, ['à acheter', 'en cours', 'terminé', 'abandonné'], true)
        ) {
            throw $this->createAccessDeniedException('Valeurs invalides.');
        }

        // Modifier les informations
        $wishlistItem->setPriority($priority);
        $wishlistItem->setStatus($status);

        // Enregistrer les modifications
        $entityManager->flush();

        $this->addFlash('success', 'Votre liste de souhaits a été mise à jour.');

        return $this->redirectToRoute('app_wishlist_index');
    }
}