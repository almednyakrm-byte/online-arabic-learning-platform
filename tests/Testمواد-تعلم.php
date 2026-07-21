<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Controller\MaterialsController;
use App\Repository\MaterialsRepository;

class Testمواد_تعلم extends TestCase
{
    private $materialsController;
    private $materialsRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->materialsRepository = $this->createMock(MaterialsRepository::class);
        $this->pdo = $this->createMock(\PDO::class);
        $this->materialsController = new MaterialsController($this->materialsRepository);
    }

    public function testGetMaterials()
    {
        $materials = [
            ['id' => 1, 'name' => 'Material 1'],
            ['id' => 2, 'name' => 'Material 2'],
        ];

        $this->materialsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($materials);

        $response = $this->materialsController->getMaterials();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($materials), $response->getContent());
    }

    public function testCreateMaterial()
    {
        $material = ['name' => 'New Material'];

        $this->materialsRepository->expects($this->once())
            ->method('create')
            ->with($material)
            ->willReturn($material);

        $request = new Request([], [], ['json' => $material]);
        $response = $this->materialsController->createMaterial($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($material), $response->getContent());
    }

    public function testUpdateMaterial()
    {
        $material = ['id' => 1, 'name' => 'Updated Material'];

        $this->materialsRepository->expects($this->once())
            ->method('update')
            ->with($material)
            ->willReturn($material);

        $request = new Request([], [], ['json' => $material]);
        $response = $this->materialsController->updateMaterial(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($material), $response->getContent());
    }

    public function testDeleteMaterial()
    {
        $this->materialsRepository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->materialsController->deleteMaterial(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// MaterialsController.php
namespace App\Controller;

use App\Repository\MaterialsRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class MaterialsController
{
    private $materialsRepository;

    public function __construct(MaterialsRepository $materialsRepository)
    {
        $this->materialsRepository = $materialsRepository;
    }

    public function getMaterials()
    {
        $materials = $this->materialsRepository->findAll();
        return new JsonResponse($materials);
    }

    public function createMaterial(Request $request)
    {
        $material = json_decode($request->getContent(), true);
        $material = $this->materialsRepository->create($material);
        return new JsonResponse($material, Response::HTTP_CREATED);
    }

    public function updateMaterial($id, Request $request)
    {
        $material = json_decode($request->getContent(), true);
        $material = $this->materialsRepository->update($material);
        return new JsonResponse($material);
    }

    public function deleteMaterial($id)
    {
        $this->materialsRepository->delete($id);
        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}



// MaterialsRepository.php
namespace App\Repository;

use Doctrine\ORM\EntityRepository;

class MaterialsRepository
{
    private $entityManager;

    public function __construct(EntityRepository $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function findAll()
    {
        // Implement logic to retrieve all materials from database
    }

    public function create($material)
    {
        // Implement logic to create a new material in database
    }

    public function update($material)
    {
        // Implement logic to update an existing material in database
    }

    public function delete($id)
    {
        // Implement logic to delete a material from database
    }
}