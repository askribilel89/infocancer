<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class EmailSubjectFormatter
{
    public function __construct(
        #[Autowire('%kernel.environment%')]
        private string $appEnv = 'prod',
    ) {
    }

    public function format(string $subject): string
    {
        if ($this->appEnv === 'dev') {
            return '(Préprod) ' . $subject;
        }

        return $subject;
    }
}
