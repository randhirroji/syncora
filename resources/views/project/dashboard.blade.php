@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Project Dashboard</h2>
          <p>Manage, monitor and control all platform project dashboard.</p>
          <div class="breadcrumb">Dashboard / Projects / Project Dashboard</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Project Dashboard</h3>
          <div class="filters">
            
          </div>
        </div>
      </section>

@endsection


@section('js_after')

    <script type="text/javascript">
      
    </script>
@endsection
