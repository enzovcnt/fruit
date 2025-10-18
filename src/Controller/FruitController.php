<?php

namespace App\Controller;

use App\Entity\Fruit;

use App\Repository\CategoryRepository;
use App\Repository\FruitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class FruitController extends AbstractController
{
    #[Route('/api/fruit', name: 'app_fruit', methods: ['GET'])]
    public function index(FruitRepository $fruitRepository): Response
    {
        $fruits = $fruitRepository->findAll();

        return $this->json($fruits, Response::HTTP_OK, [], ['groups' => ['read']]);
    }

    #[Route('/api/fruit/{id}', name: 'app_fruit_show', methods: ['GET'])]
    public function show(?Fruit $fruit): Response //? permet de renvoyer null avant que symfony ne mette son message d'erreur
    {
        if(!$fruit){
            return $this->json(['message' => 'Fruit not found'], Response::HTTP_NOT_FOUND);
        }
        return $this->json($fruit, Response::HTTP_OK, [], ['groups' => ['read']]);
    }

    #[Route(path: '/api/fruit/create/{idCategory}', name: 'app_fruit_create', methods: ['POST'])]
    public function create(Request $request,
                           SerializerInterface $serializer,
                           EntityManagerInterface $manager, $idCategory, CategoryRepository $categoryRepository,
    ): Response
    {
        $category = $categoryRepository->find($idCategory);

        if(!$category){
            return $this->json(['message' => 'pas de catégorie à ce nom là'], Response::HTTP_NOT_FOUND);
        }

        $fruit = $serializer->deserialize($request->getContent(), Fruit::class, 'json');
        $fruit->setCategory($category);
        $fruit->setAuthor($this->getUser());
        $manager->persist($fruit);
        $manager->flush();

        return $this->json($fruit, Response::HTTP_CREATED, [], ['groups' => ['read']]);
    }

    #[Route(path: '/api/fruit/update/{id}', name: 'app_fruit_update', methods: ['PATCH'])]
    public function update(Request $request,
                           Fruit $fruit,
                           SerializerInterface $serializer,
                            EntityManagerInterface $manager,
    ): Response
    {
        $user = $this->getUser();

        if ($fruit->getAuthor() !== $user) {
            return $this->json(['message' => 'Accès refusé : vous n’êtes pas l’auteur de ce fruit.'], Response::HTTP_FORBIDDEN);
        }
        $fruit = $serializer->deserialize(
            $request->getContent(),
            Fruit::class,
            'json',
            ['object_to_populate' => $fruit]
        );
        $manager->flush();
        return $this->json($fruit, Response::HTTP_OK, [], ['groups' => ['read']]);
    }
//pouvoir changer la catégorie
    #[Route(path: '/api/fruit/delete/{id}', name: 'app_fruit_delete', methods: ['DELETE'])]
    public function delete(Fruit $fruit, EntityManagerInterface $manager ): Response
    {
        $user = $this->getUser();

        if ($fruit->getAuthor() !== $user) {
            return $this->json(['message' => 'Accès refusé : vous n’êtes pas l’auteur de ce fruit.'], Response::HTTP_FORBIDDEN);
        }
        $manager->remove($fruit);
        $manager->flush();
        return $this->json(['message' => 'fruit bien supprimé'], Response::HTTP_NO_CONTENT, [], ['groups' => ['read']]);

    }

    #[Route('/', name: 'fruit_page', methods: ['GET'])]
    public function fruitPage(): Response
    {
        return $this->render('fruit/index.html.twig');
    }

}
