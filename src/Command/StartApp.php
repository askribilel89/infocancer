<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:insert-user',
    description: 'Insert a new user',
    help: 'This command allows you to insert a new user into the application.',
)]
class StartApp extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordEncoder,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $user = new User();
        $hashedPassword = $this->passwordEncoder->hashPassword(
            $user,
            'lmw456'
        );
        $user->setFirstName('admin');
        $user->setLastName('infocancer');
        $user->setEmail('contact@lightmyweb.fr');
        $user->setUsername('adminInfocancer');
        $user->setPassword($hashedPassword);
        $user->setRoles(['ROLE_SUPER_ADMIN']);
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $output->writeln('User inserted successfully!');

        return Command::SUCCESS;
    }
}
