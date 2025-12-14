<?php

namespace App\Form;

use App\Entity\Player;
use App\Entity\Team;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;

class PlayerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomJoueur', TextType::class, [
                'label' => 'Nom du joueur',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le nom du joueur'
                ]
            ])
            ->add('salaire', MoneyType::class, [
                'label' => 'Salaire (€)',
                'currency' => 'EUR',
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Saisir le salaire'
                ],
                'constraints' => [
                    new NotBlank(),
                    new Positive()
                ]
            ])
            ->add('poste', ChoiceType::class, [
                'label' => 'Poste',
                'choices' => [
                    'Gardien' => 'Gardien',
                    'Défenseur' => 'Défenseur',
                    'Milieu' => 'Milieu',
                    'Attaquant' => 'Attaquant'
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('nationalite', TextType::class, [
                'label' => 'Nationalité',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Pays du joueur'
                ]
            ])
            ->add('photoFile', FileType::class, [
                'label' => 'Photo du joueur',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Image([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, PNG ou WebP)',
                    ])
                ],
                'attr' => [
                    'class' => 'form-control',
                    'onchange' => 'previewImage(this)'
                ]
            ])
            ->add('team', EntityType::class, [
                'class' => Team::class,
                'choice_label' => 'nomEquipe',
                'label' => 'Équipe',
                'placeholder' => 'Sélectionner une équipe',
                'attr' => ['class' => 'form-select']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Player::class,
        ]);
    }
}
