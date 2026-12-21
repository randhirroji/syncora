@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Business Document</h2>
          <p>Track, manage and resolve all reported business document.</p>
          <div class="breadcrumb">Dashboard / Business Document</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="{{route('business_document.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>

    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-bug"></i></div>
              <div>
                <h3>Total Business Document</h3><strong>{{$total_count}}</strong>
                <p>All time reported</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Business Document</h3><strong>{{$active_count}}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Business Document</h3><strong>{{$inactive_count}}</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>This Month</h3><strong>{{$this_month_count}}</strong>
                <p>Reported this month</p>
              </div>
            </div>
          </div>
        </div>
    </section>

    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Business Document</h3>
          <div class="filters">
            @php
              $selectedCategory = collect($category_list ?? [])->firstWhere('id', $category_id ?? null);
            @endphp
            <form method="get" action="{{route('business_document')}}" id="businessDocFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="category_id" id="filter_category_id" value="{{ $category_id ?? '' }}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $selectedCategory ? $selectedCategory->name : 'Category' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($category_id) ? 'active' : '' }}" onclick="filterByCategory('')">All Categories</li>
                  @foreach(($category_list ?? []) as $cat)
                    <li class="{{ (string)($category_id ?? '') === (string)$cat->id ? 'active' : '' }}" onclick="filterByCategory('{{ $cat->id }}')">{{ $cat->name }}</li>
                  @endforeach
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'businessDocFilterForm'])
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search business documents...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Title</th>
                  <th>Description</th>
                  <th>Link</th>
                  <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>{{$row->title}}</td>
                            <td>{!!$row->description!!}</td>
                            <td>
                                @if($row->link)
                                    <a href="{{$row->link}}" target="_blank" class="table-link">Open</a>
                                @endif
                            </td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('business_document.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{route('business_document.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
    </section>

@endsection


@section('js_after')
    <script type="text/javascript">
        function filterByCategory(categoryId) {
            document.getElementById('filter_category_id').value = categoryId;
            document.getElementById('businessDocFilterForm').submit();
        }
    </script>
@endsection
