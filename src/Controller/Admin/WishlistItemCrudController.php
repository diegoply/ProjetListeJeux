<?php

namespace App\Controller\Admin;

use App\Entity\WishlistItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;

class WishlistItemCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return WishlistItem::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            AssociationField::new('user', 'Utilisateur'),

            AssociationField::new('game', 'Jeu'),

            ChoiceField::new('priority', 'Priorité')
                ->setChoices([
                    'Basse' => 'low',
                    'Normale' => 'medium',
                    'Haute' => 'high',
                ]),

            ChoiceField::new('status', 'Statut')
                ->setChoices([
                    'À acheter' => 'to_buy',
                    'En cours' => 'in_progress',
                    'Terminé' => 'completed',
                ]),

            DateTimeField::new('addedAt', 'Date d’ajout')
                ->hideOnForm(),
    ];
}
}
