<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class PaymentController extends AbstractController
{
    #[Route('/api/create-checkout-session', name: 'stripe_checkout', methods: ['POST'])]
    public function createSession(): JsonResponse
    {
        $user = $this->getUser();

        Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Don'],
                    'unit_amount' => 100, // 1 USD = 100 cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $this->generateUrl('don_success', [], UrlGeneratorInterface::ABSOLUTE_URL),
            'cancel_url' => $this->generateUrl('don_cancel', [], UrlGeneratorInterface::ABSOLUTE_URL),
        ]);

        return new JsonResponse(['id' => $session->id]);
    }

    #[Route('/api/don-success', name: 'don_success', methods: ['GET'])]
    public function success(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if ($user) {
            $roles = $user->getRoles();
            if (!in_array('ROLE_PREMIUM', $roles)) {
                $roles[] = 'ROLE_PREMIUM';
                $user->setRoles($roles);
                $em->flush();
            }
        }

        return $this->json(['message' => 'Paiement réussi, vous êtes maintenant PREMIUM !']);
    }

    #[Route('/api/don-cancel', name: 'don_cancel')]
    public function cancel(): Response
    {
        return $this->render('stripe/fail.html.twig');
    }
}
