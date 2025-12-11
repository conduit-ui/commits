<?php

declare(strict_types=1);

use ConduitUI\Commits\Data\CommitFile;

it('can create a commit file from array', function () {
    $data = [
        'filename' => 'src/Model.php',
        'status' => 'modified',
        'additions' => 10,
        'deletions' => 5,
        'changes' => 15,
        'patch' => '@@ -1,3 +1,4 @@',
        'blob_url' => 'https://github.com/laravel/framework/blob/abc123/src/Model.php',
        'raw_url' => 'https://github.com/laravel/framework/raw/abc123/src/Model.php',
        'contents_url' => 'https://api.github.com/repos/laravel/framework/contents/src/Model.php',
    ];

    $file = CommitFile::fromArray($data);

    expect($file->filename)->toBe('src/Model.php')
        ->and($file->status)->toBe('modified')
        ->and($file->additions)->toBe(10)
        ->and($file->deletions)->toBe(5)
        ->and($file->changes)->toBe(15)
        ->and($file->patch)->toBe('@@ -1,3 +1,4 @@');
});

it('has status helper methods', function () {
    $added = new CommitFile(
        filename: 'test.php',
        status: 'added',
        additions: 10,
        deletions: 0,
        changes: 10,
    );

    $modified = new CommitFile(
        filename: 'test.php',
        status: 'modified',
        additions: 5,
        deletions: 3,
        changes: 8,
    );

    $removed = new CommitFile(
        filename: 'test.php',
        status: 'removed',
        additions: 0,
        deletions: 10,
        changes: 10,
    );

    $renamed = new CommitFile(
        filename: 'test.php',
        status: 'renamed',
        additions: 0,
        deletions: 0,
        changes: 0,
    );

    expect($added->isAdded())->toBeTrue()
        ->and($added->isModified())->toBeFalse()
        ->and($modified->isModified())->toBeTrue()
        ->and($modified->isAdded())->toBeFalse()
        ->and($removed->isRemoved())->toBeTrue()
        ->and($renamed->isRenamed())->toBeTrue();
});
