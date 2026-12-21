<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function getPerPage(?Request $request = null, int $default = 10): int
    {
        $request = $request ?: request();
        $perPage = (int) $request->input('per_page', $default);
        return in_array($perPage, [10, 25, 50, 100], true) ? $perPage : $default;
    }

    protected function applyTableSearch($query, array $columns, ?Request $request = null): string
    {
        $request = $request ?: request();
        $search = trim((string) $request->input('search', ''));
        if ($search !== '' && !empty($columns)) {
            $query->where(function ($q) use ($columns, $search) {
                foreach ($columns as $idx => $col) {
                    if ($idx === 0) {
                        $q->where($col, 'like', '%' . $search . '%');
                    } else {
                        $q->orWhere($col, 'like', '%' . $search . '%');
                    }
                }
            });
        }
        return $search;
    }

    protected function applyStatusFilter($query, string $column = 'status', ?Request $request = null, array $allowed = ['1', '0']): string
    {
        $request = $request ?: request();
        $status = $request->input('status', '');
        $status = ($status === null) ? '' : trim((string) $status);
        if ($status !== '' && in_array($status, $allowed, true)) {
            $query->where($column, (int) $status);
            return $status;
        }
        return '';
    }
}
