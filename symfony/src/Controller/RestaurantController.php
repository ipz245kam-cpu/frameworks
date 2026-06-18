<?php

namespace App\Controller;

use App\Entity\Restaurant;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/restaurants')]
class RestaurantController extends AbstractController
{
    // GET - отримати всі ресторани
    #[Route('', methods: ['GET'])]
    public function index(RestaurantRepository $repo): JsonResponse
    {
        $restaurants = $repo->findAll();
        $data = array_map(fn($r) => [
            'id' => $r->getId(),
            'name' => $r->getName(),
            'address' => $r->getAddress(),
            'phone' => $r->getPhone(),
            'email' => $r->getEmail(),
        ], $restaurants);

        return $this->json($data);
    }

    // GET - отримати один ресторан
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, RestaurantRepository $repo): JsonResponse
    {
        $r = $repo->find($id);
        if (!$r) return $this->json(['error' => 'Not found'], 404);

        return $this->json([
            'id' => $r->getId(),
            'name' => $r->getName(),
            'address' => $r->getAddress(),
            'phone' => $r->getPhone(),
            'email' => $r->getEmail(),
        ]);
    }

    // POST - створити ресторан
    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $r = new Restaurant();
        $r->setName($data['name']);
        $r->setAddress($data['address']);
        $r->setPhone($data['phone']);
        $r->setEmail($data['email']);

        $em->persist($r);
        $em->flush();

        return $this->json(['id' => $r->getId(), 'message' => 'Created'], 201);
    }

    // PATCH - оновити ресторан
    #[Route('/{id}', methods: ['PATCH'])]
    public function update(int $id, Request $request, RestaurantRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $r = $repo->find($id);
        if (!$r) return $this->json(['error' => 'Not found'], 404);

        $data = json_decode($request->getContent(), true);

        if (isset($data['name'])) $r->setName($data['name']);
        if (isset($data['address'])) $r->setAddress($data['address']);
        if (isset($data['phone'])) $r->setPhone($data['phone']);
        if (isset($data['email'])) $r->setEmail($data['email']);

        $em->flush();

        return $this->json(['message' => 'Updated']);
    }

    // DELETE - видалити ресторан
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id, RestaurantRepository $repo, EntityManagerInterface $em): JsonResponse
    {
        $r = $repo->find($id);
        if (!$r) return $this->json(['error' => 'Not found'], 404);

        $em->remove($r);
        $em->flush();

        return $this->json(['message' => 'Deleted']);
    }
}