<?php
namespace App\Form;

use App\Entity\ElementsBlocFaq;
use App\Entity\FaqItem;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\AbstractType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class BlocFaqType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('question', TextType::class, array(
                'label' => 'Question',
                'required' => true,
                'attr' => array(
                    'class' => 'form-control titleQuestion required-faq',
                )
            ))
            ->add('answer', CKEditorType::class, array(
                'label' => 'Réponse',
                'label_attr' => array('class' => 'mce-tinymce'),
                'required' => true,
                'attr' => array(
                    'class' => 'tinymce',
                    'data-theme' => 'moderne'
                )
            ))
            ->add('position', HiddenType::class, array(
                'label' => 'Ordre',
                'attr' => array(
                    'class' => 'postion-faq',
                    'empty_data' => '9999',
                )
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ElementsBlocFaq::class,
        ]);
    }
}
