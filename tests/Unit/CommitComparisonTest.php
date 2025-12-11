<?php

declare(strict_types=1);

use ConduitUI\Commits\Data\Commit;
use ConduitUI\Commits\Data\CommitComparison;

it('can create a commit comparison from array', function () {
    $data = [
        'ahead_by' => 5,
        'behind_by' => 2,
        'status' => 'ahead',
        'commits' => [
            [
                'sha' => 'abc123',
                'commit' => [
                    'message' => 'Test commit',
                    'author' => [
                        'name' => 'Test',
                        'email' => 'test@example.com',
                        'date' => '2025-01-15T10:30:00Z',
                    ],
                    'committer' => [
                        'name' => 'Test',
                        'email' => 'test@example.com',
                        'date' => '2025-01-15T10:30:00Z',
                    ],
                ],
                'parents' => [],
            ],
        ],
        'files' => [
            [
                'filename' => 'test.php',
                'status' => 'modified',
                'additions' => 10,
                'deletions' => 5,
                'changes' => 15,
            ],
        ],
        'base_commit' => ['sha' => 'base123'],
        'merge_base_commit' => ['sha' => 'merge123'],
    ];

    $comparison = CommitComparison::fromArray($data);

    expect($comparison->aheadBy)->toBe(5)
        ->and($comparison->behindBy)->toBe(2)
        ->and($comparison->status)->toBe('ahead')
        ->and($comparison->commits)->toHaveCount(1)
        ->and($comparison->commits->first())->toBeInstanceOf(Commit::class)
        ->and($comparison->files)->toHaveCount(1)
        ->and($comparison->baseCommitSha)->toBe('base123')
        ->and($comparison->mergeBaseCommitSha)->toBe('merge123');
});

it('has status helper methods', function () {
    $ahead = new CommitComparison(
        aheadBy: 5,
        behindBy: 0,
        status: 'ahead',
        commits: collect(),
        files: collect(),
    );

    $behind = new CommitComparison(
        aheadBy: 0,
        behindBy: 3,
        status: 'behind',
        commits: collect(),
        files: collect(),
    );

    $diverged = new CommitComparison(
        aheadBy: 2,
        behindBy: 3,
        status: 'diverged',
        commits: collect(),
        files: collect(),
    );

    $identical = new CommitComparison(
        aheadBy: 0,
        behindBy: 0,
        status: 'identical',
        commits: collect(),
        files: collect(),
    );

    expect($ahead->isAhead())->toBeTrue()
        ->and($ahead->isBehind())->toBeFalse()
        ->and($behind->isBehind())->toBeTrue()
        ->and($diverged->isDiverged())->toBeTrue()
        ->and($identical->isIdentical())->toBeTrue();
});

it('can count total commits and files', function () {
    $comparison = new CommitComparison(
        aheadBy: 3,
        behindBy: 0,
        status: 'ahead',
        commits: collect([
            new \stdClass(),
            new \stdClass(),
            new \stdClass(),
        ]),
        files: collect([
            new \stdClass(),
            new \stdClass(),
        ]),
    );

    expect($comparison->totalCommits())->toBe(3)
        ->and($comparison->totalChangedFiles())->toBe(2);
});
