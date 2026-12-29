<?php

namespace App\Form;

use App\Entity\Page;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GenerateFaqType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options) : void
    {
        $builder
            ->add('localisation', EntityType::class, [
                'class' => Page::class,
                'choice_label' => 'libelle',
                'placeholder' => 'Selectionner un type de cancer',
                'required' => true,
                'attr' => ['class' => ''],
                'query_builder' => function ($repo) {
                    // tu peux personnaliser la requête ici si besoin
                    return $repo->createQueryBuilder('m')
                        ->where('m.parentId = :parentId')
                        ->setParameter('parentId', 4) 
                        ->orderBy('m.id', 'ASC');
                },
            ])
            // ->add('generate', SubmitType::class, [
            //     'label' => 'Générer FAQ',
            //     'attr' => ['class' => 'btn btn-primary'],
            // ])
            ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // pas d’option data_class ici, formulaire simple
            // ou si tu veux une classe DTO, tu peux la mettre ici
        ]);
    }
}
