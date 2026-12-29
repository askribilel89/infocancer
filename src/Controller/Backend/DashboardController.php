<?php



namespace App\Controller\Backend;



use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;

use EasyCorp\Bundle\EasyAdminBundle\Config\Action;

use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;

use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;

use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;

use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\Security\Http\Attribute\IsGranted;



#[AdminDashboard(routePath: '/admin_5AIC', routeName: 'admin')]

#[IsGranted('ROLE_USER')]

class DashboardController extends AbstractDashboardController
{

    private $versioning;

    public function __construct(

    ) {



        $this->versioning = $_ENV['VERSIONING'] ?? '0.0.0';

    }



    public function index(): Response
    {

        return $this->render('Admin/dashboard.html.twig');

    }



    public function configureAssets(): Assets
    {

        $version = '?v=' . $this->versioning;

        return parent::configureAssets()

            ->addJsFile('custom-bo/js/jquery.js' . $version)

            ->addJsFile('custom-bo/js/jquery-ui.min.js' . $version)

            ->addJsFile('custom-bo/js/bo-main.js' . $version)

            ->addCssFile('custom-bo/css/style-lmw.css' . $version)

            ->addCssFile('custom-bo/js/biblio/sweetAlert/css/sweetalert2.min.css' . $version)

            ->addJsFile('custom-bo/js/biblio/sweetAlert/js/sweetalert2.all.min.js' . $version)

            ->addJsFile('bundles/fosckeditor/ckeditor.js' . $version);

    }



    public function configureDashboard(): Dashboard
    {
        $img = "<img src='" . $_ENV['SITE_URL'] . "/custom-bo/logo.png". "' alt='Logo'>";
        return Dashboard::new()

            ->setFaviconPath('custom-bo/favicon-infocancer.svg')

            ->setTitle($img)

            ->setTranslationDomain('fr')

            // ->disableDarkMode()

            ->renderContentMaximized();

    }



    public function configureMenuItems(): iterable
    {

        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');

        /*         yield MenuItem::section('Menu', 'fa-solid fa-bars');

         */

        yield MenuItem::linkToRoute('Menu principal', 'fa fa-bars', 'index_menu');

        yield MenuItem::section('Pages', 'fa-solid fa-file');

        yield MenuItem::linkTo(PageCrudController::class, 'Créer une page', 'fa-solid fa-plus')->setAction(Action::NEW);

        yield MenuItem::linkTo(PageCrudController::class, 'Liste des pages', 'fa-solid fa-bars')->setAction(Action::INDEX)->setQueryParameter('mode', 'index');

        yield MenuItem::linkTo(PageCrudController::class, 'Pages portail', 'fa-solid fa-bars')->setAction(Action::INDEX)->setQueryParameter('mode', 'portail');

        yield MenuItem::linkTo(HomeCrudController::class, 'Accueil', 'fa-solid fa-dashboard')->setAction(Action::EDIT)->setEntityId(1);

        yield MenuItem::linkTo(CmsCrudController::class, 'Cms', 'fa-solid fa-list');

        yield MenuItem::linkTo(GlossaryCrudController::class, 'Glossaire', 'fa-solid fa-list');



        /* yield MenuItem::linkTo(PageCrudController::class, 'Liens pour vous aider', 'fa-solid fa-list')->setAction(Action::INDEX)->setQueryParameter('type', 'liens');

         */



        yield MenuItem::section('FAQ Management');

        yield MenuItem::linkTo(FAQCrudController::class, 'FAQs', 'fas fa-question-circle');

        yield MenuItem::linkTo(FAQConfigPromptCrudController::class, 'Instructions', 'fa fa-edit')->setAction(Action::EDIT)->setEntityId(1);

        yield MenuItem::linkToRoute('Générer les  FAQ', 'fa fa-robot', 'admin_faq_generate');



        yield MenuItem::section('Résumé Management');

        yield MenuItem::linkTo(SummaryConfigPromptCrudController::class, 'Instructions', 'fa fa-edit')->setAction(Action::EDIT)->setEntityId(1);



        yield MenuItem::section('Contact', 'fas fa-message');

        yield MenuItem::linkTo(ConfigContactCrudController::class, 'Sujets ', 'fa-solid fa-cog');

        yield MenuItem::section('Configuration', 'fas fa-cog');

        yield MenuItem::linkToRoute('Bibliothèque', 'fa-solid fa-images', 'biblio_elfinder');

        yield MenuItem::linkTo(SettingsCrudController::class, 'Général', 'fa-solid fa-desktop')->setAction(Action::EDIT)->setEntityId(1);

        yield MenuItem::linkTo(MenuFooterCrudController::class, 'Menu Footer', 'fa-solid fa-desktop');

        yield MenuItem::linkTo(UserCrudController::class, 'Administrateurs', 'fa-solid fa-user');

        yield MenuItem::linkTo(HistoryCrudController::class, 'Journal des modifications', 'fa fa-history');

        yield MenuItem::linkTo(RedirectionCrudController::class, 'Redirections 301 (htaccess)', 'fa fa-external-link');

        yield MenuItem::linkTo(RedirectionAutoCrudController::class, 'Info Redirections ajoutées', 'fa fa-external-link');



    }

}

