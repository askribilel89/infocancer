<?php

namespace App\EventSubscribe;

use App\Entity\Cms;
use App\Entity\Home;
use App\Entity\Redirection;
use App\Entity\User;
use App\Entity\History;
use App\Entity\Page;
use App\Entity\Glossary;
use App\Entity\Settings;
use App\Entity\ConfigContact;
use App\Entity\RedirectionAuto;
use App\Helpers\CurrentUserHelper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityDeletedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityDeletedEvent;

class HistorySubscribe implements EventSubscriberInterface
{
    public function __construct(
        private CurrentUserHelper $currentUserHelper,
        private EntityManagerInterface $em,
        private TranslatorInterface $tranlator
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            AfterEntityPersistedEvent::class => ['saveHistoryOnCreate', 1],
            AfterEntityUpdatedEvent::class => ['saveHistoryOnUpdate', 2],
            BeforeEntityDeletedEvent::class => ['saveHistoryOnDelete', 3],
        ];
    }

    public function saveHistoryOnCreate(AfterEntityPersistedEvent $event)
    {
        $entity = $event->getEntityInstance();
        $currentUser = $this->currentUserHelper->getCurrentUser();
        if (
            !$entity instanceof Page
            && !$entity instanceof Cms
            && !$entity instanceof Glossary
            && !$entity instanceof ConfigContact
            && !$entity instanceof Redirection
            && !$entity instanceof RedirectionAuto
        ) {
            return;
        }

        if ($entity instanceof Redirection) {
            $action = $this->tranlator->trans('action.add.redirection') . ' ' . $entity->getId();
            $category = 'Redirection 301';
        }

        if ($entity instanceof RedirectionAuto) {
            $action = $this->tranlator->trans('action.add.redirection.auto') . ' ' . $entity->getId();
            $category = 'Redirection auto 301';
        }

        if ($entity instanceof Cms) {
            $action = $this->tranlator->trans('action.add.cms') . ' ' . $entity->getId();
            $category = 'Cms';
        }

        if ($entity instanceof ConfigContact) {
            $action = $this->tranlator->trans('action.add.ConfigContact') . ' ' . $entity->getId();
            $category = 'Sujets';
        }


        if ($entity instanceof Glossary) {
            $action = $this->tranlator->trans('action.add.Glossary') . ' ' . $entity->getId();
            $category = 'Glossaire';
        }

        if ($entity instanceof Page) {
            $action = $this->tranlator->trans('action.add.Page') . ' ' . $entity->getId();
            $category = 'Page';
        }

        if ($entity instanceof User) {
            $action = $this->tranlator->trans('action.add.user') . ' ' . $entity->getId();
            $category = 'User';
        }


        self::saveHistory($currentUser, $action, $category);
    }

    public function saveHistoryOnUpdate(AfterEntityUpdatedEvent $event)
    {
        $entity = $event->getEntityInstance();
        $currentUser = $this->currentUserHelper->getCurrentUser();
        $currentUser = $this->currentUserHelper->getCurrentUser();
        if (
            !$entity instanceof Page
            && !$entity instanceof Home
            && !$entity instanceof Cms
            && !$entity instanceof Glossary
            && !$entity instanceof Settings
            && !$entity instanceof ConfigContact
            && !$entity instanceof Redirection
            && !$entity instanceof RedirectionAuto
        ) {
            return;
        }

        if ($entity instanceof Redirection) {
            $action = $this->tranlator->trans('action.edit.redirection') . ' ' . $entity->getId();
            $category = 'Redirection 301';
        }
        if ($entity instanceof RedirectionAuto) {
            $action = $this->tranlator->trans('action.edit.redirection.auto') . ' ' . $entity->getId();
            $category = 'Redirection auto 301';
        }
        if ($entity instanceof Cms) {
            $action = $this->tranlator->trans('action.edit.cms') . ' ' . $entity->getId();
            $category = 'Cms';
        }

        if ($entity instanceof Home) {
            $action = $this->tranlator->trans('action.edit.home');
            $category = 'Home';
        }

        if ($entity instanceof Settings) {
            $action = $this->tranlator->trans('action.edit.Settings');
            $category = 'Général';
        }

        if ($entity instanceof ConfigContact) {
            $action = $this->tranlator->trans('action.edit.ConfigContact') . ' ' . $entity->getId();
            $category = 'Sujets';
        }

        if ($entity instanceof Glossary) {
            $action = $this->tranlator->trans('action.edit.Glossary') . ' ' . $entity->getId();
            $category = 'Glossaire';
        }

        if ($entity instanceof Page) {
            $action = $this->tranlator->trans('action.edit.Page') . ' ' . $entity->getId();
            $category = 'Page';
        }

        if ($entity instanceof User) {
            $action = $this->tranlator->trans('action.edit.user') . ' ' . $entity->getId();
            $category = 'User';
        }



        self::saveHistory($currentUser, $action, $category);
    }

    public function saveHistoryOnDelete(BeforeEntityDeletedEvent $event)
    {

        $entity = $event->getEntityInstance();
        $currentUser = $this->currentUserHelper->getCurrentUser();
        if (
            !$entity instanceof Page
            && !$entity instanceof Cms
            && !$entity instanceof Glossary
            && !$entity instanceof ConfigContact
            && !$entity instanceof Redirection
            && !$entity instanceof RedirectionAuto
        ) {
            return;
        }

        if ($entity instanceof Redirection) {
            $action = $this->tranlator->trans('action.delete.redirection') . ' ' . $entity->getId();
            $category = 'Redirection 301';
        }
        if ($entity instanceof RedirectionAuto) {
            $action = $this->tranlator->trans('action.delete.redirection.auto') . ' ' . $entity->getId();
            $category = 'Redirection auto 301';
        }

        if ($entity instanceof Cms) {
            $action = $this->tranlator->trans('action.delete.cms') . ' ' . $entity->getId();
            $category = 'Cms';
        }

        if ($entity instanceof ConfigContact) {
            $action = $this->tranlator->trans('action.delete.ConfigContact') . ' ' . $entity->getId();
            $category = 'Sujets';
        }


        if ($entity instanceof Glossary) {
            $action = $this->tranlator->trans('action.delete.Glossary') . ' ' . $entity->getId();
            $category = 'Glossaire';
        }

        if ($entity instanceof Page) {
            $action = $this->tranlator->trans('action.delete.Page') . ' ' . $entity->getId();
            $category = 'Page';
        }

        if ($entity instanceof User) {
            $action = $this->tranlator->trans('action.delete.user') . ' ' . $entity->getId();
            $category = 'User';
        }


        self::saveHistory($currentUser, $action, $category);
    }


    public function saveHistory(User $actionBy, string $action, string $category): void
    {
        try {
            $this->em->getConnection()->beginTransaction();
            $history = new History();
            $history->setActionBy($actionBy);
            $history->setCategory($category);
            $history->setAction($action);
            $this->em->persist($history);
            $this->em->flush();
            $this->em->getConnection()->commit();
        } catch (\Exception $e) {
            $this->em->getConnection()->rollback();
            throw $e;
        }
    }
}
