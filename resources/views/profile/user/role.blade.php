@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>View your role information.</p>
          <div class="breadcrumb">Dashboard / Profile / Role</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      @include('profile.user.common')
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Role</h3>
        </div>
        <div class="table-wrap">
            <table id="datatablesSimple">
              <thead>
                <tr>
                    <th>Role Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Created</th>
                </tr>
              </thead>
              <tbody>
                @if(count($user_user_role_detail)>0)
                    @foreach ($user_user_role_detail as $key=>$row)
                        <tr>
                            <td>{{$row->role_name}}</td>
                            <td>@if($row->start_date) {{date('dS M, Y', strtotime($row->start_date))}} @endif</td>
                            <td>@if($row->end_date) {{date('dS M, Y', strtotime($row->end_date))}} @endif</td>
                            <td>@if($row->created_at) {{date('dS M, Y', strtotime($row->created_at))}} @endif</td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
        </div>

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
              <a href="{{route('user.responsibilities')}}" class="btn">Back</a>
              <a class="btn btn-primary" href="{{route('user.personal')}}" class="btn">Next <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
      </section>

@endsection


@section('js_after')
    <script type="text/javascript">


    </script>

@endsection
