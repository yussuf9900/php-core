<?php

declare(strict_types=1);

namespace Yussuf\Core;

use Yussuf\Core\Http\UploadedFile;

class Request
{
    private array $query;
    private array $post;
    private array $files;
    private array $server;

    public function __construct(array $query = [], array $post = [], array $files = [], array $server = [])
    {
        $this->query = $query;
        $this->post = $post;
        $this->files = $files;
        $this->server = $server;
    }

    public static function fromGlobals(): self
    {
        return new self($_GET, $_POST, $_FILES, $_SERVER);
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function post(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    public function getQueryParams(): array
    {
        return $this->query;
    }

    public function getParsedBody(): array
    {
        return $this->post;
    }

    public function getUploadedFiles(): array
    {
        return $this->files;
    }

    public function file(string $key): ?UploadedFile
    {
        if (!isset($this->files[$key]) || !is_array($this->files[$key])) {
            return null;
        }

        return UploadedFile::fromArray($this->files[$key]);
    }

    public function getMethod(): string
    {
        return strtoupper((string)($this->server['REQUEST_METHOD'] ?? 'GET'));
    }

    public function isPost(): bool
    {
        return $this->getMethod() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->getMethod() === 'GET';
    }

    public function getUri(): string
    {
        return (string)($this->server['REQUEST_URI'] ?? '/');
    }
}
