<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Facades;

use ConduitUI\Commits\Data\Commit;
use ConduitUI\Commits\Data\CommitComparison;
use ConduitUI\Commits\Services\CommitsQuery;
use ConduitUI\Commits\Services\CommitsService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;

/**
 * @method static CommitsQuery query()
 * @method static Collection<int, Commit> list(string $repository, ?string $sha = null, ?string $path = null, ?string $author = null, ?string $committer = null, ?string $since = null, ?string $until = null, ?int $perPage = null, ?int $page = null)
 * @method static Collection<int, Commit> for(string $repository)
 * @method static Commit find(string $repository, string $sha)
 * @method static CommitComparison compare(string $repository, string $base, string $head)
 * @method static CommitComparison between(string $repository, string $base, string $head)
 *
 * @see CommitsService
 */
final class Commits extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CommitsService::class;
    }
}
