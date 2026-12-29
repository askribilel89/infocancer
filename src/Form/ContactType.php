<?php

namespace App\Form;

use App\Entity\ConfigContact;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $localisations = $options['localisations'];

        $builder
            ->add('type', EntityType::class, [
                'class' => ConfigContact::class,
                'choice_label' => 'title',
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('cc')
                        ->where('cc.status = true')
                        ->orderBy('cc.id', 'ASC');
                },
            ])
            ->add('Localisation', ChoiceType::class, [
                'choices' =>
                $localisations,
                'placeholder' => '----Choisir une localisation----',
                'required' => false,
            ])
            ->add('centerName', TextType::class, [
                'label' => 'Ville du centre hospitalier*',
                'required' => false,
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'required' => false,
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'required' => false,
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse',
                'required' => false,
            ])
            ->add('codePostal', TextType::class, [
                'label' => 'Code postal',
                'required' => false,
            ])
            ->add('ville', TextType::class, [
                'label' => 'Ville',
                'required' => false,
            ])
            ->add('pays', TextType::class, [
                'label' => 'Pays',
                'required' => false,
            ])
            ->add('telephone', TextType::class, [
                'label' => 'Téléphone',
                'required' => false,
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mail',
                'required' => false,
            ])

            ->add('message', TextareaType::class, [
                'label' => 'Votre message',
                'required' => false,
            ])
            ->add('questions', TextareaType::class, [
                'label' => 'Votre questions',
                'required' => false,
            ])
            ->add('propositions', TextareaType::class, [
                'label' => 'Votre propositions',
                'required' => false,

            ])
            /*          ->add('newsletter', CheckboxType::class, [
                'label' => '',
                'required' => false,
            ]) */
            ->add('captcha', Recaptcha3Type::class, [
                'constraints' => new Recaptcha3(),
                'action_name' => 'send_message',
                'locale' => 'fr',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
            'localisations' => true,
        ]);
    }
}
