<?php

namespace App\Form;

use App\Form\MetasPageType;
use App\Form\BannerTypeOtherPage;
use EasyCorp\Bundle\EasyAdminBundle\Field\FieldTrait;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use Symfony\Contracts\Translation\TranslatableInterface;

class FormEmbdedField implements FieldInterface
{
    use FieldTrait;

    public static function new(string $propertyName, TranslatableInterface|string|bool|null $label = null): self
    {
        $formType = MetasPageType::class;
      
        return (new self())
            ->setProperty($propertyName)
            ->setLabel(false)
            ->setRequired(true)
            ->setFormType($formType);
    }
}
