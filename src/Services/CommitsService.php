<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Services;

use ConduitUI\Commits\Data\Commit;
use ConduitUI\Commits\Data\CommitComparison;
use ConduitUI\Connector\GitHub;
use Illuminate\Support\Collection;

final class CommitsService
{
    public function __construct(
        protected readonly GitHub $github,
    ) {
    }

    /**
     * Create a new query builder instance.
     */
    public function query(): CommitsQuery
    {
        return new CommitsQuery($this);
    }

    /**
     * Get commits for a repository.
     *
     * @return Collection<int, Commit>
     */
    public function list(
        string $repository,
        ?string $sha = null,
        ?string $path = null,
        ?string $author = null,
        ?string $committer = null,
        ?string $since = null,
        ?string $until = null,
        ?int $perPage = null,
        ?int $page = null,
    ): Collection {
        [$owner, $repo] = $this->parseRepository($repository);

        $params = array_filter([
            'sha' => $sha,
            'path' => $path,
            'author' => $author,
            'committer' => $committer,
            'since' => $since,
            'until' => $until,
            'per_page' => $perPage,
            'page' => $page,
        ], fn ($value) => $value !== null);

        $response = $this->github
            ->get("/repos/{$owner}/{$repo}/commits", $params)
            ->json();

        return collect($response)->map(fn (array $commit) => Commit::fromArray($commit));
    }

    /**
     * Fluent method for getting commits for a repository.
     *
     * @return Collection<int, Commit>
     */
    public function for(string $repository): Collection
    {
        return $this->list($repository);
    }

    /**
     * Get a single commit.
     */
    public function find(string $repository, string $sha): Commit
    {
        [$owner, $repo] = $this->parseRepository($repository);

        $response = $this->github
            ->get("/repos/{$owner}/{$repo}/commits/{$sha}")
            ->json();

        return Commit::fromArray($response);
    }

    /**
     * Compare two commits.
     */
    public function compare(string $repository, string $base, string $head): CommitComparison
    {
        [$owner, $repo] = $this->parseRepository($repository);

        $response = $this->github
            ->get("/repos/{$owner}/{$repo}/compare/{$base}...{$head}")
            ->json();

        return CommitComparison::fromArray($response);
    }

    /**
     * Alias for compare method.
     */
    public function between(string $repository, string $base, string $head): CommitComparison
    {
        return $this->compare($repository, $base, $head);
    }

    /**
     * Parse repository string into owner and repo.
     *
     * @return array{0: string, 1: string}
     */
    protected function parseRepository(string $repository): array
    {
        $parts = explode('/', $repository);

        if (count($parts) !== 2) {
            throw new \InvalidArgumentException("Invalid repository format. Expected 'owner/repo', got '{$repository}'");
        }

        return $parts;
    }
}
