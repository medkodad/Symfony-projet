<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\AddToCartType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function show(Request $request): Response
    {
        // Données du produit (simulation - normalement depuis une base de données)
        $product = [
            'name' => 'Premium Wireless Headphones',
            'price' => 129.99,
            'image' => 'https://images.pexels.com/photos/90946/pexels-photo-90946.jpeg?auto=compress&cs=tinysrgb&w=800',
            'description' => 'Experience superior sound quality with our premium wireless headphones. Features active noise cancellation, 30-hour battery life, and premium comfort padding.',
            'brand' => 'AudioTech',
            'color' => 'Matte Black',
            'connectivity' => 'Bluetooth 5.0',
            'batteryLife' => '30 hours',
        ];

        // Création du formulaire
        $form = $this->createForm(AddToCartType::class);

        // Traitement du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            // Ici, vous pouvez traiter l'ajout au panier
            // Par exemple : sauvegarder en session, en base de données, etc.
            $this->addFlash('success', sprintf(
                'Product added to cart: %d x %s in %s color',
                $data['quantity'],
                $product['name'],
                $data['color']
            ));

            // Redirection vers la page produit (ou vers le panier)
            return $this->redirectToRoute('app_product');
        }

        return $this->render('product/show.html.twig', [
            'product' => $product,
            'form' => $form,
        ]);
    }
}



