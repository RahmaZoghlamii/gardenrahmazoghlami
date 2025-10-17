<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// --- added:
use App\Entity\Garden;
use App\Form\GardenType;
use App\Repository\GardenRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class GardencontrollerController extends AbstractController
{
    #[Route('/gardencontroller', name: 'app_gardencontroller')]
    public function index(): Response
    {
        return $this->render('gardencontroller/index.html.twig', [
            'controller_name' => 'GardencontrollerController',
        ]);
    }

    // --- LIST (GET /garden)
    #[Route('/garden', name: 'garden_index', methods: ['GET'])]
    public function list(GardenRepository $gardenRepository): Response
    {
        return $this->render('garden/index.html.twig', [
            'gardens' => $gardenRepository->findAll(),
        ]);
    }

    // --- CREATE (GET|POST /garden/new)
    #[Route('/garden/new', name: 'garden_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $garden = new Garden();
        $form = $this->createForm(GardenType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($garden);
            $em->flush();

            $this->addFlash('success', 'Garden created.');
            return $this->redirectToRoute('garden_index');
        }

        return $this->render('garden/new.html.twig', [
            'garden' => $garden,
            'form' => $form,
        ]);
    }

    // --- SHOW (GET /garden/{id})
    #[Route('/garden/{id}', name: 'garden_show', methods: ['GET'])]
    public function show(Garden $garden): Response
    {
        return $this->render('garden/show.html.twig', [
            'garden' => $garden,
        ]);
    }

    // --- EDIT (GET|POST /garden/{id}/edit)
    #[Route('/garden/{id}/edit', name: 'garden_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Garden $garden, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(GardenType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Garden updated.');
            return $this->redirectToRoute('garden_index');
        }

        return $this->render('garden/edit.html.twig', [
            'garden' => $garden,
            'form' => $form,
        ]);
    }

    // --- DELETE (POST /garden/{id})
    #[Route('/garden/{id}', name: 'garden_delete', methods: ['POST'])]
    public function delete(Request $request, Garden $garden, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$garden->getId(), $request->request->get('_token'))) {
            $em->remove($garden);
            $em->flush();
            $this->addFlash('success', 'Garden deleted.');
        } else {
            $this->addFlash('error', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('garden_index');
    }
}
