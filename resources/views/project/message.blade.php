@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Message</h2>
            <p>Communicate with your team members and manage project-related discussions.</p>
            <div class="breadcrumb">Dashboard / Project / Message</div>
        </div>
    </section>

    <div class="row gx-5">
        <div class="col-lg-12">
            @include('project.common')
        </div>
    </div>

    <section class="s-card table-card">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px;">
            <div class="text-center">
                <div style="width: 80px; height: 80px; background: linear-gradient(145deg, #efe7ff, #ddd0ff); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fa-solid fa-comments" style="font-size: 32px; color: var(--primary);"></i>
                </div>
                <h3 style="font-size: 20px; font-weight: 800; color: var(--text); margin-bottom: 8px;">Coming Soon</h3>
                <p style="color: var(--muted); font-size: 14px; font-weight: 500; max-width: 400px;">This feature is currently under development. Stay tuned for updates!</p>
            </div>
        </div>
    </section>

@endsection


@section('js_after')

    <script type="text/javascript">
        
    </script>
@endsection
