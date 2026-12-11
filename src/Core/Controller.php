<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\{
    Cache,
    Config,
    CsrfToken,
    Data,
    Email,
    Html,
    Key,
    Manager
};

abstract class Controller
{
    protected ?Config $config = null;
    protected ?Cache $cache = null;
    protected ?Data $data = null;
    protected ?Key $key = null;
    protected ?Email $email = null;
    protected ?Html $html = null;
    protected ?CsrfToken $csrfToken = null;
    protected array $database = [];
    protected array $manager = [];
    private readonly array $redirects;

    public function __construct()
    {
        $this->redirects = require REDIRECTS_FILE;
    }

    public function getConfig(): Config
    {
        return $this->config ??= new Config();
    }

    public function getCache(): Cache
    {
        return $this->cache ??= new Cache();
    }

    public function getData(): Data
    {
        return $this->data ??= new Data();
    }

    public function getKey(): Key
    {
        return $this->key ??= new Key();
    }

    public function getEmail(): Email
    {
        return $this->email ??= new Email();
    }

    public function getHtml(): Html
    {
        return $this->html ??= new Html();
    }

    public function getCsrfToken(): CsrfToken
    {
        return $this->csrfToken ??= new CsrfToken();
    }

    public function setManager(string $name = DEFAULT_DATABASE_NAME): void
    {
        if (!isset($this->manager[$name])) {
            $class = CORE_NAMESPACE . DEFAULT_DATABASE_CLASS;

            $this->database[$name] = new $class($name);
            $this->manager[$name] = new Manager($this->database[$name]);

            $this->database[$name]->connect();
        }
    }

    public function getManager(string $name = DEFAULT_DATABASE_NAME): Manager
    {
        $this->setManager($name);

        return $this->manager[$name];
    }

    public function redirectToRoute(string $route): array
    {
        if (isset($this->redirects[$route])) {
            $path = $this->redirects[$route];
        } else {
            $path = '/';
        }

        return ['redirection' => true, 'path' => $path];
    }
}
