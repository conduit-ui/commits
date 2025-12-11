<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Services;

use ConduitUI\Commits\Data\Commit;
use Illuminate\Support\Collection;

final class CommitsQuery
{
    protected ?string $repository = null;

    protected ?string $sha = null;

    protected ?string $path = null;

    protected ?string $author = null;

    protected ?string $committer = null;

    protected ?string $since = null;

    protected ?string $until = null;

    protected ?int $perPage = null;

    protected ?int $page = null;

    public function __construct(
        protected readonly CommitsService $service,
    ) {
    }

    public function repository(string $repository): self
    {
        $this->repository = $repository;

        return $this;
    }

    public function branch(string $sha): self
    {
        $this->sha = $sha;

        return $this;
    }

    public function sha(string $sha): self
    {
        return $this->branch($sha);
    }

    public function path(string $path): self
    {
        $this->path = $path;

        return $this;
    }

    public function author(string $author): self
    {
        $this->author = $author;

        return $this;
    }

    public function committer(string $committer): self
    {
        $this->committer = $committer;

        return $this;
    }

    public function since(string $since): self
    {
        $this->since = $since;

        return $this;
    }

    public function until(string $until): self
    {
        $this->until = $until;

        return $this;
    }

    public function perPage(int $perPage): self
    {
        $this->perPage = $perPage;

        return $this;
    }

    public function take(int $count): self
    {
        return $this->perPage($count);
    }

    public function page(int $page): self
    {
        $this->page = $page;

        return $this;
    }

    /**
     * @return Collection<int, Commit>
     */
    public function get(): Collection
    {
        if ($this->repository === null) {
            throw new \InvalidArgumentException('Repository is required');
        }

        return $this->service->list(
            repository: $this->repository,
            sha: $this->sha,
            path: $this->path,
            author: $this->author,
            committer: $this->committer,
            since: $this->since,
            until: $this->until,
            perPage: $this->perPage,
            page: $this->page,
        );
    }

    public function first(): ?Commit
    {
        return $this->take(1)->get()->first();
    }

    protected function toArray(): array
    {
        return array_filter([
            'sha' => $this->sha,
            'path' => $this->path,
            'author' => $this->author,
            'committer' => $this->committer,
            'since' => $this->since,
            'until' => $this->until,
            'per_page' => $this->perPage,
            'page' => $this->page,
        ], fn ($value) => $value !== null);
    }
}
