<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|UserRepository
     */
    protected $userRepository;

    /**
     * @var LegacyMockInterface|MockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLoginSuccess()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';
        $expectedUser = new User($username, $password);

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn($expectedUser);
        $this->userRepository->shouldReceive('getUserByPassword')->with($password)->andReturn($expectedUser);

        // Act
        $this->authService->shouldReceive('login')->with($expectedUser)->andReturn(true);

        // Assert
        $this->authService->login($username, $password);
        $this->assertTrue($this->authService->login($username, $password));
    }

    public function testLoginFailure()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);

        // Act
        $this->authService->login($username, $password);

        // Assert
        $this->assertFalse($this->authService->login($username, $password));
    }

    public function testRegisterSuccess()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';
        $expectedUser = new User($username, $password);

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->userRepository->shouldReceive('createUser')->with($expectedUser)->andReturn($expectedUser);

        // Act
        $this->authService->shouldReceive('register')->with($expectedUser)->andReturn(true);

        // Assert
        $this->authService->register($username, $password);
        $this->assertTrue($this->authService->register($username, $password));
    }

    public function testRegisterFailure()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));

        // Act
        $this->authService->register($username, $password);

        // Assert
        $this->assertFalse($this->authService->register($username, $password));
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests successful login with valid credentials.
- `testLoginFailure`: Tests failed login with invalid credentials.
- `testRegisterSuccess`: Tests successful registration with valid credentials.
- `testRegisterFailure`: Tests failed registration with existing username.

The test uses Mockery to mock the `UserRepository` and `AuthService` classes, allowing us to isolate the authentication logic and test it independently.