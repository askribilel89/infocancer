<?php

namespace App\Services;

use Exception;
use App\Entity\ConfigContact;
use App\Repository\ConfigContactRepository;
use Symfony\Contracts\Translation\TranslatorInterface;

class ContactService
{
    public function __construct(
        private ConfigContactRepository $configContactRepository,
        private TranslatorInterface $translatorInterface,
        private MailService $mailService,
    ) {
    }

    public function getConfigContact($value): ?ConfigContact
    {
        return $this->configContactRepository->findById($value);
    }

    public function sendContactMessage(array $data): void
    {
        try {
            $dataContact = $this->traitData($data);
            $configContact = $this->getConfigContact($dataContact['contact[type]']);
            if (!$configContact) {
                throw new Exception($this->translatorInterface->trans('config_contact_not_found'));
            }
            $this->sendMessage(
                $configContact->getEmails(),
                $dataContact,
                $configContact->getTitle()
            );
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    private function traitData(array $data): array
    {
        $res = [];
        foreach ($data as $inputs) {
            if ($inputs['value'] === '' || $inputs['value'] === '0') {
                $res[$inputs['name']] = 'NULL';
            } else {
                $res[$inputs['name']] = $inputs['value'];
            }
        }

        return $res;
    }

    private function sendMessage(string $to, array $dataContact, string $sujet): void
    {
        $subject = '[' . $sujet . '] ' . $this->translatorInterface->trans('subject_mail_contact');
        $template = 'Mailing/contact.html.twig';
        $from = $dataContact['contact[email]'] ?? '';

        $parms = [
            'type' => $sujet,
            'lastName' => $dataContact['contact[nom]'] ?? null,
            'firstName' => $dataContact['contact[prenom]'] ?? null,
            'emailTO' => $dataContact['contact[email]'] ?? null,
            'adresse' => $dataContact['contact[adresse]'] ?? null,
            'codePostal' => $dataContact['contact[codePostal]'] ?? null,
            'ville' => $dataContact['contact[ville]'] ?? null,
            'pays' => $dataContact['contact[pays]'] ?? null,
            'phone' => $dataContact['contact[telephone]'] ?? null,
            'centerName' => $dataContact['contact[centerName]'] ?? null,
            'localisation' => $dataContact['contact[Localisation]'] ?? null,
            'message' => $dataContact['contact[message]'] ?? null,
            'questions' => $dataContact['contact[questions]'] ?? null,
            'proposition' => $dataContact['contact[propositions]'] ?? null,
            'adresseComplete' => $this->buildAdresseComplete($dataContact),
        ];

        try {
            $this->mailService->sendMail($from, $to, $subject, $template, $parms);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    private function buildAdresseComplete(array $dataContact): ?string
    {
        $parts = array_filter([
            'adresse' => $dataContact['contact[adresse]'] ?? '',
            'ville' => $dataContact['contact[ville]'] ?? '',
            'cp' => $dataContact['contact[codePostal]'] ?? '',
            'pays' => $dataContact['contact[pays]'] ?? '',
        ], static fn ($value) => $value !== '' && $value !== 'NULL');

        return $parts !== [] ? implode(' - ', array_values($parts)) : null;
    }
}
