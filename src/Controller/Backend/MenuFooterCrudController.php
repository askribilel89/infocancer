<?php

namespace App\Controller\Backend;

use App\Form\SubPageFooterType;
use App\Entity\MenuFooter;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Orm\EntityRepository;
use App\Repository\MenuFooterRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use Symfony\Component\HttpFoundation\JsonResponse;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class MenuFooterCrudController extends AbstractCrudController
{
    public function __construct(private MenuFooterRepository $menuFooterRepository, private EntityManagerInterface $entityManagerInterface,
        private EntityRepository $entityRepository
    )
    {
    }

    public static function getEntityFqcn(): string
    {
        return MenuFooter::class;
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $response  = $this->entityRepository->createQueryBuilder($searchDto, $entityDto, $fields, $filters);
        $response->orderBy('entity.position', 'ASC');
        return $response;
    } 
    

    public function configureAssets(Assets $assets): Assets
    {
        return $assets
            ->addCssFile('bundles/fmelfinder/css/theme.css')
            ->addCssFile('custom-bo/js/biblio/toastr/css/toastr.min.css')
            ->addJsFile('custom-bo/js/functions/callApi.js')
            ->addJsFile('custom-bo/js/biblio/toastr/js/toastr.min.js')
            ->addJsFile('custom-bo/js/biblio/Sortable.min.js')
            ->addJsFile(Asset::new('custom-bo/js/menuFooter/index-list.js')->onlyOnIndex())
            ->addJsFile('custom-bo/js/menuFooter/menuFooter.js');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->overrideTemplate('crud/index', 'bundles/EasyAdminBundle/crud/menuFooter/crud_index_custom.html.twig')
            ->setEntityLabelInPlural('Ajouter un menu')
            ->setEntityLabelInSingular('Ajouter un menu')
            ->setPageTitle("edit", "Modifier un menu");
    }


    public function configureFields(string $pageName): iterable
    {

        return [
            IdField::new('id')->onlyOnIndex(),
            AssociationField::new('page', 'Titre')->setColumns(12)->setRequired(true),
            CollectionField::new('subPages', 'Sous pages')
                ->addCssClass('subPages-box')
                ->setEntryType(SubPageFooterType::class)
                ->setFormTypeOption('prototype', true)
                ->setFormTypeOption('allow_add', true)
                ->setFormTypeOption('allow_delete', true)
                ->setFormTypeOption('delete_empty', true)
                ->setFormTypeOption('by_reference', false)
                ->setFormTypeOptions(['entry_options' => [
                    'attr' => ['class' => 'item-subPages-box']
                ]])
                ->setFormTypeOption('prototype_name', '__child_prot__')
                ->setColumns(12)
                ->onlyOnForms()->setRequired(true),

        ];
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof MenuFooter) {
            $this->prepareMenuFooterSubPageFooters($entityInstance);
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof MenuFooter) {
            $this->prepareMenuFooterSubPageFooters($entityInstance);
            $this->removeDeletedSubPageFooters($entityManager, $entityInstance);
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function prepareMenuFooterSubPageFooters(MenuFooter $menuFooter): void
    {
        foreach ($menuFooter->getSubPages() as $index => $subPage) {
            if (null === $subPage->getPosition()) {
                $subPage->setPosition($index);
            }
            $subPage->setMenuFooter($menuFooter);
        }
    }

    private function removeDeletedSubPageFooters(EntityManagerInterface $entityManager, MenuFooter $menuFooter): void
    {
        $existingMenuFooter = $this->menuFooterRepository->find($menuFooter->getId());
        if (!$existingMenuFooter) {
            return;
        }

        $keptIds = [];
        foreach ($menuFooter->getSubPages() as $subPage) {
            if ($subPage->getId()) {
                $keptIds[] = $subPage->getId();
            }
        }

        $hasRemoval = false;
        foreach ($existingMenuFooter->getSubPages() as $existingSubPageFooter) {
            if (!in_array($existingSubPageFooter->getId(), $keptIds, true)) {
                $entityManager->remove($existingSubPageFooter);
                $hasRemoval = true;
            }
        }

        if ($hasRemoval) {
            $entityManager->flush();
        }
    }

    #[Route('/admin_5AIC/api/setOrdre/pages', name: 'set_ordre_pages',  options: ['expose' => true])]

    public function setOrderMenu(Request $request): JsonResponse
    {
        try {
            $message = 'Aucun data';
            $status = false;
            $data = json_decode($request->getContent(), true);
            if ($data) {
                $this->updatePageParent($data);
                $message = 'Success';
                $status = true;
            }
            return $this->json(array('success' => $status, 'message' => $message));
        } catch (\Exception $e) {
            return $this->json(array('success' => false, 'message' => $e->getMessage()));
        }
    }


    private function updatePageParent($data) {

        foreach ($data as $value) {
            if (!isset($value['id'], $value['position'])) {
                continue;
            }

            $pageMf = $this->menuFooterRepository->find($value['id']);
            if ($pageMf) {
                $pageMf->setPosition($value['position']);
                $this->entityManagerInterface->persist($pageMf);
            }else{
                continue;
            }
        }
        $this->entityManagerInterface->flush();



    }

}
