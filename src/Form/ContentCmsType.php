<?php

namespace App\Form;

use App\Entity\ContentCms;
use Symfony\Component\Form\AbstractType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class ContentCmsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('ordre',HiddenType::class, array(
            'label' => 'Ordre',
            'attr' => array(
                'class' => 'postion-paragraphe',
                'empty_data' => '9999',
            )
        ))
        ->add('title', TextType::class, array(
            'label' => 'Titre',
            'required' => false,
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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContentCms::class,
            'attr' => ['class' => 'box-contentCms']

        ]);
    }
}
