@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Settings</h2>
            <p>Manage and configure all system level settings and preferences.</p>
            <div class="breadcrumb">Dashboard / Admin / Settings</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
    </section>

    @php
        $total = $total ?? count($list);
        $thisMonth = $thisMonth ?? 0;
        $thisYear = $thisYear ?? 0;
        $lastEntry = $lastEntry ?? null;
    @endphp
    <section class="project-stat">
        <div class="row g-4">
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-purple"><i class="fa-solid fa-gear"></i></div>
                    <div>
                        <h3>Total Settings</h3><strong>{{$total}}</strong>
                        <p>All configured settings</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-green"><i class="fa-solid fa-calendar-check"></i></div>
                    <div>
                        <h3>Added This Month</h3><strong>{{$thisMonth}}</strong>
                        <p>New this month</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-day"></i></div>
                    <div>
                        <h3>Added This Year</h3><strong>{{$thisYear}}</strong>
                        <p>New this year</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-blue"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div>
                        <h3>Last Entry</h3><strong>@if($lastEntry){{date('d M, Y', strtotime($lastEntry->created_at))}}@else - @endif</strong>
                        <p>Most recent setting</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="s-card table-card">
        <div class="table-head">
            <h3>All Settings</h3>
            <div class="filters">
                <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search settings...'])
        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Name</th>
                        <th>Key Name</th>
                        <th>Value</th>
                        <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($list)>0)
                        @foreach ($list as $key=>$row)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td>{{$row->name}}</td>
                                <td>{{$row->key_name}}</td>
                                <td>{{$row->value}}</td>
                                <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{route('editSetting',['id'=>$row->id])}}" class="act edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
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

@endsection
