<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Default Repository
    |--------------------------------------------------------------------------
    |
    | The default repository to use when making commit requests. This should
    | be in the format 'owner/repo'. You can override this on a per-request
    | basis using the repository() method on the query builder.
    |
    */

    'default_repository' => env('COMMITS_DEFAULT_REPOSITORY'),

    /*
    |--------------------------------------------------------------------------
    | Default Per Page
    |--------------------------------------------------------------------------
    |
    | The default number of commits to return per page when listing commits.
    | This can be overridden on a per-request basis using the perPage()
    | method on the query builder.
    |
    */

    'default_per_page' => env('COMMITS_DEFAULT_PER_PAGE', 30),

];
