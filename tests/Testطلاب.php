<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(طلابRepository::class);
        $this->controller = new طلابController($this->repository);
        $this->request = $this->createMock(Request::class);
    }

    public function testGetAll()
    {
        $expectedData = [
            new طلاب(),
            new طلاب(),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedData);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testGetOne()
    {
        $expectedData = new طلاب();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $this->request->expects($this->once())
            ->method('query')
            ->with('id', 1)
            ->willReturn(true);

        $response = $this->controller->getOne($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testCreate()
    {
        $expectedData = new طلاب();

        $this->repository->expects($this->once())
            ->method('save')
            ->with($expectedData)
            ->willReturn($expectedData);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn([
                'name' => 'John Doe',
                'email' => 'john@example.com',
            ]);

        $response = $this->controller->create($this->request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testUpdate()
    {
        $expectedData = new طلاب();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $this->request->expects($this->once())
            ->method('query')
            ->with('id', 1)
            ->willReturn(true);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn([
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
            ]);

        $response = $this->controller->update($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testDelete()
    {
        $expectedData = new طلاب();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $this->request->expects($this->once())
            ->method('query')
            ->with('id', 1)
            ->willReturn(true);

        $response = $this->controller->delete($this->request);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1. `testGetAll`: Tests the `getAll` method of the `طلابController` to ensure it returns all students.
2. `testGetOne`: Tests the `getOne` method of the `طلابController` to ensure it returns a single student by ID.
3. `testCreate`: Tests the `create` method of the `طلابController` to ensure it creates a new student.
4. `testUpdate`: Tests the `update` method of the `طلابController` to ensure it updates an existing student.
5. `testDelete`: Tests the `delete` method of the `طلابController` to ensure it deletes a student by ID.

Note that this test file uses the `createMock` method to create mock objects for the `طلابRepository` and `Request` classes. This allows us to control the behavior of these objects during the test.