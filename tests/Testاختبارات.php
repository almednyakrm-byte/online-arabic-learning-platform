<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\اختباراتController;
use App\Repository\اختباراتRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testاختبارات extends TestCase
{
    private $controller;
    private $repository;
    private $mockPDO;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(اختباراتRepository::class);
        $this->mockPDO = $this->createMock(\PDO::class);
        $this->controller = new اختباراتController($this->repository);
    }

    public function testGetAll()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Test 1'],
                ['id' => 2, 'name' => 'Test 2'],
            ]);

        $request = new Request();
        $response = $this->controller->getAll($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['data' => [
            ['id' => 1, 'name' => 'Test 1'],
            ['id' => 2, 'name' => 'Test 2'],
        ]], json_decode($response->getContent(), true));
    }

    public function testGetOne()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Test 1']);

        $request = new Request();
        $response = $this->controller->getOne($request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['data' => ['id' => 1, 'name' => 'Test 1']], json_decode($response->getContent(), true));
    }

    public function testCreate()
    {
        $this->repository->expects($this->once())
            ->method('create')
            ->with(['name' => 'Test 1'])
            ->willReturn(['id' => 1, 'name' => 'Test 1']);

        $request = new Request([], [], ['name' => 'Test 1']);
        $response = $this->controller->create($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(['data' => ['id' => 1, 'name' => 'Test 1']], json_decode($response->getContent(), true));
    }

    public function testUpdate()
    {
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Test 1'])
            ->willReturn(['id' => 1, 'name' => 'Test 1']);

        $request = new Request([], [], ['name' => 'Test 1']);
        $response = $this->controller->update($request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['data' => ['id' => 1, 'name' => 'Test 1']], json_decode($response->getContent(), true));
    }

    public function testDelete()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $request = new Request();
        $response = $this->controller->delete($request, 1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses the PHPUnit framework to test the CRUD API operations on the 'اختبارات' module. It uses mocked PDO statements to simulate database interactions. The tests cover the following scenarios:

*   `testGetAll`: Tests the `getAll` method to retrieve all records from the database.
*   `testGetOne`: Tests the `getOne` method to retrieve a single record from the database.
*   `testCreate`: Tests the `create` method to insert a new record into the database.
*   `testUpdate`: Tests the `update` method to update an existing record in the database.
*   `testDelete`: Tests the `delete` method to delete a record from the database.

Each test method creates a mock object for the `اختباراتRepository` class and sets up the expected behavior for the mocked methods. It then creates a new instance of the `اختباراتController` class and calls the corresponding method with a mock request object. The test asserts that the response status code and content match the expected values.