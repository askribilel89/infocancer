<?php

namespace App\Services;

use DateTimeZone;
use App\Repository\HomeRepository;
use DateTime;

class HomeService
{

    const MONTH_NAMES = array(
        'January'   => 'janvier',
        'February'  => 'février',
        'March'     => 'mars',
        'April'     => 'avril',
        'May'       => 'mai',
        'June'      => 'juin',
        'July'      => 'juillet',
        'August'    => 'août',
        'September' => 'septembre',
        'October'   => 'octobre',
        'November'  => 'novembre',
        'December'  => 'décembre',
    );

    public function __construct(private HomeRepository $homeRepository, private MenuService $menuService)
    {
    }

    public function getInfoHome()
    {
        $infos =  $this->homeRepository->find(1);
        return [
            'id' => $infos->getId() ?? null,
            'metaTitle' => $infos->getMetaTitle() ?? null,
            'metaDescription' => $infos->getMetaDescription() ?? null,
            'imageSeo' => $infos->getImageSeo() ?? null,
            'title' => $infos->getTitle() ?? null,
            'bannerPhoto' => $infos->getBannerPhoto() ?? null,
        ];
    }

    public function formterLastUpdate($originalDateTime)
    {
        if (!$originalDateTime) {
            return null;
        }
        $timezone = new DateTimeZone('Europe/Berlin');
        $originalDateTime->setTimezone($timezone);
        $formattedDate = $originalDateTime->format('j F Y');
        $formattedDate = strtr($formattedDate, self::MONTH_NAMES);
        return  "Le " . $formattedDate;
    }

}
