<?php

declare(strict_types=1);

namespace Yussuf\Core\Http;

class UploadedFile
{
    public function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly string $tmpName,
        public readonly int $error,
        public readonly int $size,
        public readonly string $extension
    ) {}

    public static function fromArray(array $data): self
    {
        $name = (string)($data['name'] ?? '');
        $type = (string)($data['type'] ?? '');
        $tmpName = (string)($data['tmp_name'] ?? '');
        $error = (int)($data['error'] ?? UPLOAD_ERR_NO_FILE);
        $size = (int)($data['size'] ?? 0);
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return new self(
            name: $name,
            type: $type,
            tmpName: $tmpName,
            error: $error,
            size: $size,
            extension: $extension
        );
    }

    public function hasFile(): bool
    {
        return $this->error !== UPLOAD_ERR_NO_FILE && !empty($this->tmpName);
    }

    public function isValid(): bool
    {
        return $this->error === UPLOAD_ERR_OK && !empty($this->tmpName) && is_uploaded_file($this->tmpName);
    }

    public function toArray(): array
    {
        return [
            'name'     => $this->name,
            'type'     => $this->type,
            'tmp_name' => $this->tmpName,
            'error'    => $this->error,
            'size'     => $this->size,
        ];
    }
}
