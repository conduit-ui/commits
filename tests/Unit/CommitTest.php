<?php

declare(strict_types=1);

use ConduitUI\Commits\Data\Commit;
use ConduitUI\Commits\Data\CommitAuthor;
use ConduitUI\Commits\Data\CommitFile;
use ConduitUI\Commits\Data\CommitStats;

it('can create a commit from array', function () {
    $data = [
        'sha' => 'abc123def456',
        'commit' => [
            'message' => 'Initial commit',
            'author' => [
                'name' => 'Taylor Otwell',
                'email' => 'taylor@laravel.com',
                'date' => '2025-01-15T10:30:00Z',
            ],
            'committer' => [
                'name' => 'Taylor Otwell',
                'email' => 'taylor@laravel.com',
                'date' => '2025-01-15T10:30:00Z',
            ],
        ],
        'parents' => [
            ['sha' => 'parent123'],
        ],
        'stats' => [
            'additions' => 100,
            'deletions' => 50,
            'total' => 150,
        ],
        'files' => [
            [
                'filename' => 'test.php',
                'status' => 'added',
                'additions' => 100,
                'deletions' => 0,
                'changes' => 100,
            ],
        ],
        'html_url' => 'https://github.com/laravel/framework/commit/abc123',
    ];

    $commit = Commit::fromArray($data);

    expect($commit->sha)->toBe('abc123def456')
        ->and($commit->message)->toBe('Initial commit')
        ->and($commit->author)->toBeInstanceOf(CommitAuthor::class)
        ->and($commit->committer)->toBeInstanceOf(CommitAuthor::class)
        ->and($commit->parents)->toBe(['parent123'])
        ->and($commit->stats)->toBeInstanceOf(CommitStats::class)
        ->and($commit->files)->toHaveCount(1)
        ->and($commit->files->first())->toBeInstanceOf(CommitFile::class);
});

it('can get short sha', function () {
    $commit = new Commit(
        sha: 'abc123def456',
        message: 'Test',
        author: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        committer: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        parents: [],
    );

    expect($commit->shortSha())->toBe('abc123d')
        ->and($commit->shortSha(10))->toBe('abc123def4');
});

it('can check if commit has files', function () {
    $withFiles = new Commit(
        sha: 'abc123',
        message: 'Test',
        author: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        committer: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        parents: [],
        files: collect([
            new CommitFile('test.php', 'added', 10, 0, 10),
        ]),
    );

    $withoutFiles = new Commit(
        sha: 'abc123',
        message: 'Test',
        author: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        committer: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        parents: [],
    );

    expect($withFiles->hasFiles())->toBeTrue()
        ->and($withoutFiles->hasFiles())->toBeFalse();
});

it('can check if sha is parent', function () {
    $commit = new Commit(
        sha: 'abc123',
        message: 'Test',
        author: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        committer: new CommitAuthor('Test', 'test@example.com', new DateTimeImmutable()),
        parents: ['parent123', 'parent456'],
    );

    expect($commit->isParent('parent123'))->toBeTrue()
        ->and($commit->isParent('parent456'))->toBeTrue()
        ->and($commit->isParent('notparent'))->toBeFalse();
});
