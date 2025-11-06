<?php

namespace App\Command;

use App\Entity\Emprunt;
use App\Service\EmailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:send-rappel-retour',
    description: 'Envoie des rappels de retour pour les livres à rendre dans 3 jours'
)]
class SendRappelRetourCommand extends Command
{
    private $entityManager;
    private $emailService;

    public function __construct(EntityManagerInterface $entityManager, EmailService $emailService)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->emailService = $emailService;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $dateRappel = new \DateTime('+3 days');
        
        $emprunts = $this->entityManager->getRepository(Emprunt::class)
            ->createQueryBuilder('e')
            ->where('e.date_retour IS NULL')
            ->andWhere('DATE_ADD(e.date_emprunt, 11, \'DAY\') = :dateRappel')
            ->setParameter('dateRappel', $dateRappel->format('Y-m-d'))
            ->getQuery()
            ->getResult();

        foreach ($emprunts as $emprunt) {
            $this->emailService->sendRappelRetour($emprunt);
            $output->writeln(sprintf('Rappel envoyé pour le livre "%s"', $emprunt->getLivre()->getTitre()));
        }

        return Command::SUCCESS;
    }
} 