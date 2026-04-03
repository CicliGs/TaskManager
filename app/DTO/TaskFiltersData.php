<?php

declare(strict_types=1);

namespace App\DTO;

/**
 * Task list filters payload.
 */
final readonly class TaskFiltersData
{
    public function __construct(
        public ?string $search,
        public ?string $status
    ) {}

    /**
     * @param  array{search?: string|null, status?: string|null}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            search: $data['search'] ?? null,
            status: $data['status'] ?? null
        );
    }

    /**
     * @return array{search?: string|null, status?: string|null}
     */
    public function toArray(): array
    {
        return array_filter(
            [
                'search' => $this->search,
                'status' => $this->status,
            ],
            static fn (?string $value): bool => $value !== null && $value !== ''
        );
    }
}
