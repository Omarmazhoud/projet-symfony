<?php

namespace App\Service;

use App\Entity\Emprunt;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Psr\Log\LoggerInterface;

class EmailService
{
    private $mailer;
    private $fromEmail;
    private $logger;

    public function __construct(MailerInterface $mailer, LoggerInterface $logger, string $fromEmail = 'aminebelkhiria9@gmail.com')
    {
        $this->mailer = $mailer;
        $this->fromEmail = $fromEmail;
        $this->logger = $logger;
    }

    public function sendEmpruntConfirmation(Emprunt $emprunt): void
    {
        try {
            $this->logger->info('Tentative d\'envoi d\'email de confirmation pour l\'emprunt #' . $emprunt->getId());
            
            $email = (new TemplatedEmail())
                ->from($this->fromEmail)
                ->to($emprunt->getUtilisateur()->getEmail())
                ->subject('Confirmation d\'emprunt')
                ->htmlTemplate('emails/emprunt_confirmation.html.twig')
                ->context([
                    'emprunt' => $emprunt,
                    'dateRetourPrevue' => (clone $emprunt->getDate_emprunt())->modify('+14 days'),
                ]);

            $this->mailer->send($email);
            $this->logger->info('Email de confirmation envoyé avec succès à ' . $emprunt->getUtilisateur()->getEmail());
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de l\'envoi de l\'email de confirmation: ' . $e->getMessage());
            throw $e;
        }
    }

    public function sendRappelRetour(Emprunt $emprunt): void
    {
        try {
            $this->logger->info('Tentative d\'envoi d\'email de rappel pour l\'emprunt #' . $emprunt->getId());
            
            $email = (new TemplatedEmail())
                ->from($this->fromEmail)
                ->to($emprunt->getUtilisateur()->getEmail())
                ->subject('Rappel de Retour de Livre')
                ->htmlTemplate('emails/rappel_retour.html.twig')
                ->context([
                    'emprunt' => $emprunt,
                    'dateRetourPrevue' => (clone $emprunt->getDate_emprunt())->modify('+14 days'),
                ]);

            $this->mailer->send($email);
            $this->logger->info('Email de rappel envoyé avec succès à ' . $emprunt->getUtilisateur()->getEmail());
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de l\'envoi de l\'email de rappel: ' . $e->getMessage());
            throw $e;
        }
    }
} 