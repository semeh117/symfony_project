<?php

namespace App\Form;

use App\Entity\Team;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TeamType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomEquipe', TextType::class, [
                'label' => "Nom de l'équipe",
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => "Entrez le nom de l'équipe",
                ],
            ])
            ->add('pays', TextType::class, [
                'label' => 'Pays',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le pays',
                ],
            ])
            ->add('logo', FileType::class, [
                'label' => "Logo de l'équipe",
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'onchange' => 'previewImage(this)',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Team::class,
        ]);
    }
}
