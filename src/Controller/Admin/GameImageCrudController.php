<?php

namespace App\Controller\Admin;

use App\Entity\GameImage;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use Vich\UploaderBundle\Form\Type\VichImageType;

class GameImageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return GameImage::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            TextField::new('imageFile', 'Capture d’écran')
                ->setFormType(VichImageType::class)
                ->onlyOnForms(),

            ImageField::new('imageName', 'Capture d’écran')
                ->setBasePath('/images/game-images')
                ->hideOnForm(),

            AssociationField::new('game', 'Jeu associé'),
        ];
    }
}
