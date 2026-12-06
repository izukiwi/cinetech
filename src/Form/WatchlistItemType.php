<?php

namespace App\Form;

use App\Entity\Movie;
use App\Entity\WatchlistItem;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WatchlistItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['include_movie']) {
            $builder->add('movie', EntityType::class, [
                'class' => Movie::class,
                'choice_label' => 'title',
                'label' => 'Film',
                'placeholder' => 'Choisir un film',
            ]);
        }

        $builder->add('status', ChoiceType::class, [
            'label' => 'Statut',
            'choices' => [
                'À voir' => WatchlistItem::STATUS_TO_WATCH,
                'Déjà vu' => WatchlistItem::STATUS_WATCHED,
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WatchlistItem::class,
            'include_movie' => true,
        ]);
        $resolver->setAllowedTypes('include_movie', 'bool');
    }
}