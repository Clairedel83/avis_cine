<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints as Assert;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom : (*)',
                'constraints' => [
                    new Assert\Length(
                        min: 2,
                        max: 30,
                        minMessage: "Le nom doit contenir au moins {{ limit }} caractères.",
                        maxMessage: "Le nom doit contenir au maximum {{ limit }} caractères."
                    ),
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre nom.'
                    )
                ],
                'attr' => [
                    'placeholder' => "Nom",
                    'minlength' => 2,
                    'maxlength' => 30
                ]
            ])

            ->add('prenom', TextType::class, [
                'label' => 'Prénom : (*)',
                'constraints' => [
                    new Assert\Length(
                        min: 2,
                        max: 30,
                        minMessage: "Le prénom doit contenir au moins {{ limit }} caractères.",
                        maxMessage: "Le prénom doit contenir au maximum {{ limit }} caractères."
                    ),
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre prénom.'
                    )
                ],
                'attr' => [
                    'placeholder' => "Prénom",
                    'minlength' => 2,
                    'maxlength' => 30
                ]
            ])

            ->add('email', EmailType::class, [
                'label' => 'Adresse email : (*)',
                'attr' => [
                    'placeholder' => "Adresse email",
                    'maxlength' => 180,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre adresse email.'
                    ),

                    new Assert\Email(
                        message: 'Veuillez renseigner une adresse email valide.'
                    ),

                    new Assert\Length(
                        max: 180,
                        maxMessage: 'L’adresse email ne doit pas dépasser {{ limit }} caractères.'
                    ),
                ],
            ])

            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,

                'invalid_message' => 'Les mots de passe saisis ne correspondent pas.',

                'constraints' => [
                    new Assert\Length(
                        min: 10,
                        minMessage: 'Le mot de passe doit contenir au moins 10 caractères.'
                    ),

                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre mot de passe.'
                    ),

                    new Assert\Regex(
                        pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[+!@#$%^&*]).+$/',
                        message: 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et caractère spécial.'
                    )
                ],
                'first_options' => [
                    'label' => 'Mot de passe : (*)',
                    'attr' => [
                        'placeholder' => "**************"
                    ]
                ],
                'second_options' => [
                    'label' => 'Confirmez le mot de passe : (*)',
                    'attr' => [
                        'placeholder' => "**************"
                    ]
                ],
                'mapped' => false,
            ])

            ->add('submit', SubmitType::class, [
                'label' => 'S\'inscrire',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
