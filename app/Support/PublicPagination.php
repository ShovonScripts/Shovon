<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;

class PublicPagination
{
    /**
     * Shape a Laravel LengthAwarePaginator into props for <x-public.pagination>.
     *
     * @param  LengthAwarePaginator<int, mixed>  $paginator
     * @return array{
     *     currentPage: int,
     *     lastPage: int,
     *     prevUrl: ?string,
     *     nextUrl: ?string,
     *     pages: array<int, array{number: int, url: string, current: bool}>,
     * }
     */
    public static function fromPaginator(LengthAwarePaginator $paginator): array
    {
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = [];

        if ($last > 1) {
            for ($i = 1; $i <= $last; $i++) {
                $pages[] = [
                    'number' => $i,
                    'url' => $paginator->url($i),
                    'current' => $i === $current,
                ];
            }
        }

        return [
            'currentPage' => $current,
            'lastPage' => $last,
            'prevUrl' => $paginator->previousPageUrl(),
            'nextUrl' => $paginator->nextPageUrl(),
            'pages' => $pages,
        ];
    }
}
