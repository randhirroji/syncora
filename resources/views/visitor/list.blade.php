@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Visitor</h2>
          <p>Manage and track all your visitor.</p>
          <div class="breadcrumb">Dashboard / Visitor / Visitor List</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('visitor-list', 'add'))
            <a href="{{route('visitor.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-user-tie"></i></div>
              <div>
                <h3>Total Visitor</h3><strong>{{$total_count}}</strong>
                <p>+{{$recently_added}} this month</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Active Visitor</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count)
                     {{(int) ($active_count/$total_count*100)}}
                  @else
                    0
                  @endif% of total clients</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-user-xmark"></i></div>
              <div>
                <h3>Inactive Visitor</h3><strong>{{$total_count-$active_count}}</strong>
                <p>@if($total_count)
                     {{(int) (($total_count-$active_count)/$total_count*100)}}
                  @else
                    0
                  @endif% of total clients</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-user-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{$recently_added}}</strong>
                <p>+{{$recently_added}} this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Visitor</h3>
          <div class="filters">
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search visitors...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>Company Name</th>
                  <th>Visit Date</th>
                  <th>Check In - Check Out</th>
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
                          <td>
                                @if(strtolower($row->title) != "other")
                                    {{$row->title}} 
                                @endif
                                {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                          </td>
                          <td>{{$row->company_name}}</td>
                            <td>{{$row->visit_date}}</td>
                            <td>{{$row->check_in}} - {{$row->check_out}}</td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                              <a href="{{route('visitor.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                          </td>
                          <td>
                            <div class="actions">
                                @if(isUserPermitted('visitor-list', 'edit'))
                                    <a href="{{route('visitor.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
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

        function formValidation(){
            isReturn = true;
            var password = document.getElementById('password').value;
            var confirm_password = document.getElementById('confirm_password').value;

            if(password){
                document.getElementById('password').classList.remove('dangerBoader');
            }else{
                document.getElementById('password').classList.add('dangerBoader');
                isReturn = false;
            }

            if(confirm_password){
                document.getElementById('confirm_password').classList.remove('dangerBoader');
            }else{
                document.getElementById('confirm_password').classList.add('dangerBoader');
                isReturn = false;
            }

            if(password != confirm_password){
                document.getElementById('confirm_password').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openChangePassword(id){
            document.getElementById('password').classList.remove('dangerBoader');
            document.getElementById('confirm_password').classList.remove('dangerBoader');
            
            document.getElementById('id').value = id
            document.getElementById('confirm_password').value = "";
            document.getElementById('password').value = "";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }
    </script>
@endsection