<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Movie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MovieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Titre',
            ])
            ->add('synopsis', null, [
                'label' => 'Synopsis',
                'required' => false,
            ])
            ->add('duration', null, [
                'label' => 'Durée (en minutes)',
            ])
            ->add('releaseDate', null, [
                'label' => 'Date de sortie',
                'widget' => 'single_text',
            ])
            ->add('rating', null, [
                'label' => 'Note (sur 5)',
                'required' => false,
            ])
            ->add('poster', null, [
                'label' => 'Affiche (URL)',
                'required' => false,
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name', // Remplace par 'label' ou 'title' si ta propriété dans Category a un autre nom
                'label' => 'Catégorie',
                'placeholder' => 'Choisir une catégorie',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Movie::class,
        ]);
    }
}
