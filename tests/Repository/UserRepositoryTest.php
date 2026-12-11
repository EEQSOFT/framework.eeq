<?php

declare(strict_types=1);

namespace App\Tests\Repository;

use App\Core\{Database, Manager};
use App\Repository\UserRepository;
use PHPUnit\Framework\TestCase;

class UserRepositoryTest extends TestCase
{
    private const int COOKIE_LOGIN_USER_LOGGED_ID = 1;
    private const string COOKIE_LOGIN_USER_LOGGED_IP = '127.0.0.1';

    private const string COOKIE_LOGIN_USER_DATA_LOGIN = 'USER';
    private const string COOKIE_LOGIN_USER_DATA_PASSWORD = '';
    private const int COOKIE_LOGIN_USER_DATA_ID = 1;
    private const bool COOKIE_LOGIN_USER_DATA_ADMIN = false;
    private const bool COOKIE_LOGIN_USER_DATA_ACTIVE = true;
    private const string COOKIE_LOGIN_USER_DATA_NAME = 'User';

    protected readonly Database $db;
    protected readonly Manager $rm;
    protected readonly UserRepository $ur;

    public function setUp(): void
    {
        $class = CORE_NAMESPACE . DEFAULT_DATABASE_CLASS;

        $this->db = new $class();
        $this->rm = new Manager($this->db);
        $this->ur = $this->rm->getRepository(UserRepository::class);

        $this->db->connect();
    }

    public function testSetCookieLoginUserLogedMethod(): void
    {
        $clulSet = $this->ur->setCookieLoginUserLogged(
            self::COOKIE_LOGIN_USER_LOGGED_ID,
            self::COOKIE_LOGIN_USER_LOGGED_IP,
            date('Y-m-d H:i:s')
        );

        $this->assertTrue($clulSet);
    }

    public function testGetCookieLoginUserDataMethod(): void
    {
        $clud = $this->ur->getCookieLoginUserData(
            self::COOKIE_LOGIN_USER_DATA_LOGIN,
            self::COOKIE_LOGIN_USER_DATA_PASSWORD
        );

        $this->assertEquals(
            self::COOKIE_LOGIN_USER_DATA_ID,
            $clud['user_id']
        );

        $this->assertEquals(
            self::COOKIE_LOGIN_USER_DATA_ADMIN,
            $clud['user_admin']
        );

        $this->assertEquals(
            self::COOKIE_LOGIN_USER_DATA_ACTIVE,
            $clud['user_active']
        );

        $this->assertEquals(
            self::COOKIE_LOGIN_USER_DATA_NAME,
            $clud['user_login']
        );
    }
}
