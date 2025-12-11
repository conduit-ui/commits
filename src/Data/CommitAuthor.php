<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Data;

use DateTimeImmutable;

final readonly class CommitAuthor
{
    public function __construct(
        public string $name,
        public string $email,
        public DateTimeImmutable $date,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            date: new DateTimeImmutable($data['date']),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'date' => $this->date->format('c'),
        ];
    }
}
