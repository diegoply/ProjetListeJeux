<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use App\Controller\Admin\GameCrudController;
use App\Controller\Admin\GenreCrudController;
use App\Controller\Admin\PublisherCrudController;
use App\Controller\Admin\GameImageCrudController;
use App\Controller\Admin\WishlistItemCrudController;
use App\Controller\Admin\UserCrudController;



#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->redirectToRoute('admin_game_index');

        // Option 1. You can make your dashboard redirect to some common page of your backend
        //
        // return $this->redirectToRoute('admin_user_index');

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirectToRoute('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('ProjetListeJeux');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkTo(GameCrudController::class, 'Jeux', 'fas fa-gamepad');
        yield MenuItem::linkTo(GenreCrudController::class, 'Genres', 'fas fa-tags');
        yield MenuItem::linkTo(PublisherCrudController::class, 'Éditeurs', 'fas fa-building');
        yield MenuItem::linkTo(GameImageCrudController::class, 'Captures d’écran', 'fas fa-images');
        yield MenuItem::linkTo(WishlistItemCrudController::class, 'Listes de souhaits', 'fas fa-heart');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fas fa-users');
        // yield MenuItem::linkTo(SomeCrudController::class, 'The Label', 'fas fa-list');
    }
}
