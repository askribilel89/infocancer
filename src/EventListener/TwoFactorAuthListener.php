<?php

namespace App\EventListener;

use App\Entity\User;
use App\Services\EmailSubjectFormatter;
use Doctrine\ORM\EntityManagerInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Event\TwoFactorAuthenticationEvent;
use Scheb\TwoFactorBundle\Security\TwoFactor\Event\TwoFactorAuthenticationEvents;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\SecurityRequestAttributes;

class TwoFactorAuthListener implements EventSubscriberInterface
{
    private const SESSION_REDIRECT_LOGIN = '2fa_account_blocked_redirect';

    public function __construct(
        private Security $security,
        private EntityManagerInterface $entityManager,
        private RequestStack $requestStack,
        private MailerInterface $mailer,
        private EmailSubjectFormatter $emailSubjectFormatter,
        private string $senderEmail,
        private string $mailReceiptBlock,
        private TokenStorageInterface $tokenStorage,
        private UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            TwoFactorAuthenticationEvents::FAILURE => 'onAuthenticationFailure',
            TwoFactorAuthenticationEvents::SUCCESS => 'onAuthenticationSuccess',
            KernelEvents::RESPONSE => ['onKernelResponse', -10],
        ];
    }

    public function onAuthenticationFailure(TwoFactorAuthenticationEvent $event): void
    {
        $session = $this->requestStack->getSession();
        $failedAttempts = $session->get('2fa_failed_attempts', 0);

        $failedAttempts++;
        $session->set('2fa_failed_attempts', $failedAttempts);
        $user = $this->security->getUser();

        if ($failedAttempts >= 3 && $user instanceof User) {
            $this->sendMailToAdmins($user);

            $user->setIsActive(false);
            $this->entityManager->flush();

            $session->getFlashBag()->add('danger', 'Votre compte est désactivé. Veuillez contacter l\'administrateur.');
            $session->set(self::SESSION_REDIRECT_LOGIN, true);
            $session->remove('2fa_failed_attempts');
            $session->remove('2fa_resend_count');

            $this->tokenStorage->setToken(null);
        }
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $session = $request->getSession();
        if (!$session->isStarted() || !$session->remove(self::SESSION_REDIRECT_LOGIN)) {
            return;
        }

        // Évite d'afficher « Identifiant ou mot de passe erroné(s) » sur le login
        // après un blocage suite à 3 codes 2FA incorrects.
        $session->remove(SecurityRequestAttributes::AUTHENTICATION_ERROR);
        $request->attributes->remove(SecurityRequestAttributes::AUTHENTICATION_ERROR);

        $event->setResponse(new RedirectResponse(
            $this->urlGenerator->generate('security.login')
        ));
    }

    public function onAuthenticationSuccess(TwoFactorAuthenticationEvent $event): void
    {
        $session = $this->requestStack->getSession();
        $session->remove('2fa_failed_attempts');
        $session->remove('2fa_resend_count');

        $user = $this->security->getUser();
        if ($user instanceof User) {
            $user->setLastActive(new \DateTime());
            $this->entityManager->flush();
        }
    }

    private function sendMailToAdmins(User $blockedUser): void
    {
        try {
            $userName = trim(sprintf('%s %s', $blockedUser->getFirstName() ?? '', $blockedUser->getLastName() ?? ''));

            $email = (new TemplatedEmail())
                ->from(new Address($this->senderEmail, 'INFOCANCER'))
                ->to($this->mailReceiptBlock)
                ->subject($this->emailSubjectFormatter->format('Alerte sécurité — Compte administrateur bloqué'))
                ->htmlTemplate('Admin/Auth/two_factor/email_blocked_admin.html.twig')
                ->context([
                    'userEmail' => $blockedUser->getEmail(),
                    'userName' => $userName !== '' ? $userName : null,
                ]);

            $this->mailer->send($email);
        } catch (\Exception) {
        }
    }
}
