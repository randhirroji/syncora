@extends('layouts.backend')


@section('css_after')

@endsection
@section('js_after')

@endsection

@section('content')

    <section class="project-stat">
        <div class="row g-4">
            <div class="col-xl-3 col-md-6 custom-col">
                <a href="{{route('companies')}}" class="text-decoration-none">
                    <div class="s-card stat-card">
                        <div class="stat-icon soft-purple"><i class="fa-solid fa-building"></i></div>
                        <div>
                            <h3>All Companies</h3><strong>{{$total_company + $total_verified_company + $total_panding_company}}</strong>
                            <p>Total Registered</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <a href="{{route('companies')}}" class="text-decoration-none">
                    <div class="s-card stat-card">
                        <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <h3>Verified</h3><strong>{{$total_company}}</strong>
                            <p>Verified Companies</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <a href="{{route('companies.not_verified')}}" class="text-decoration-none">
                    <div class="s-card stat-card">
                        <div class="stat-icon soft-red"><i class="fa-solid fa-circle-exclamation"></i></div>
                        <div>
                            <h3>Not Verified</h3><strong>{{$total_verified_company}}</strong>
                            <p>Pending Verification</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <a href="{{route('companies.pending')}}" class="text-decoration-none">
                    <div class="s-card stat-card">
                        <div class="stat-icon soft-orange"><i class="fa-solid fa-hourglass-half"></i></div>
                        <div>
                            <h3>Pending</h3><strong>{{$total_panding_company}}</strong>
                            <p>Awaiting Update</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

@endsection