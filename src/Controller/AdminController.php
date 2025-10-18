<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/api/make-admin', name: 'make_admin', methods: ['POST'])]
    public function makeAdmin(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'Utilisateur non connecté'], 401);
        }

        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return $this->json(['message' => 'Vous êtes déjà admin !']);
        }

        $roles = $user->getRoles();
        $roles[] = 'ROLE_ADMIN';
        $user->setRoles($roles);
        $em->flush();

        return $this->json(['message' => 'Vous êtes maintenant admin ']);
    }
}
