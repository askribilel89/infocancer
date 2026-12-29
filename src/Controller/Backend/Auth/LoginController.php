<?php

namespace App\Controller\Backend\Auth;

use App\Form\ResetPasswordRequestFormType;
use Scheb\TwoFactorBundle\Model\Email\TwoFactorInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Email\Generator\CodeGeneratorInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class LoginController extends AbstractController
{
    #[Route('/login_5AIC', name: 'security.login', methods: ['GET', 'POST'])]
    public function login(AuthenticationUtils $authenticationUtils, Security $security, TokenStorageInterface $tokenStorage): Response
    {
        $form = $this->createForm(ResetPasswordRequestFormType::class);
        $error = $authenticationUtils->getLastAuthenticationError();
        if ($tokenStorage->getToken() && $tokenStorage->getToken()->getUser() &&  $tokenStorage->getToken()->getUser()->isIsActive()) {
            return $this->redirectToRoute('admin');
        }
        return $this->render('Admin/Auth/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $error,
            'requestForm' => $form->createView()
        ]);
    }

    /**
     * This controller allow us to logout
     *
     * @return void
     */
    #[Route('/logout_5AIC', name: 'security.logout')]
    public function logout()
    {
    }

    #[Route(path: '2fa/resend/2fa-code', name: 'resend_2fa_code')]
    public function resendTwoFactorCode(CodeGeneratorInterface $codeGenerator, RequestStack $requestStack): RedirectResponse
    {
        $user = $this->getUser();

        if (!$user || !$user instanceof TwoFactorInterface) {
            throw $this->createAccessDeniedException('Vous n\'avez pas la permission d\'effectuer cette action.');
        }

        $session = $requestStack->getSession();
        $resendCount = $session->get('2fa_resend_count', 0);

        if ($resendCount < 2) {
            $session->set('2fa_resend_count', $resendCount + 1);
            $codeGenerator->generateAndSend($user);
        }

        return $this->redirectToRoute('2fa_login');
    }
}
