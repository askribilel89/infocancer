<?php
namespace App\Form;

use App\Entity\FaqItem;
use Symfony\Component\Form\AbstractType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class FaqItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('question', TextareaType::class, [
                'label' => 'Question',
                'attr' => array(
                    'class' => 'form-control titleQuestion',
                )
            ])
            ->add('answer', CKEditorType::class, array(
                'label' => 'Contenu',
                'label_attr' => array('class' => 'mce-tinymce'),
                'required' => false,
                'attr' => array(
                    'class' => 'tinymce',
                    'data-theme' => 'moderne'
                )
            ))
            ->add('position', HiddenType::class, array(
                'label' => 'Ordre',
                'attr' => array(
                    'class' => 'postion-paragraphe',
                    'empty_data' => '9999',
                )
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FaqItem::class,
        ]);
    }
}
