<?php

namespace DonorNexa\Core;

class Pagination
{
    public int $total;
    public int $perPage;
    public int $pages;
    public int $page;
    public int $offset;

    public function __construct(int $total, int $perPage = 10)
    {
        $this->total   = $total;
        $this->perPage = $perPage;
        $this->pages   = max(1, (int) ceil($total / $perPage));
        $this->page    = min(max(1, (int) ($_GET['page'] ?? 1)), $this->pages);
        $this->offset  = ($this->page - 1) * $perPage;
    }

    public function link(int $page): string
    {
        $query = $_GET;
        $query['page'] = $page;

        return '?' . http_build_query($query);
    }

    public static function sortBy(array $allowed, string $default, string $defaultDir = 'DESC'): array
    {
        $key = (string) ($_GET['sort'] ?? $default);

        if (!isset($allowed[$key])) {
            $key = $default;
        }

        $dir = strtoupper((string) ($_GET['dir'] ?? $defaultDir)) === 'ASC' ? 'ASC' : 'DESC';

        return [$allowed[$key], $dir, $key];
    }
}