<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class RegistrationController extends AbstractController
{
    #[Route('/api/register', name: 'app_register', methods: ['POST'])]
    public function register(Request $request,
                             UserPasswordHasherInterface $userPasswordHasher,
                             Security $security,
                             EntityManagerInterface $entityManager,
                            SerializerInterface $serializer,
                            UserRepository $userRepository,
    ): Response
    {
        $user = $serializer->deserialize($request->getContent(), User::class, 'json');



        // encode the plain password
        $user->setPassword($userPasswordHasher->hashPassword($user, $user->getPassword()));

        $emailAlreadyUse = $userRepository->findOneBy(['email' => $user->getEmail()]);

        if($emailAlreadyUse){
            return $this->json(["message" => "Email already used"], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $user->setRoles(['ROLE_USER']);

        $entityManager->persist($user);
        $entityManager->flush();

        // do anything else you need here, like send an email

        return $this->json($user, Response::HTTP_CREATED, [], ['groups' => ['registration']]);
    }
}
