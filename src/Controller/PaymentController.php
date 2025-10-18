<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class PaymentController extends AbstractController
{
    #[Route('/don', name: 'don_page', methods: ['GET'])]
    public function donPage(): Response
    {
        return $this->render('payment/index.html.twig', [
            'stripe_public_key' => $_ENV['STRIPE_PUBLIC_KEY'],
        ]);
    }

//    #[Route('/webhook/stripe', name: 'stripe_webhook', methods: ['POST'])]
//    public function handleWebhook(Request $request, EntityManagerInterface $em): Response
//    {
//        $payload = $request->getContent();
//        $sigHeader = $request->headers->get('stripe-signature');
//        $endpointSecret = $_ENV['STRIPE_WEBHOOK_SECRET'];
//
//        try {
//            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
//        } catch (\UnexpectedValueException $e) {
//            return new Response('Invalid payload', 400);
//        } catch (\Stripe\Exception\SignatureVerificationException $e) {
//            return new Response('Invalid signature', 400);
//        }
//
//        if ($event->type === 'checkout.session.completed') {
//            $session = $event->data->object;
//
//            // Récupère l'utilisateur via l'email envoyé à Stripe
//            $customerEmail = $session->customer_email ?? null;
//            if ($customerEmail) {
//                $user = $em->getRepository(User::class)->findOneBy(['email' => $customerEmail]);
//                if ($user && !in_array('ROLE_PREMIUM', $user->getRoles())) {
//                    $roles = $user->getRoles();
//                    $roles[] = 'ROLE_PREMIUM';
//                    $user->setRoles($roles);
//                    $em->flush();
//                }
//            }
//        }
//
//        return new Response('ok', 200);
//    }
    #[Route('/create-checkout-session', name: 'stripe_checkout', methods: ['POST'])]
    public function createSession(): JsonResponse
    {
        $user = $this->getUser();

        Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'customer_email' => $this->getUser()->getEmail(),
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Don'],
                    'unit_amount' => 100, // 1 USD = 100 cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $this->generateUrl('/api/don_success', [], UrlGeneratorInterface::ABSOLUTE_URL),
            'cancel_url' => $this->generateUrl('/api/don_cancel', [], UrlGeneratorInterface::ABSOLUTE_URL),
        ]);

        return new JsonResponse(['id' => $session->id]);
    }

    #[Route('/api/don-success', name: 'don_success', methods: ['GET'])]
    public function success(): Response
    {
        return $this->json(['message' => 'Paiement réussi, vous êtes maintenant PREMIUM !']);
    }

    #[Route('/api/don-cancel', name: 'don_cancel')]
    public function cancel(): Response
    {
        return $this->render('stripe/fail.html.twig');
    }
}
