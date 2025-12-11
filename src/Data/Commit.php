<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Data;

use Illuminate\Support\Collection;

final readonly class Commit
{
    /**
     * @param  Collection<int, CommitFile>  $files
     * @param  array<int, string>  $parents
     */
    public function __construct(
        public string $sha,
        public string $message,
        public CommitAuthor $author,
        public CommitAuthor $committer,
        public array $parents,
        public ?CommitStats $stats = null,
        public ?Collection $files = null,
        public ?string $htmlUrl = null,
        public ?string $commentsUrl = null,
        public ?string $url = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $files = isset($data['files'])
            ? collect($data['files'])->map(fn (array $file) => CommitFile::fromArray($file))
            : null;

        return new self(
            sha: $data['sha'],
            message: $data['commit']['message'],
            author: CommitAuthor::fromArray($data['commit']['author']),
            committer: CommitAuthor::fromArray($data['commit']['committer']),
            parents: array_map(fn (array $parent) => $parent['sha'], $data['parents'] ?? []),
            stats: isset($data['stats']) ? CommitStats::fromArray($data['stats']) : null,
            files: $files,
            htmlUrl: $data['html_url'] ?? null,
            commentsUrl: $data['comments_url'] ?? null,
            url: $data['url'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'sha' => $this->sha,
            'message' => $this->message,
            'author' => $this->author->toArray(),
            'committer' => $this->committer->toArray(),
            'parents' => $this->parents,
            'stats' => $this->stats?->toArray(),
            'files' => $this->files?->map(fn (CommitFile $file) => $file->toArray())->toArray(),
            'html_url' => $this->htmlUrl,
            'comments_url' => $this->commentsUrl,
            'url' => $this->url,
        ];
    }

    public function shortSha(int $length = 7): string
    {
        return substr($this->sha, 0, $length);
    }

    public function hasFiles(): bool
    {
        return $this->files !== null && $this->files->isNotEmpty();
    }

    public function hasStats(): bool
    {
        return $this->stats !== null;
    }

    public function isParent(string $sha): bool
    {
        return in_array($sha, $this->parents, true);
    }
}
