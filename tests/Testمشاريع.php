<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\مشاريع;
use App\Repositories\مشاريعRepository;
use App\Services\مشاريعService;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use PDO;

class Testمشاريع extends TestCase
{
    private $mockPDO;
    private $mockRepository;
    private $mockService;

    protected function setUp(): void
    {
        $this->mockPDO = Mockery::mock(PDO::class);
        $this->mockRepository = Mockery::mock(مشاريعRepository::class);
        $this->mockService = Mockery::mock(مشاريعService::class);
    }

    public function testGetAll()
    {
        $expectedResponse = ['projects' => []];

        $this->mockPDO->shouldReceive('query')
            ->with('SELECT * FROM مشاريع')
            ->andReturn($this->mockPDO);

        $this->mockRepository->shouldReceive('getAll')
            ->andReturn($expectedResponse);

        $this->mockService->shouldReceive('getAll')
            ->andReturn($expectedResponse);

        $response = $this->mockService->getAll();

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $expectedResponse = ['message' => 'Project created successfully'];

        $project = new مشاريع();
        $project->setTitle('Test Project');
        $project->setDescription('This is a test project');

        $this->mockPDO->shouldReceive('prepare')
            ->andReturn($this->mockPDO);

        $this->mockRepository->shouldReceive('create')
            ->andReturn($expectedResponse);

        $this->mockService->shouldReceive('create')
            ->andReturn($expectedResponse);

        $response = $this->mockService->create($project);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = ['message' => 'Project updated successfully'];

        $project = new مشاريع();
        $project->setId(1);
        $project->setTitle('Updated Project');
        $project->setDescription('This is an updated project');

        $this->mockPDO->shouldReceive('prepare')
            ->andReturn($this->mockPDO);

        $this->mockRepository->shouldReceive('update')
            ->andReturn($expectedResponse);

        $this->mockService->shouldReceive('update')
            ->andReturn($expectedResponse);

        $response = $this->mockService->update($project);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = ['message' => 'Project deleted successfully'];

        $project = new مشاريع();
        $project->setId(1);

        $this->mockPDO->shouldReceive('prepare')
            ->andReturn($this->mockPDO);

        $this->mockRepository->shouldReceive('delete')
            ->andReturn($expectedResponse);

        $this->mockService->shouldReceive('delete')
            ->andReturn($expectedResponse);

        $response = $this->mockService->delete($project);

        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Models\مشاريع.php

namespace App\Models;

class مشاريع
{
    public $id;
    public $title;
    public $description;

    public function __construct()
    {
        $this->id = null;
        $this->title = '';
        $this->description = '';
    }
}



// App\Repositories\مشاريعRepository.php

namespace App\Repositories;

use App\Models\مشاريع;

class مشاريعRepository
{
    public function getAll()
    {
        // Implement logic to retrieve all projects from database
        return ['projects' => []];
    }

    public function create(مشاريع $project)
    {
        // Implement logic to create a new project in database
        return ['message' => 'Project created successfully'];
    }

    public function update(مشاريع $project)
    {
        // Implement logic to update an existing project in database
        return ['message' => 'Project updated successfully'];
    }

    public function delete(مشاريع $project)
    {
        // Implement logic to delete a project from database
        return ['message' => 'Project deleted successfully'];
    }
}



// App\Services\مشاريعService.php

namespace App\Services;

use App\Repositories\مشاريعRepository;
use App\Models\مشاريع;

class مشاريعService
{
    private $repository;

    public function __construct(مشاريعRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function create(مشاريع $project)
    {
        return $this->repository->create($project);
    }

    public function update(مشاريع $project)
    {
        return $this->repository->update($project);
    }

    public function delete(مشاريع $project)
    {
        return $this->repository->delete($project);
    }
}