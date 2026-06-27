<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\Moata3TasweerController;
use App\Repository\Moata3TasweerRepository;
use App\Entity\Moata3Tasweer;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\ResultSetMapping;
use Doctrine\ORM\Query\QueryException;

class TestMoata3Tasweer extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(Moata3TasweerRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new Moata3TasweerController($this->repository, $this->entityManager);
    }

    public function testGetMoata3Tasweer(): void
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['data' => ['id' => $id, 'name' => 'Test Moata3Tasweer']]);

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new Moata3Tasweer($id, 'Test Moata3Tasweer'));

        $response = $this->controller->getMoata3Tasweer($id);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetMoata3TasweerNotFound(): void
    {
        $id = 1;
        $expectedException = new NotFoundHttpException('Moata3Tasweer not found');

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('Moata3Tasweer not found');

        $this->controller->getMoata3Tasweer($id);
    }

    public function testPostMoata3Tasweer(): void
    {
        $data = ['name' => 'Test Moata3Tasweer'];
        $expectedResponse = new JsonResponse(['data' => ['id' => 1, 'name' => 'Test Moata3Tasweer']]);

        $this->repository->expects($this->once())
            ->method('create')
            ->willReturn(new Moata3Tasweer(1, 'Test Moata3Tasweer'));

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with(new Moata3Tasweer(1, 'Test Moata3Tasweer'));

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->controller->postMoata3Tasweer($data);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testPutMoata3Tasweer(): void
    {
        $id = 1;
        $data = ['name' => 'Updated Test Moata3Tasweer'];
        $expectedResponse = new JsonResponse(['data' => ['id' => $id, 'name' => 'Updated Test Moata3Tasweer']]);

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new Moata3Tasweer($id, 'Test Moata3Tasweer'));

        $this->repository->expects($this->once())
            ->method('update')
            ->with(new Moata3Tasweer($id, 'Updated Test Moata3Tasweer'))
            ->willReturn(new Moata3Tasweer($id, 'Updated Test Moata3Tasweer'));

        $response = $this->controller->putMoata3Tasweer($id, $data);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteMoata3Tasweer(): void
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['message' => 'Moata3Tasweer deleted successfully']);

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new Moata3Tasweer($id, 'Test Moata3Tasweer'));

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with(new Moata3Tasweer($id, 'Test Moata3Tasweer'));

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->controller->deleteMoata3Tasweer($id);

        $this->assertEquals($expectedResponse, $response);
    }
}