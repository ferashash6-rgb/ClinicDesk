<?php

/**
 * Paginator – Reusable Pagination Logic
 *
 * Usage in controller:
 *   $total     = $model->countFiltered(...);
 *   $paginator = new Paginator($total, ITEMS_PER_PAGE, $currentPage);
 *   $records   = $model->getAll($paginator->offset(), ITEMS_PER_PAGE, ...);
 *
 * Usage in view:
 *   <?= $paginator->render() ?>
 */
class Paginator
{
    private int $totalItems;
    private int $perPage;
    private int $currentPage;
    private int $totalPages;

    public function __construct(int $totalItems, int $perPage, int $currentPage)
    {
        $this->totalItems  = max(0, $totalItems);
        $this->perPage     = max(1, $perPage);
        $this->totalPages  = (int) ceil($this->totalItems / $this->perPage);
        $this->currentPage = max(1, min($currentPage, max(1, $this->totalPages)));
    }

    // ─── offset ──────────────────────────────────────────────────
    // Used directly in: LIMIT ? OFFSET ? prepared statement
    public function offset(): int
    {
        return ($this->currentPage - 1) * $this->perPage;
    }

    // ─── totalPages ──────────────────────────────────────────────
    public function totalPages(): int
    {
        return $this->totalPages;
    }

    // ─── currentPage ─────────────────────────────────────────────
    public function currentPage(): int
    {
        return $this->currentPage;
    }

    // ─── hasPrev / hasNext ───────────────────────────────────────
    public function hasPrev(): bool
    {
        return $this->currentPage > 1;
    }

    public function hasNext(): bool
    {
        return $this->currentPage < $this->totalPages;
    }

    // ─── hasPages ────────────────────────────────────────────────
    public function hasPages(): bool
    {
        return $this->totalPages > 1;
    }

    // ─── info ────────────────────────────────────────────────────
    public function info(): string
    {
        if ($this->totalItems === 0) return 'No records found.';

        $from = $this->offset() + 1;
        $to   = min($this->currentPage * $this->perPage, $this->totalItems);

        return "Showing {$from}–{$to} of {$this->totalItems}";
    }

    // ─── render ──────────────────────────────────────────────────
    /**
     * Renders Bootstrap 4 pagination — keeps all current GET params
     * except p (page number) so filters are preserved across pages.
     */
    public function render(): string
    {
        if (!$this->hasPages()) return '';

        // Build base URL preserving existing query string except 'p'
        $params = $_GET;
        unset($params['p']);
        $base = BASE_URL . '/index.php?' . http_build_query($params) . '&p=';

        $html  = '<nav><ul class="pagination pagination-sm justify-content-center mb-0">';

        // Previous
        if ($this->hasPrev()) {
            $html .= '<li class="page-item"><a class="page-link" href="' . $base . ($this->currentPage - 1) . '">&laquo;</a></li>';
        } else {
            $html .= '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
        }

        // Page numbers with ellipsis
        foreach ($this->pageRange() as $page) {
            if ($page === '...') {
                $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
            } elseif ($page === $this->currentPage) {
                $html .= '<li class="page-item active"><span class="page-link">' . $page . '</span></li>';
            } else {
                $html .= '<li class="page-item"><a class="page-link" href="' . $base . $page . '">' . $page . '</a></li>';
            }
        }

        // Next
        if ($this->hasNext()) {
            $html .= '<li class="page-item"><a class="page-link" href="' . $base . ($this->currentPage + 1) . '">&raquo;</a></li>';
        } else {
            $html .= '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
        }

        $html .= '</ul></nav>';

        return $html;
    }

    // ─── pageRange ───────────────────────────────────────────────
    private function pageRange(): array
    {
        $range = [];
        $range[] = 1;

        $start = max(2, $this->currentPage - 2);
        $end   = min($this->totalPages - 1, $this->currentPage + 2);

        if ($start > 2)                    $range[] = '...';
        for ($i = $start; $i <= $end; $i++) $range[] = $i;
        if ($end < $this->totalPages - 1)  $range[] = '...';

        if ($this->totalPages > 1) $range[] = $this->totalPages;

        return $range;
    }
}
