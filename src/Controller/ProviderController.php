<?php

namespace App\Controller;

use App\Entity\Provider;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\ProvidersType;

final class ProviderController extends AbstractController
{
    //Get all providers
    #[Route('/providers', name: 'app_provider_all')]
    public function getAllProviders(EntityManagerInterface $em)
    {
        $listProviders = $em->getRepository(Provider::class)->findBy([], ['name' => 'ASC']);
        return $this->render('providers/providers.html.twig', [
            'listProviders' => $listProviders,
        ]);
    }

    //Create a new provider
    #[Route('/providers/create', name: 'app_provider_create')]
    public function createProvider(Request $request, EntityManagerInterface $em)
    {
        $provider = new Provider();
        $formProvider = $this->createForm(ProvidersType::class, $provider);
        $formProvider->handleRequest($request);

        if ($formProvider->isSubmitted() && $formProvider->isValid()) {
            // Ensure dates are set (lifecycle callbacks should handle this, but this is a safety check)
            if ($provider->getCreatedAt() === null) {
                $provider->setCreatedAt(new \DateTimeImmutable());
            }
            if ($provider->getUpdatedAt() === null) {
                $provider->setUpdatedAt(new \DateTimeImmutable());
            }
            
            $em->persist($provider);
            $em->flush();
            $this->addFlash('success', 'Proveedor creado correctamente');
            return $this->redirectToRoute('app_provider_all');
        }

        return $this->render('providers/providers_create.html.twig', [
            'formProvider' => $formProvider->createView(),
        ]);
    }

    //Edit a provider
    #[Route('/providers/edit/{id}', name: 'app_provider_edit')]
    public function editProvider($id, Request $request, EntityManagerInterface $em)
    {
        $provider = $em->getRepository(Provider::class)->find($id);
        if (!$provider) {
            $this->addFlash('error', 'Proveedor no encontrado');
            return $this->redirectToRoute('app_provider_all');
        }
        $formProvider = $this->createForm(ProvidersType::class, $provider);
        $formProvider->handleRequest($request);

        if ($formProvider->isSubmitted() && $formProvider->isValid()) {
            // This setUpdatedAt is not necessary because we set that in MySQL database
            $provider->setUpdatedAt(new \DateTimeImmutable());
            $em->persist($provider);
            $em->flush();
            $this->addFlash('success', 'Proveedor actualizado correctamente');
            return $this->redirectToRoute('app_provider_all');
        }

        return $this->render('providers/providers_edit.html.twig', [
            'formProvider' => $formProvider->createView(),
        ]);
    }

    //Delete a provider
    #[Route('/providers/delete/{id}', name: 'app_provider_delete')]
    public function deleteProvider($id, EntityManagerInterface $em)
    {
        $provider = $em->getRepository(Provider::class)->find($id);
        if (!$provider) {
            $this->addFlash('error', 'Proveedor no encontrado');
            return $this->redirectToRoute('app_provider_all');
        }
        $em->remove($provider);
        $em->flush();
        $this->addFlash('success', 'Proveedor eliminado correctamente');
        return $this->redirectToRoute('app_provider_all');
    }
}
