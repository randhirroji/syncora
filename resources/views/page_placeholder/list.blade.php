@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Page Placeholders</h2>
          <p>Manage input, textarea, and select placeholder texts page-wise across the site.</p>
          <div class="breadcrumb">Dashboard / CMS / Page Placeholders</div>
        </div>
        <div class="page-actions">
          <a href="{{route('page_placeholder.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
      </section>

      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-i-cursor"></i></div>
              <div>
                <h3>Total Placeholders</h3><strong>{{$total_count}}</strong>
                <p>All configured placeholders</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Placeholders</h3><strong>{{$active_count}}</strong>
                <p>Currently applied on site</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Placeholders</h3><strong>{{$inactive_count}}</strong>
                <p>Disabled placeholders</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{$new_this_month}}</strong>
                <p>Added recently</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Page Placeholders</h3>
          <div class="filters">
            <form method="get" action="{{ route('page_placeholder') }}" id="pagePlaceholderFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              @foreach(request()->except(['page', 'page_url', 'status']) as $qKey => $qVal)
                @if(is_scalar($qVal) && $qVal !== '')
                  <input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}">
                @endif
              @endforeach
              @include('partials.status_filter', [
                'formId' => 'pagePlaceholderFilterForm',
                'name' => 'page_url',
                'defaultLabel' => 'All Pages',
                'selected' => $page_url ?? '',
                'options' => $page_options ?? ['' => 'All Pages'],
              ])
              @include('partials.status_filter', ['formId' => 'pagePlaceholderFilterForm'])
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search placeholders...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Page Name</th>
                  <th>Page URL</th>
                  <th>Field Key</th>
                  <th>Field Label</th>
                  <th>Placeholder Text</th>
                  <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list) > 0)
                    @foreach($list as $row)
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>{{$row->page_name ?: '-'}}</td>
                            <td><code>{{$row->page_url}}</code></td>
                            <td><code>{{$row->field_key}}</code></td>
                            <td>{{$row->field_label ?: '-'}}</td>
                            <td>{{$row->placeholder_text}}</td>
                            <td>{{ $row->created_at ? date('Y/m/d', strtotime($row->created_at)) : '' }}</td>
                            <td>
                                <a href="{{route('page_placeholder.change', ['id' => $row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{route('page_placeholder.edit', ['id' => $row->id])}}" class="act edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="{{route('page_placeholder.delete', ['id' => $row->id])}}" class="act delete" title="Delete" onclick="return confirm('Do you really want to delete this placeholder?');"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No page placeholders configured yet.</td>
                    </tr>
                @endif
              </tbody>
            </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
      </section>

@endsection


@section('js_after')
@endsection
