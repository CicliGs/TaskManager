<?php

declare(strict_types=1);

namespace App\DTO;

/**
 * Task payload for create/update operations.
 */
final readonly class TaskData
{
    public function __construct(
        public string $title,
        public ?string $description,
        public string $status
    ) {}

    /**
     * @param  array{title: string, description?: string|null, status: string}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            status: $data['status']
        );
    }

    /**
     * @return array{title: string, description?: string|null, status: string}
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }
}
