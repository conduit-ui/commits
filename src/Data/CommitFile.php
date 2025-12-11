<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Data;

final readonly class CommitFile
{
    public function __construct(
        public string $filename,
        public string $status,
        public int $additions,
        public int $deletions,
        public int $changes,
        public ?string $patch = null,
        public ?string $blobUrl = null,
        public ?string $rawUrl = null,
        public ?string $contentsUrl = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            filename: $data['filename'],
            status: $data['status'],
            additions: $data['additions'],
            deletions: $data['deletions'],
            changes: $data['changes'],
            patch: $data['patch'] ?? null,
            blobUrl: $data['blob_url'] ?? null,
            rawUrl: $data['raw_url'] ?? null,
            contentsUrl: $data['contents_url'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'filename' => $this->filename,
            'status' => $this->status,
            'additions' => $this->additions,
            'deletions' => $this->deletions,
            'changes' => $this->changes,
            'patch' => $this->patch,
            'blob_url' => $this->blobUrl,
            'raw_url' => $this->rawUrl,
            'contents_url' => $this->contentsUrl,
        ];
    }

    public function isAdded(): bool
    {
        return $this->status === 'added';
    }

    public function isModified(): bool
    {
        return $this->status === 'modified';
    }

    public function isRemoved(): bool
    {
        return $this->status === 'removed';
    }

    public function isRenamed(): bool
    {
        return $this->status === 'renamed';
    }
}
