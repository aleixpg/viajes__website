<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ProviderController extends AbstractController
{
    #[Route('/providers', name: 'app_provider')]
    public function index()
    {
        return $this->render('providers/providers.html.twig');
    }
}
