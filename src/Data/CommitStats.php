<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Data;

final readonly class CommitStats
{
    public function __construct(
        public int $additions,
        public int $deletions,
        public int $total,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            additions: $data['additions'],
            deletions: $data['deletions'],
            total: $data['total'],
        );
    }

    public function toArray(): array
    {
        return [
            'additions' => $this->additions,
            'deletions' => $this->deletions,
            'total' => $this->total,
        ];
    }
}
