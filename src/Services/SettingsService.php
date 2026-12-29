<?php

namespace App\Services;

use App\Repository\SettingsRepository;

class SettingsService
{
    public function __construct(private SettingsRepository $settingsRepository)
    {
    }

    public function getSettings()
    {
        return $this->settingsRepository->getAllSettings();
    }
}
