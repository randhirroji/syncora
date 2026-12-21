@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Terms And Condition Accept</h2>
          <p>View users who have accepted the terms and conditions.</p>
          <div class="breadcrumb">Dashboard / Terms And Condition / Accept List</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Accepted Users</h3>
          <div class="filters">
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        <div class="table-wrap">
          
            <table id="datatablesSimple">
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>User Name</th>
                  <th>Accepted Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                @if(strtolower($row->user_title) != "other")
                                    {{$row->user_title}} 
                                @endif 
                                {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                            </td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                
                            </td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
          
        </div>
      </section>

@endsection


@section('js_after')

@endsection