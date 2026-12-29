<?php

namespace App\Form;

use App\Entity\Page;
use App\Entity\SubPageFooter;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType as TypeTextType;
use Doctrine\ORM\EntityRepository;



class SubPageFooterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('id', HiddenType::class, [
                'required' => false,
            ])
            ->add('position', HiddenType::class, array(
                'label' => 'Ordre',
                'required' => false,
                'attr' => array(
                    'class' => 'postion-sub-pages',
                    'empty_data' => '9999',
                )
            ))
            ->add('page', EntityType::class, [
                'class' => Page::class,
                'required' => true,
                'choice_label' =>
                function (Page $menu) {
                    return sprintf('%d - %s', $menu->getId(), $menu->getLibelle());
                },
                'label' => 'Titre',
                'placeholder' => 'Choisissez une page',
                'attr' => array(
                    'class' => 'form-control nameSubPageFooters  js-example-basic-single ',
                    'autocomplete' => 'on',
                    'data-prefix_page' => $_ENV['SITE_URL']
                ),
                'help' => '   ',
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('m')
                    //->where('m.parentId != 0')
                    ->andwhere('m.online = true')
                    ->orderBy('m.libelle', 'ASC');
                },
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
                    'class' => 'form-control firstSlug-subPage  firstSlug hidden', //hidden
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
                    'class' => 'form-control secondSlug-subPage secondSlug hidden', //hidden
                ),
            ]);;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SubPageFooter::class,
            'attr' => ['class' => 'box-sub-pages-item']

        ]);
    }
}
