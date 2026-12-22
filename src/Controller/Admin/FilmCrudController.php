<?php

namespace App\Controller\Admin;

use App\Entity\Film;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class FilmCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Film::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Film')
            ->setEntityLabelInPlural('Films')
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
            TextField::new('titre')->setLabel('Titre'),
            BooleanField::new('prochainement')->setLabel('Prochainement')->setHelp('A cocher avant sortie en salle uniquement'),
            SlugField::new('slug')->setTargetFieldName('titre')->setLabel('URL')->setHelp('URL générée automatiquement')->hideOnIndex(),
            DateField::new('date_sortie')->setLabel('Date de sortie'),
            TextField::new('realisation')->setLabel('Réalisation'),
            TextareaField::new('acteurs')->setLabel('Acteurs'),
            TextareaField::new('synopsis')->setLabel('Synopsis')->hideOnIndex(),
            ImageField::new('affiche')->setLabel('Affiche')->setUploadedFileNamePattern('[year]-[month]-[day]-[contenthash].[extension]')->setBasePath('/uploads')->setUploadDir('public/uploads')->setRequired($required), 
        ];
    }
    
}
