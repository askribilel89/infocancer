<?php

namespace App\Controller\Backend;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormEvents;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use Symfony\Component\Form\FormBuilderInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Orm\EntityRepository;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Exception\ForbiddenActionException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[IsGranted('ROLE_ADMIN')]
class UserCrudController extends AbstractCrudController
{
    public function __construct(
        private UserPasswordHasherInterface $userPasswordHasher,
        private EntityRepository $entityRepository
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    /*     public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $response  = $this->entityRepository->createQueryBuilder($searchDto, $entityDto, $fields, $filters);
        $response->andWhere('entity.id !=' . $this->getUser()->getId())->orderBy('entity.id', 'DESC');
        return $response;
    } */

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInPlural('Administrateurs Backoffice')
            ->setEntityLabelInSingular('un administrateur Backoffice')
            ->setPageTitle("index", "Administrateurs Backoffice")
            ->setPaginatorPageSize(10);
    }

    public function configureActions(Actions $actions): Actions
    {
        $canDelete = function (?User $entity): bool {
            return null !== $entity && $entity->getId() !== $this->getUser()?->getId();
        };

        return $actions
            ->update(Crud::PAGE_INDEX, Action::DELETE, fn (Action $action) => $action->displayIf($canDelete))
            ->update(Crud::PAGE_DETAIL, Action::DELETE, fn (Action $action) => $action->displayIf($canDelete))
            ->update(Crud::PAGE_INDEX, Action::BATCH_DELETE, fn (Action $action) => $action->displayIf($canDelete));
    }

    public function deleteEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof User && $entityInstance->getId() === $this->getUser()?->getId()) {
            throw new ForbiddenActionException();
        }

        parent::deleteEntity($entityManager, $entityInstance);
    }

    public function configureFields(string $pageName): iterable
    {
        $roles = [
            'Administrateur' => "ROLE_ADMIN", 'Editeur' => "ROLE_EDITOR",
        ];
        return [
            FormField::addFieldset('Profil'),
            IdField::new('id')
                ->hideOnForm(),
            TextField::new('fullName', 'Nom Prénom')->onlyOnIndex(),
            TextField::new('firstName', 'Prénom')->hideOnIndex()->setColumns(4),
            TextField::new('lastName', 'Nom')->hideOnIndex()->setColumns(4),
            TextField::new('email')->setColumns(6),
            ChoiceField::new('roles', 'Rôles')
                ->setChoices($roles)
                ->allowMultipleChoices()
                ->autocomplete()
                ->renderAsBadges()
                ->setColumns(6),
            BooleanField::new('isActive', 'Statut')->setColumns(6),
            FormField::addFieldset('Sécurité')
                ->setHelp('Le mot de passe doit être de 6 caractères au minimum'),
            TextField::new('password', 'Mot de passe')
                ->setFormType(RepeatedType::class)
                ->setFormTypeOptions([
                    'type' => PasswordType::class,
                    'first_options' => [
                        'label' => 'Mot de passe',
                        'attr' => [
                            'minlength' => '6'
                        ]
                    ],
                    'second_options' => [
                        'label' => 'Répéter le mot de passe',
                        'attr' => [
                            'minlength' => '6'
                        ]
                    ],
                    'mapped' => false,
                    'attr' => ['class' => 'col-sm-6 col-lg-5 col-xxl-3',],
                ])
                ->setRequired($pageName === Crud::PAGE_NEW)
                ->onlyOnForms(),

            DateTimeField::new('dateCreate', 'Créer le')->onlyOnIndex(),

        ];
    }

    public function createNewFormBuilder(EntityDto $entityDto, KeyValueStore $formOptions, AdminContext $context): FormBuilderInterface
    {
        $formBuilder = parent::createNewFormBuilder($entityDto, $formOptions, $context);
        return $this->addPasswordEventListener($formBuilder);
    }

    public function createEditFormBuilder(EntityDto $entityDto, KeyValueStore $formOptions, AdminContext $context): FormBuilderInterface
    {
        $formBuilder = parent::createEditFormBuilder($entityDto, $formOptions, $context);
        return $this->addPasswordEventListener($formBuilder);
    }

    private function addPasswordEventListener(FormBuilderInterface $formBuilder): FormBuilderInterface
    {
        return $formBuilder->addEventListener(FormEvents::POST_SUBMIT, $this->hashPassword());
    }


    private function hashPassword()
    {
        return function ($event) {
            $form = $event->getForm();
            if (!$form->isValid()) {
                return;
            }
            $password = $form->get('password')->getData();
            if ($password === null) {
                return;
            }
            $hash = $this->userPasswordHasher->hashPassword($form->getData(), $password);
            $form->getData()->setPassword($hash);
        };
    }
}
