<?php

namespace App\Controller;

use App\Entity\Fruit;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class FruitController extends AbstractController
{
    #[Route('/fruit', name: 'app_fruit')]
    public function index(): Response
    {
        return $this->render('fruit/index.html.twig', [
            'controller_name' => 'FruitController',
        ]);
    }

    #[Route(path: '/api/create', name: 'app_fruit_create')]
    public function create(Request $request, SerializerInterface $serializer): Response
    {
        $fruit = $serializer->deserialize($request->getContent(), Fruit::class, 'json');
        $fruit->setName($fruit->getName());
    }
}
