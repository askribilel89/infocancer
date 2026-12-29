<?php
// src/Form/MenuSelectionType.php

namespace App\Form;

use App\Entity\Page;
use App\Entity\MenuFooter;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType as TypeTextType;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Validator\Constraints\NotBlank;


class MenuFooterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options) : void
    {
        $builder
            ->add('position', HiddenType::class, array(
                'label' => 'Ordre',
                'required' => false,
                'attr' => array(
                    'class' => 'postion-pages',
                    'empty_data' => '9999',
                )
            ))
            ->add('page', EntityType::class, [
                'class' => Page::class,
                'choice_label' =>
                function (Page $menu) {
                    // return sprintf('%d - %s', $menu->getId(), $menu->getLibelle());
                    return sprintf('%d - %s', $menu->getId(), $menu->getLibelle());
                },
                'label' => 'Titre',
                'required' => true,
                'placeholder' => 'Choisissez une page',
                'attr' => array(
                    'class' => 'form-control namePages js-example-basic-single ',
                    'autocomplete' => 'on',
                    'data-prefix_page' => $_ENV['SITE_URL']
                ),
                'help' => '   ',
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('m')
                     //   ->where('m.parentId = 0')
                        ->andwhere('m.online = true')
                        ->orderBy('m.libelle', 'ASC');
                },
                'constraints' => [
                    new NotBlank([
                        'message' => 'Ce champ est obligatoire.', // Personnalisez votre message ici
                    ]),
                ],
            ])
            ->add('firstSlug', EntityType::class, [
                'class' => Page::class,
                'choice_label' =>
                function (Page $menu) {
                    return sprintf('%s', $menu->getFirstSlug());
                },
                'label' => false,
                'mapped' => false,
                'required' => false,
                'attr' => array(
                    'class' => 'form-control firstSlug hidden', //hidden
                ),
            ])
            ->add('secondSlug', EntityType::class, [
                'class' => Page::class,
                'choice_label' =>
                function (Page $menu) {
                    return sprintf('%s', $menu->getSecondSlug());
                },
                'label' => false,
                'mapped' => false,
                'required' => false,
                'attr' => array(
                    'class' => 'form-control secondSlug hidden', //hidden
                ),
            ])
            ->add('subPages', CollectionType::class, array(
                'entry_type'   => SubPageFooterType::class,
                'required'  => false, //todo change this
                'allow_add' => true,
                'delete_empty' => true,
                'by_reference' => false,
                'allow_delete' => true,
                'label' => 'Sous pages',
                'prototype' => true,
                'prototype_name' => '__child_prot__',
                'entry_options' => [
                    'attr' => ['class' => 'subPages-box']
                ],
            ));
    }

    public function configureOptions(OptionsResolver $resolver) : void
    {
        $resolver->setDefaults([
            'data_class' => MenuFooter::class,
            'attr' => ['class' => 'box-paragraphe']
        ]);
    }
}
