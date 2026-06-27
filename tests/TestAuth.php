<?php

namespace App\Tests\Unit\Service;

use App\Service\Auth;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    private $auth;
    private $userRepository;
    private $entityManager;
    private $session;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->session = $this->createMock(SessionInterface::class);

        $this->auth = new Auth($this->userRepository, $this->entityManager, $this->session);
    }

    public function testLoginSuccess()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn($this->createMock(\App\Entity\User::class));

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->createMock(\App\Entity\User::class));

        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->session->expects($this->once())
            ->method('set')
            ->with('username', $username);

        $this->auth->login($username, $password);

        $this->assertTrue($this->session->has('username'));
    }

    public function testLoginFailure()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn(null);

        $this->auth->login($username, $password);

        $this->assertFalse($this->session->has('username'));
    }

    public function testRegisterSuccess()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn(null);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->createMock(\App\Entity\User::class));

        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->auth->register($username, $password);

        $this->assertTrue($this->session->has('username'));
    }

    public function testRegisterFailure()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn($this->createMock(\App\Entity\User::class));

        $this->auth->register($username, $password);

        $this->assertFalse($this->session->has('username'));
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a user can successfully log in with the correct credentials.
- `testLoginFailure`: Tests that a user cannot log in with incorrect credentials.
- `testRegisterSuccess`: Tests that a user can successfully register with the correct credentials.
- `testRegisterFailure`: Tests that a user cannot register with existing credentials.

Each test case uses PHPUnit's mocking capabilities to isolate the dependencies of the `Auth` service and verify the expected behavior.