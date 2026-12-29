<?php

namespace App\Form;

use App\Entity\MediaPage;
use App\Entity\ImagesPage;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class MediaPageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
         /*    ->add('titleImagePlaceholder', TextType::class, array(
                'label' => 'placeHolderTitleImage',
                'mapped' => false,
                'attr' => array(
                    'class' => 'placeHolder-image-Media',
                )
            )) */
            ->add('ordre',  HiddenType::class, array(
                'label' => 'Ordre',
                'attr' => array(
                    'class' => 'postion-Media',
                    'empty_data' => '9999',
                )
            ))
            ->add('url', TextType::class, array(
                'label' => 'URL du lien (optionnel)',
                'required' => false,
                'attr' => array(
                    'class' => 'form-control',
                )
            ))

            ->add(
                'style',
                ChoiceType::class,
                array(
                    'required' => true,
                    'label' => 'Style d\'image',
                    'choices' => array(
                        'Aucun style image' => '0',
                        'Image à droite' => '1',
                        'Image à gauche' => '2',
                        'Image en haut' => '3',
                        'Image en bas' => '4',
                        'Image à droite grande' => '7',
                        'Image à gauche grande' => '8',
                        'Image en haut grande' => '9',
                        'Image en bas grande' => '10',
                    ),
                    'label_attr' => array(
                        'class' => 'choicesLabelStyle'
                    ),
                    'attr' => array(
                        'class' => 'form-control choiceStyle',
                    )
                )
            )
            ->add(
                'nonPopup',
                CheckboxType::class,
                array(
                    'label'    => 'Désactiver l\'affichage du popup',
                    'required' => false,
                    'label_attr' => array(
                        'class' => 'popupLabel'
                    ),
                    'attr' => array(
                        'class' => 'popup',
                    )
                )
            )
            ->add('imageMedia', TextType::class, array(
                'required' => false,
                'label' => 'Image',
                'label_attr' => array('class' => 'labelImageMedia'),
                'attr' => [
                    'class' => 'hidden pathImageMedia',
                ]
            ))
            ->add('Choisir', ButtonType::class, array(
                'attr' => array(
                    'class' => 'btn-open-modal gallery-images btn btn-primary',
                ),
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MediaPage::class,
            'attr' => ['class' => 'box-medias-item']

        ]);
    }
}
