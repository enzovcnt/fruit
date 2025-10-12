<?php

namespace App\Controller;

use App\Entity\Category;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category')]
    public function index(): Response
    {
        return $this->render('category/index.html.twig', [
            'controller_name' => 'CategoryController',
        ]);
    }

    #[Route(path: '/api/category', name: 'app_category_create', methods: ['POST'])]
    public function create(Request $request, SerializerInterface $serializer): Response
    {
        $category = $serializer->deserialize($request->getContent(), Category::class, 'json');
        $category->setName($category->getName());

        return $this->json($category, Response::HTTP_CREATED, [], ['groups' => ['user']]);
    }
}
