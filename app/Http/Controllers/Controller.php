<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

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

    /**
     * Filter a query by company_id ('', 'global', or numeric company id) and return the normalized filter value.
     */
    protected function applyCompanyFilter($query, string $column = 'company_id', ?Request $request = null, string $default = ''): string
    {
        $request = $request ?: request();
        $raw = $request->exists('company_id') ? $request->input('company_id', '') : $default;
        $companyId = ($raw === null) ? '' : trim((string) $raw);
        if ($companyId === 'global') {
            $query->whereNull($column);
            return 'global';
        }
        if ($companyId !== '') {
            $query->where($column, $companyId);
            return $companyId;
        }
        return '';
    }

    /**
     * Build standard dropdown options for Super Admin company filters.
     */
    protected function getCompanyFilterOptions(bool $includeGlobal = true): array
    {
        $options = ['' => 'All Companies'];
        if ($includeGlobal) {
            $options['global'] = 'Syncora Admin';
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('companies')) {
            foreach (\App\Models\Company::orderBy('name', 'ASC')->get(['id', 'name']) as $company) {
                $options[(string) $company->id] = $company->name;
            }
        }
        return $options;
    }

    /**
     * Validate an uploaded image restricted strictly to JPG, PNG, GIF, and BMP formats.
     */
    protected function validateCompanyIconRequest(Request $request, string $field = 'logo', bool $required = false, ?string $redirectRoute = null, string $itemLabel = 'company icon image')
    {
        $rule = ($required ? 'required' : 'nullable') . '|file|mimes:jpg,jpeg,png,gif,bmp';
        $validator = Validator::make($request->all(), [
            $field => $rule,
        ], [
            $field . '.required' => 'Please select a ' . $itemLabel . ' (JPG, PNG, GIF, BMP).',
            $field . '.file' => 'Please select a valid ' . $itemLabel . ' (JPG, PNG, GIF, BMP).',
            $field . '.mimes' => 'Only JPG, PNG, GIF, BMP files are allowed.',
        ]);

        if ($validator->fails()) {
            toastr()->error($validator->errors()->first($field));
            $redirect = $redirectRoute ? redirect()->route($redirectRoute) : back()->withInput();
            return $redirect->withErrors($validator);
        }

        return null;
    }

    /**
     * Store a validated image and its thumbnail, cleaning up any previous image files.
     */
    protected function storeCompanyIconFile($image, ?string $existingLogo = null, string $subDir = 'company'): ?string
    {
        $extension = strtolower($image->getClientOriginalExtension());
        $fileName = time() . '.' . $extension;
        $thumbDir = public_path('/uploads/' . $subDir . '/thumbnail');
        $mainDir = public_path('/uploads/' . $subDir);

        try {
            $img = Image::make($image->getRealPath());
            $img->resize(100, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($thumbDir . '/' . $fileName);

            $image->move($mainDir, $fileName);
        } catch (\Throwable $e) {
            if (file_exists($thumbDir . '/' . $fileName)) {
                @unlink($thumbDir . '/' . $fileName);
            }
            return null;
        }

        if ($existingLogo) {
            if (file_exists(public_path('uploads/' . $subDir . '/' . $existingLogo))) {
                @unlink(public_path('uploads/' . $subDir . '/' . $existingLogo));
            }
            if (file_exists(public_path('uploads/' . $subDir . '/thumbnail/' . $existingLogo))) {
                @unlink(public_path('uploads/' . $subDir . '/thumbnail/' . $existingLogo));
            }
        }

        return $fileName;
    }
}
