<?php

namespace App\Security\TwoFactor;

use App\Services\EmailSubjectFormatter;
use Scheb\TwoFactorBundle\Mailer\AuthCodeMailerInterface;
use Scheb\TwoFactorBundle\Model\Email\TwoFactorInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

class AuthCodeMailer implements AuthCodeMailerInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly EmailSubjectFormatter $emailSubjectFormatter,
        private string $senderEmail,
    ) {
    }

    public function sendAuthCode(TwoFactorInterface $user): void
    {
        $authCode = $user->getEmailAuthCode();
        if (null === $authCode) {
            return;
        }

        $email = (new TemplatedEmail())
            ->from(new Address($this->senderEmail, 'INFOCANCER'))
            ->to($user->getEmailAuthRecipient())
            ->subject($this->emailSubjectFormatter->format('Votre code de vérification INFOCANCER'))
            ->htmlTemplate('Admin/Auth/two_factor/email_code.html.twig')
            ->context([
                'authCode' => $authCode,
            ]);

        $this->mailer->send($email);
    }
}
