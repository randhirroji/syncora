<?php

namespace App\Http\Controllers;

use App\Models\Page_placeholder;
use Illuminate\Http\Request;

class Page_placeholderController extends Controller
{
    /**
     * Redirect non-super-admin users away from the global CMS placeholder manager.
     */
    private function denyIfNotSuperAdmin()
    {
        $userType = session()->get('pmz_user_type');
        if ($userType !== 'super_admin') {
            toastr()->warning('Unauthorized access.');
            if ($userType === 'company') {
                return redirect()->route('dashboard.company');
            }
            if ($userType === 'user') {
                return redirect()->route('dashboard.user');
            }
            return redirect()->route('login');
        }

        return null;
    }

    public function list(Request $request)
    {
        if ($redirect = $this->denyIfNotSuperAdmin()) {
            return $redirect;
        }

        Page_placeholder::ensureTableExists();

        $baseQuery = Page_placeholder::query();

        $data = [];
        $data['total_count'] = (clone $baseQuery)->count();
        $data['active_count'] = (clone $baseQuery)->where('status', 1)->count();
        $data['inactive_count'] = (clone $baseQuery)->where('status', 0)->count();
        $data['new_this_month'] = (clone $baseQuery)->where('created_at', '>=', now()->startOfMonth())->count();
        $data['recently_added'] = $data['new_this_month'];

        $pageFilter = trim((string) $request->input('page_url', ''));
        $pageRows = Page_placeholder::select(['page_url', 'page_name'])
            ->orderBy('page_url', 'ASC')
            ->get()
            ->unique('page_url');

        $pageOptions = ['' => 'All Pages'];
        foreach ($pageRows as $pRow) {
            $label = trim((string) $pRow->page_name) !== ''
                ? $pRow->page_name . ' (' . $pRow->page_url . ')'
                : $pRow->page_url;
            $pageOptions[$pRow->page_url] = $label;
        }
        $data['page_options'] = $pageOptions;
        $data['page_url'] = $pageFilter;

        $query = Page_placeholder::query()->orderBy('page_url', 'ASC')->orderBy('id', 'DESC');
        if ($pageFilter !== '') {
            $query->where('page_url', Page_placeholder::normalizePageUrl($pageFilter));
        }

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['page_name', 'page_url', 'field_key', 'field_label', 'placeholder_text'], $request);

        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;

        return view('page_placeholder.list', $data);
    }

    public function add()
    {
        if ($redirect = $this->denyIfNotSuperAdmin()) {
            return $redirect;
        }

        Page_placeholder::ensureTableExists();

        return view('page_placeholder.add');
    }

    public function save(Request $request)
    {
        if ($redirect = $this->denyIfNotSuperAdmin()) {
            return $redirect;
        }

        Page_placeholder::ensureTableExists();

        $request->validate([
            'page_url' => 'required|string|max:255',
            'field_key' => 'required|string|max:255',
            'placeholder_text' => 'required|string|max:500',
            'status' => 'nullable|in:0,1',
        ]);

        $normalizedUrl = Page_placeholder::normalizePageUrl($request->page_url);
        $fieldKey = trim((string) $request->field_key);

        $exists = Page_placeholder::where('page_url', $normalizedUrl)
            ->where('field_key', $fieldKey)
            ->first();

        if ($exists) {
            toastr()->warning('Placeholder already exists for this page and field.');
            return back()->withInput();
        }

        Page_placeholder::create([
            'page_name' => $request->filled('page_name') ? trim((string) $request->page_name) : null,
            'page_url' => $normalizedUrl,
            'field_key' => $fieldKey,
            'field_label' => $request->filled('field_label') ? trim((string) $request->field_label) : null,
            'placeholder_text' => (string) $request->placeholder_text,
            'status' => $request->input('status', 1),
        ]);

        toastr()->success('Page placeholder added successfully.');
        return redirect()->route('page_placeholder');
    }

    public function edit(Request $request)
    {
        if ($redirect = $this->denyIfNotSuperAdmin()) {
            return $redirect;
        }

        Page_placeholder::ensureTableExists();

        $details = Page_placeholder::where('id', $request->id)->first();
        if (!$details) {
            toastr()->warning('Page placeholder not found.');
            return redirect()->route('page_placeholder');
        }

        return view('page_placeholder.edit', ['details' => $details]);
    }

    public function update(Request $request)
    {
        if ($redirect = $this->denyIfNotSuperAdmin()) {
            return $redirect;
        }

        Page_placeholder::ensureTableExists();

        $request->validate([
            'id' => 'required|integer',
            'page_url' => 'required|string|max:255',
            'field_key' => 'required|string|max:255',
            'placeholder_text' => 'required|string|max:500',
            'status' => 'nullable|in:0,1',
        ]);

        $record = Page_placeholder::where('id', $request->id)->first();
        if (!$record) {
            toastr()->warning('Page placeholder not found.');
            return redirect()->route('page_placeholder');
        }

        $normalizedUrl = Page_placeholder::normalizePageUrl($request->page_url);
        $fieldKey = trim((string) $request->field_key);

        $duplicate = Page_placeholder::where('page_url', $normalizedUrl)
            ->where('field_key', $fieldKey)
            ->where('id', '!=', $record->id)
            ->first();

        if ($duplicate) {
            toastr()->warning('Placeholder already exists for this page and field.');
            return back()->withInput();
        }

        $record->update([
            'page_name' => $request->filled('page_name') ? trim((string) $request->page_name) : null,
            'page_url' => $normalizedUrl,
            'field_key' => $fieldKey,
            'field_label' => $request->filled('field_label') ? trim((string) $request->field_label) : null,
            'placeholder_text' => (string) $request->placeholder_text,
            'status' => $request->input('status', 1),
        ]);

        toastr()->success('Page placeholder updated successfully.');
        return redirect()->route('page_placeholder');
    }

    public function delete(Request $request)
    {
        if ($redirect = $this->denyIfNotSuperAdmin()) {
            return $redirect;
        }

        Page_placeholder::ensureTableExists();
        Page_placeholder::where('id', $request->id)->delete();

        toastr()->success('Page placeholder deleted successfully.');
        return redirect()->route('page_placeholder');
    }

    public function change(Request $request)
    {
        if ($redirect = $this->denyIfNotSuperAdmin()) {
            return $redirect;
        }

        Page_placeholder::ensureTableExists();

        $record = Page_placeholder::where('id', $request->id)->first();
        if ($record) {
            $record->update(['status' => $record->status ? 0 : 1]);
            toastr()->success('Page placeholder status changed successfully.');
        }

        return redirect()->route('page_placeholder');
    }
}
