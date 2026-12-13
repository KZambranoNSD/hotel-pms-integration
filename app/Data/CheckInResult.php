<?php

namespace App\Data;

final readonly class CheckInResult
{
    public function __construct(
        public string $id,
        public string $status,
        public string $checkedInAt,
    ) {}

    /**
     * @return array{id: string, status: string, checked_in_at: string}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'checked_in_at' => $this->checkedInAt,
        ];
    }
}
