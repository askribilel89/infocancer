<?php

namespace App\Form;

use App\Form\MediaPageType;
use App\Entity\ParagraphesPage;
use Symfony\Component\Form\AbstractType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

class ParagraphesPageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
             ->add('toDownload', CheckboxType::class, array(
                'label' => 'à télécharger',
                'required' => false,
            )) 
            ->add('ordre', HiddenType::class, array(
                'label' => 'Ordre',
                'attr' => array(
                    'class' => 'postion-paragraphe',
                    'empty_data' => '9999',
                )
            ))
            ->add('title', TextType::class, array(
                'label' => 'Titre',
                'required' => true,
                'attr' => array(
                    'class' => 'form-control titlePragraphe',
                )
            ))
            ->add('text', CKEditorType::class, array(
                'label' => 'Contenu',
                'label_attr' => array('class' => 'mce-tinymce'),
                'required' => false,
                'attr' => array(
                    'class' => 'tinymce',
                    'data-theme' => 'moderne' // Skip it if you want to use default theme
                )
            ))
            ->add(
                'style',
                ChoiceType::class,
                array(
                    'required' => true,
                    'label' => 'Style de paragraphe (*)',
                    'choices' => array(
                        'Pas d\'image' => '0',
                        'Afficher les images' => '1',
                        'galerie photo' => '5',
                    ),
                    'attr' => array(
                        'class' => 'form-control choiceStyle requiredInput',
                    )
                )
            )
            ->add(
                'styleCouleur',
                ChoiceType::class,
                array(
                    'required' => true,
                    'label' => 'Style couleur (*)',
                    'choices' => array(
                        'Normal' => '0',
                        'Encadré' => '1',
                    ),
                    'attr' => array(
                        'class' => 'form-control choiceStyle styleCouleur requiredInput',
                    )
                )
            )
            ->add('images', CollectionType::class, array(
                'entry_type'   => MediaPageType::class,
                'required'  => false, //todo change this
                'allow_add' => true,
                'delete_empty' => true,
                'by_reference' => false,
                'allow_delete' => true,
                'label' => 'Images',
                'prototype' => true,
                'prototype_name' => '__child_prot__',
                'entry_options' => [
                    'attr' => ['class' => 'images-box']
                ],
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ParagraphesPage::class,
            'attr' => ['class' => 'box-paragraphe']
        ]);
    }
}
