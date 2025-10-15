<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Lexik\Bundle\JWTAuthenticationBundle\Encoder\JWTEncoderInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class CategoryController extends AbstractController
{
    #[Route('/api/category', name: 'app_category', methods: ['GET'])]
    public function index(CategoryRepository $repository): Response
    {
        $categories = $repository->findAll();
        return $this->json($categories, Response::HTTP_OK, [], ['groups' => 'read']);
    }

    #[Route(path: '/api/category/create', name: 'app_category_create', methods: ['POST'])]
    public function create(
        Request $request,
        SerializerInterface $serializer,
        EntityManagerInterface $manager,

    ): Response
    {
        $category = $serializer->deserialize($request->getContent(), Category::class, 'json');
        //$category->setName($category->getName());

        $manager->persist($category);
        $manager->flush();


        return $this->json($category, Response::HTTP_CREATED, [], ['groups' => ['read']]);
    }

    #[Route(path:'/api/category/edit/{id}', name: 'app_category_update', methods: ['PATCH'])]
    public function edit(Request $request,
                         Category $category,
                         SerializerInterface $serializer,
                         EntityManagerInterface $manager
    ): Response
    {
        $category = $serializer->deserialize($request->getContent(),
            Category::class,
            'json',
            ['object_to_populate' => $category]); //context > le serializer met à jour l'objet existant au lieu de créer une nouvelle instance
        $manager->flush(); //pas de persist car déjà managé par doctrine
        return $this->json($category, Response::HTTP_OK, [], ['groups' => ['read']]);
    }

    #[Route(path:'api/category/delete/{id}', name: 'app_category_delete', methods: ['DELETE'])]
    public function delete(Request $request,
                           Category $category,
                           SerializerInterface $serializer,
                           EntityManagerInterface $manager
    ): Response
    {
        $manager->remove($category);
        $manager->flush();
        return $this->json(null, Response::HTTP_NO_CONTENT, [], ['groups' => ['read']]);
    }


}
