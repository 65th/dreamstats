<?php

namespace Dreamstats\Tests\Service;

use Dreamstats\Model\User;
use Dreamstats\Service\UserService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use function PHPUnit\Framework\equalTo;

class UserServiceTest extends TestCase
{
    private bool $hadSession;
    private array $originalSession;
    private readonly UserService $userService;

    protected function setUp(): void
    {
        $this->hadSession = isset($_SESSION);
        $this->originalSession = $_SESSION ?? [];
        $_SESSION = [];
        $this->userService = new UserService();
    }

    protected function tearDown(): void
    {
        if ($this->hadSession) {
            $_SESSION = $this->originalSession;
        } else {
            unset($_SESSION);
        }
    }

    #[Test]
    #[DataProvider('verifyCredentialsCases')]
    public function verifyCredentials(mixed $username, mixed $password, bool $expected): void
    {
        $this->assertSame($expected, $this->userService->verifyCredentials($username, $password));
    }

    public static function verifyCredentialsCases(): array
    {
        return [
            'valid credentials' => ['qwe', '123', true],
            'invalid password' => ['qwe', 'wrong', false],
            'unknown user' => ['unknown', '123', false],
            'missing username' => [null, '123', false],
            'non-string password' => ['qwe', ['123'], false],
        ];
    }

    #[Test]
    #[DataProvider('getCurrentUserCases')]
    public function getCurrentUser(
        array $session,
        ?string $expectedUsername,
        bool $expectedAdmin,
        bool $expectedAuthorized
    ): void {
        $_SESSION = $session;

        $currentUser = $this->userService->getCurrentUser();
        $expectedUser = new User($expectedUsername, $expectedAdmin, $expectedAuthorized);

        $this->assertThat($currentUser, $this->equalTo($expectedUser));
        $this->assertArrayNotHasKey('password', $_SESSION);
    }

    public static function getCurrentUserCases(): array
    {
        return [
            'valid username-only session' => [['username' => 'qwe'], 'qwe', true, true],
            'missing session' => [[], null, false, false],
            'unknown username' => [['username' => 'unknown'], 'unknown', false, false],
            'non-string username' => [['username' => ['qwe']], null, false, false],
            'legacy password is removed' => [['username' => 'qwe', 'password' => 'stale'], 'qwe', true, true],
        ];
    }
}