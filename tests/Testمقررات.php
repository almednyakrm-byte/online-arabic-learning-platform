<?php

namespace App\Tests\Controller;

use App\Controller\RulesController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testمقررات extends TestCase
{
    private $rulesController;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->rulesController = new RulesController($this->pdoMock);
    }

    public function testGetRules()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM rules')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->rulesController->getRules();
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateRule()
    {
        $ruleData = ['name' => 'Rule 1', 'description' => 'This is rule 1'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO rules (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('commit');

        $response = $this->rulesController->createRule($ruleData);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateRule()
    {
        $ruleId = 1;
        $ruleData = ['name' => 'Rule 1', 'description' => 'This is updated rule 1'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE rules SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('commit');

        $response = $this->rulesController->updateRule($ruleId, $ruleData);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteRule()
    {
        $ruleId = 1;
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM rules WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('commit');

        $response = $this->rulesController->deleteRule($ruleId);
        $this->assertEquals(200, $response->getStatusCode());
    }
}