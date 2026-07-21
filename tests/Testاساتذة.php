<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class Testاساتذة extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetAllاساتذة()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM اساتذة')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new اساتذةController($this->pdo);
        $result = $controller->getAllاساتذة($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testGetاساتذةById()
    {
        $id = 1;
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($id);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM اساتذة WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new اساتذةController($this->pdo);
        $result = $controller->getاساتذةById($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testCreateاساتذة()
    {
        $data = [
            'name' => 'Test Name',
            'email' => 'test@example.com',
        ];

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO اساتذة (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new اساتذةController($this->pdo);
        $result = $controller->createاساتذة($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testUpdateاساتذة()
    {
        $id = 1;
        $data = [
            'name' => 'Updated Test Name',
            'email' => 'updated@example.com',
        ];

        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($id);

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE اساتذة SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new اساتذةController($this->pdo);
        $result = $controller->updateاساتذة($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testDeleteاساتذة()
    {
        $id = 1;

        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($id);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM اساتذة WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $controller = new اساتذةController($this->pdo);
        $result = $controller->deleteاساتذة($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }
}