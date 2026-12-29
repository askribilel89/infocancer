<?php

namespace App\Form;

use App\Entity\MetasPage;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class MetasPageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextareaType::class, array(
                'label' => 'Meta titre (65 caractères)',
                'required' => false,
                'attr' => array(
                    'class' => 'form-control label-metaTitle',
                    'rows' => '2',
                )
            ))
            ->add('descr', TextareaType::class, array(
                'label' => 'Meta description (160 caractères)',
                'required' => false,
                'attr' => array(
                    'class' => 'form-control',
                    'rows' => '4',
                )
            ))
            ->add('urlImg', TextType::class, array(
                'label' => 'Image (1200 x 630 px)',
                'required' => false,
                'attr' => array(
                    'class' => 'form-control labelImageSeo  ',
                )
            ))
            ->add('choisir-une-image', ButtonType::class, [
                'label' => 'Choisir une image',
                'attr' => array(
                    'class' => 'btn btn-primary choice-image-seo',
                    'mapped' => false,
                    'data-type' => 'Page_metas_urlImg'
                )
            ]);
        /*        ->add('titleRs', TextareaType::class, array(
                'label' => 'Titre réseaux sociaux',
                'required' => false,
                'attr' => array(
                    'class' => 'form-control',
                    'rows' => '2',
                )
            )) */

        /*        ->add('descrRs', TextareaType::class, array(
                'label' => 'Description réseaux sociaux',
                'required' => false,
                'attr' => array(
                    'class' => 'form-control',
                    'rows' => '4',
                )
            ))  */
        /*             ->add('kw', TextareaType::class, array(
                'label' => 'Meta keywords',
                'required' => false,
                'attr' => array(
                    'class' => 'form-control',
                    'rows' => '4',
                )
            )) */
        /*         ->add('img', FileType::class, array(
                'label' => 'Image',
                'data_class' => null,
                'required' => false,
                'attr' => array('class' => 'form-control', 'placeholder' => 'aaaaaaabbb')
            ))   */
        /*      ->add('imageFile', FileType::class, [
                'label' => 'Image',
                'label_attr'=> array('class' => 'labelFileImage'),
                'required' => false,
                'attr' => array('class' => 'inputFileImage form-control')
            ])
            ->add('imageRsFile', FileType::class, [
                'label' => 'Image réseaux sociaux',
                'required' => false,
                'attr' => array('class' => 'inputFileImageRs form-control')

            ]) */
        /* ->add('imgRs', FileType::class, array(
                'label' => 'Image réseaux sociaux',
                'data_class' => null,
                'required' => false,
                'attr' => array('class' => 'form-control')
            )) */
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MetasPage::class,
        ]);
    }
}
