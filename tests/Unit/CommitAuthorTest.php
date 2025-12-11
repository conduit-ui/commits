<?php

declare(strict_types=1);

use ConduitUI\Commits\Data\CommitAuthor;

it('can create a commit author from array', function () {
    $data = [
        'name' => 'Taylor Otwell',
        'email' => 'taylor@laravel.com',
        'date' => '2025-01-15T10:30:00Z',
    ];

    $author = CommitAuthor::fromArray($data);

    expect($author->name)->toBe('Taylor Otwell')
        ->and($author->email)->toBe('taylor@laravel.com')
        ->and($author->date)->toBeInstanceOf(DateTimeImmutable::class);
});

it('can convert a commit author to array', function () {
    $author = new CommitAuthor(
        name: 'Taylor Otwell',
        email: 'taylor@laravel.com',
        date: new DateTimeImmutable('2025-01-15T10:30:00Z'),
    );

    $array = $author->toArray();

    expect($array)->toHaveKeys(['name', 'email', 'date'])
        ->and($array['name'])->toBe('Taylor Otwell')
        ->and($array['email'])->toBe('taylor@laravel.com');
});
