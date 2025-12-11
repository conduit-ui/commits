<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Data;

use Illuminate\Support\Collection;

final readonly class CommitComparison
{
    /**
     * @param  Collection<int, Commit>  $commits
     * @param  Collection<int, CommitFile>  $files
     */
    public function __construct(
        public int $aheadBy,
        public int $behindBy,
        public string $status,
        public Collection $commits,
        public Collection $files,
        public ?string $baseCommitSha = null,
        public ?string $mergeBaseCommitSha = null,
        public ?string $htmlUrl = null,
        public ?string $permalinkUrl = null,
        public ?string $diffUrl = null,
        public ?string $patchUrl = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $commits = collect($data['commits'])->map(fn (array $commit) => Commit::fromArray($commit));
        $files = collect($data['files'] ?? [])->map(fn (array $file) => CommitFile::fromArray($file));

        return new self(
            aheadBy: $data['ahead_by'],
            behindBy: $data['behind_by'],
            status: $data['status'],
            commits: $commits,
            files: $files,
            baseCommitSha: $data['base_commit']['sha'] ?? null,
            mergeBaseCommitSha: $data['merge_base_commit']['sha'] ?? null,
            htmlUrl: $data['html_url'] ?? null,
            permalinkUrl: $data['permalink_url'] ?? null,
            diffUrl: $data['diff_url'] ?? null,
            patchUrl: $data['patch_url'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'ahead_by' => $this->aheadBy,
            'behind_by' => $this->behindBy,
            'status' => $this->status,
            'commits' => $this->commits->map(fn (Commit $commit) => $commit->toArray())->toArray(),
            'files' => $this->files->map(fn (CommitFile $file) => $file->toArray())->toArray(),
            'base_commit_sha' => $this->baseCommitSha,
            'merge_base_commit_sha' => $this->mergeBaseCommitSha,
            'html_url' => $this->htmlUrl,
            'permalink_url' => $this->permalinkUrl,
            'diff_url' => $this->diffUrl,
            'patch_url' => $this->patchUrl,
        ];
    }

    public function isAhead(): bool
    {
        return $this->status === 'ahead';
    }

    public function isBehind(): bool
    {
        return $this->status === 'behind';
    }

    public function isDiverged(): bool
    {
        return $this->status === 'diverged';
    }

    public function isIdentical(): bool
    {
        return $this->status === 'identical';
    }

    public function totalChangedFiles(): int
    {
        return $this->files->count();
    }

    public function totalCommits(): int
    {
        return $this->commits->count();
    }
}
