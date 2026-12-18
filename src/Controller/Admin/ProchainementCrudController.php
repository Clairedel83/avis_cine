<?php

namespace App\Controller\Admin;

use App\Entity\Prochainement;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ProchainementCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Prochainement::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Film')
            ->setEntityLabelInPlural('Prochainement à l\'affiche')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        $required = true;

        // permet de modifier la propriété required, uniquement pour la page d'édition
        if ($pageName == 'edit') {
            $required = false;
        };

        return [
            ImageField::new('affiche')->setLabel('Affiche')->setUploadedFileNamePattern('[year]-[month]-[day]-[contenthash].[extension]')->setBasePath('/uploads')->setUploadDir('public/uploads')->setRequired($required),
            BooleanField::new('isActive')->setLabel('Prochainement à l\'affiche'), 
        ];
    }
    
}
