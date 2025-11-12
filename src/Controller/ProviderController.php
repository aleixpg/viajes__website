<?php

namespace App\Controller;

use App\Entity\Provider;
use Doctrine\ORM\EntityManagerInterface;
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

    //Get all providers
    #[Route('/providers/all', name: 'app_provider_all')]
    public function getAllProviders(EntityManagerInterface $em)
    {
        $listProviders = $em->getRepository(Provider::class)->findBy([], ['name' => 'ASC']);
        return $this->render('providers/providers.html.twig', [
            'listProviders' => $listProviders,
        ]);
    }
}
