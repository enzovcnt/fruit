<?php

namespace App\Controller;

use App\Entity\Vegetable;
use App\Repository\CategoryRepository;
use App\Repository\VegetableRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

final class VegetableController extends AbstractController
{
    #[Route('/api/vegetables', name: 'app_vegetables', methods: ['GET'])]
    public function index(VegetableRepository $vegetableRepository): Response
    {
        if (!$this->isGranted('ROLE_PREMIUM')) {
            return $this->json([
                'error' => 'Accès refusé : vous n’avez pas le rôle nécessaire.'
            ], Response::HTTP_FORBIDDEN);
        }

        $vegetables = $vegetableRepository->findAll();


        return $this->json($vegetables, Response::HTTP_OK, [], ['groups' => ['premium']]);
    }

    #[Route('/api/vegetable/{id}', name: 'app_vegetable_show', methods: ['GET'])]
    #[IsGranted('ROLE_PREMIUM')]
    public function show(?Vegetable $vegetable): Response
    {
        if (!$this->isGranted('ROLE_PREMIUM')) {
            return $this->json([
                'error' => 'Accès refusé : vous n’avez pas le rôle nécessaire.'
            ], Response::HTTP_FORBIDDEN);
        }
        if (!$vegetable)
        {
            return $this->json(['error' => 'Vegetable not found'], Response::HTTP_NOT_FOUND);
        }
        return $this->json($vegetable, Response::HTTP_OK, [], ['groups' => ['premium']]);
    }

    #[Route(path: '/api/vegetable/create/{idCategory}', name: 'app_vegetable_create', methods: ['POST'])]
    public function create(Request $request,
                           SerializerInterface $serializer,
                           EntityManagerInterface $manager, $idCategory, CategoryRepository $categoryRepository,
    ): Response
    {
        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->json([
                'error' => 'Accès refusé : vous n’avez pas le rôle nécessaire.'
            ], Response::HTTP_FORBIDDEN);
        }

        $category = $categoryRepository->find($idCategory);

        if(!$category){
            return $this->json(['message'=> 'pas de catégorie à ce nom là'], Response::HTTP_NOT_FOUND);
        }

        $vegetable = $serializer->deserialize($request->getContent(), Vegetable::class, 'json');
        $vegetable->setCategory($category);
        $manager->persist($vegetable);
        $manager->flush();

        return $this->json($vegetable, Response::HTTP_CREATED, [], ['groups' => ['premium']]);
    }

    #[Route(path: '/api/vegetable/update/{id}', name: 'app_vegetable_update', methods: ['PATCH'])]

    public function update(Request $request,
                           Vegetable $vegetable,
                           SerializerInterface $serializer,
                           EntityManagerInterface $manager,
    ): Response
    {
        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->json([
                'error' => 'Accès refusé : vous n’avez pas le rôle nécessaire.'
            ], Response::HTTP_FORBIDDEN);
        }
        $vegetable = $serializer->deserialize(
            $request->getContent(),
            Vegetable::class,
            'json',
            ['object_to_populate' => $vegetable]
        );
        $manager->flush();
        return $this->json($vegetable, Response::HTTP_OK, [], ['groups' => ['premium']]);
    }
//pouvoir changer la catégorie
    #[Route(path: '/api/vegetable/delete/{id}', name: 'app_vegetable_delete', methods: ['DELETE'])]

    public function delete(Vegetable $vegetable, EntityManagerInterface $manager ): Response
    {
        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->json([
                'error' => 'Accès refusé : vous n’avez pas le rôle nécessaire.'
            ], Response::HTTP_FORBIDDEN);
        }
        $manager->remove($vegetable);
        $manager->flush();
        return $this->json(['message' => 'légume bien supprimé'], Response::HTTP_NO_CONTENT, [], ['groups' => ['premium']]);

    }

    #[Route('/vegetable', name: 'vegetable_page', methods: ['GET'])]
    public function vegetablePage(): Response
    {
        return $this->render('vegetable/index.html.twig');
    }

}
