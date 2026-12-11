<?php

declare(strict_types=1);

namespace App\Tests\Validator;

use App\Core\CsrfToken;
use App\Validator\MainPageValidator;
use PHPUnit\Framework\TestCase;

class MainPageValidatorTest extends TestCase
{
    private const string SET_UP_TOKEN = '1234567890';

    private const string REGULAR_NAME = 'Name';
    private const string EMPTY_NAME = '';
    private const string TOO_LONG_NAME = '123456789012345678901';

    protected readonly string $token;
    protected readonly CsrfToken $csrfToken;
    protected readonly MainPageValidator $validator;

    public function setUp(): void
    {
        $this->token = self::SET_UP_TOKEN;

        $this->csrfToken = $this->createMock(CsrfToken::class);
        $this->csrfToken->expects($this->once())
                        ->method('receiveToken')
                        ->will($this->returnValue($this->token));

        $this->validator = new MainPageValidator($this->csrfToken);
    }

    public function testRegularNameParameterIsValid(): void
    {
        $this->validator->validate([
            self::REGULAR_NAME,
            $this->token
        ]);

        $valid = $this->validator->isValid();

        $this->assertTrue($valid);
    }

    public function testEmptyNameParameterIsNotValid(): void
    {
        $this->validator->validate([
            self::EMPTY_NAME,
            $this->token
        ]);

        $valid = $this->validator->isValid();

        $this->assertFalse($valid);
    }

    public function testTooLongNameParameterIsNotValid(): void
    {
        $this->validator->validate([
            self::TOO_LONG_NAME,
            $this->token
        ]);

        $valid = $this->validator->isValid();

        $this->assertFalse($valid);
    }
}
