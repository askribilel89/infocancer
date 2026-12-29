<?php

namespace App\Services;

use Exception;
use Symfony\Component\Mime\Address;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;

class MailService
{
    public function __construct(
        private MailerInterface $mailer,
        private EmailSubjectFormatter $emailSubjectFormatter,
        #[Autowire('%app.sender%')]
        private string $sender,
    ) {
    }

    public function sendMail(string $from, string $to, string $subject, string $template, ?array $data = [], ?string $action = null): void
    {
        $recipients = $this->parseRecipients($to);
        if ($recipients === []) {
            throw new Exception('Aucun destinataire valide pour l\'envoi du mail.');
        }

        try {
            $email = (new TemplatedEmail())
                ->from(new Address($this->sender))
                ->subject($this->emailSubjectFormatter->format($subject))
                ->htmlTemplate($template)
                ->context($data ?? []);

            foreach ($recipients as $recipient) {
                $email->addTo($recipient);
            }

            if ($from !== '' && $from !== 'NULL' && $from !== $this->sender) {
                $email->replyTo($from);
            }

            $this->mailer->send($email);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @return Address[]
     */
    private function parseRecipients(string $to): array
    {
        $addresses = [];
        foreach (preg_split('/[,;]/', $to) as $address) {
            $address = trim($address);
            if ($address !== '' && $address !== 'NULL') {
                $addresses[] = new Address($address);
            }
        }

        return $addresses;
    }
}
