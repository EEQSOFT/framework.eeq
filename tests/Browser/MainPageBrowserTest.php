<?php

declare(strict_types=1);

namespace App\Tests\Browser;

use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Panther\PantherTestCase;

class MainPageBrowserTest extends PantherTestCase
{
    private const string MAIN_PAGE_TITLE = '<title>'
        . 'EEQ Framework from EEQSOFT'
        . '</title>';

    private const string POLISH_MAIN_PAGE_TITLE = '<title>'
        . 'EEQ Framework od EEQSOFT'
        . '</title>';

    private const string MAIN_PAGE_MENU_LINK = 'Angielski';
    private const string MAIN_PAGE_FORM_BUTTON = 'Confirm';
    private const string MAIN_PAGE_FORM_NAME = 'ADMIN';
    private const string MAIN_PAGE_FORM_INFO = 'Welcome, Admin!';

    private const string POLISH_MAIN_PAGE_MENU_LINK = 'Polish';
    private const string POLISH_MAIN_PAGE_FORM_BUTTON = 'Potwierdź';
    private const string POLISH_MAIN_PAGE_FORM_NAME = 'USER';
    private const string POLISH_MAIN_PAGE_FORM_INFO = 'Witamy, User!';

    protected readonly HttpBrowser $browser;

    public function setUp(): void
    {
        $this->browser = new HttpBrowser(HttpClient::create());
    }

    public function testMainPageStatusCode(): void
    {
        $this->browser->request('GET', '/');
        $response = $this->browser->getResponse();
        $statusCode = $response->getStatusCode();

        $this->assertEquals(200, $statusCode);
    }

    public function testPolishMainPageStatusCode(): void
    {
        $this->browser->request('GET', '/pl/');
        $response = $this->browser->getResponse();
        $statusCode = $response->getStatusCode();

        $this->assertEquals(200, $statusCode);
    }

    public function testMainPageTitle(): void
    {
        $this->browser->request('GET', '/');
        $response = $this->browser->getResponse();

        $this->assertStringContainsString(
            self::MAIN_PAGE_TITLE,
            (string) $response
        );
    }

    public function testPolishMainPageTitle(): void
    {
        $this->browser->request('GET', '/pl/');
        $response = $this->browser->getResponse();

        $this->assertStringContainsString(
            self::POLISH_MAIN_PAGE_TITLE,
            (string) $response
        );
    }

    public function testMainPageLinkAndForm(): void
    {
        $this->browser->request('GET', '/pl/');
        $this->browser->clickLink(self::MAIN_PAGE_MENU_LINK);
        $this->browser->submitForm(
            self::MAIN_PAGE_FORM_BUTTON,
            ['name' => self::MAIN_PAGE_FORM_NAME]
        );

        $response = $this->browser->getResponse();

        $this->assertStringContainsString(
            self::MAIN_PAGE_FORM_INFO,
            (string) $response
        );
    }

    public function testPolishMainPageLinkAndForm(): void
    {
        $this->browser->request('GET', '/');
        $this->browser->clickLink(self::POLISH_MAIN_PAGE_MENU_LINK);
        $this->browser->submitForm(
            self::POLISH_MAIN_PAGE_FORM_BUTTON,
            ['name' => self::POLISH_MAIN_PAGE_FORM_NAME]
        );

        $response = $this->browser->getResponse();

        $this->assertStringContainsString(
            self::POLISH_MAIN_PAGE_FORM_INFO,
            (string) $response
        );
    }
}
