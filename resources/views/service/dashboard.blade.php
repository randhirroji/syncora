@extends('layouts.backend')


@section('css_after')
@endsection

@php
    $projectList = [];
    $hostingList = [];
    $productList = [];
    $consultancyList = [];

    if(isset($list) && count($list)){
        foreach($list as $service){
            $serviceType = \App\Models\Service_type::where('id', $service->service_type_id)->first();
            if($serviceType){
                if($serviceType->key_name == 'project'){
                    if($serviceType->other_name == 'product'){
                        $productList = $service->list;
                    }elseif($serviceType->other_name == 'project'){
                        $projectList = $service->list;
                    }else{
                        $projectList = [];
                        $productList = [];
                        foreach($service->list as $item){
                            if(isset($item->project_type) && $item->project_type == 'Product'){
                                $productList[] = $item;
                            }else{
                                $projectList[] = $item;
                            }
                        }
                    }
                }elseif($serviceType->key_name == 'hosting'){
                    $hostingList = $service->list;
                }elseif($serviceType->key_name == 'consultancy'){
                    $consultancyList = $service->list;
                }
            }
        }
    }
@endphp

@section('content')
    <section class="page-header">
        <div>
            <h2>Service Dashboard</h2>
            <p>Here's an overview of all services across the platform.</p>
            <div class="breadcrumb">Dashboard / Services / Overview</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
    </section>

    <section class="project-stat">
        <div class="row g-4">
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-purple"><i class="fa-solid fa-briefcase"></i></div>
                    <div>
                        <h3>Projects</h3>
                        <strong>{{ count($projectList) }}</strong>
                        <p>{{ count($projectList) }} Active</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-blue"><i class="fa-solid fa-server"></i></div>
                    <div>
                        <h3>Hosting</h3>
                        <strong>{{ count($hostingList) }}</strong>
                        <p>{{ count($hostingList) }} Active</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-green"><i class="fa-solid fa-cube"></i></div>
                    <div>
                        <h3>Products</h3>
                        <strong>{{ count($productList) }}</strong>
                        <p>{{ count($productList) }} Active</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-orange"><i class="fa-solid fa-handshake"></i></div>
                    <div>
                        <h3>Consultancy</h3>
                        <strong>{{ count($consultancyList) }}</strong>
                        <p>{{ count($consultancyList) }} Active</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="service-dashboard-stat">
        <div class="row g-4">
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card overview-section">
                    <div class="section-title">
                        <span>Projects</span>
                        <a class="view-link" href="#">View All</a>
                    </div>
                    <div class="overview-stats">
                        <div class="overview-stat-item purple">
                            <div class="stat-value">{{ count($projectList) }}</div>
                            <div class="stat-label">Total</div>
                        </div>
                        <div class="overview-stat-item green">
                            <div class="stat-value">{{ count($projectList) }}</div>
                            <div class="stat-label">Active</div>
                        </div>
                        <div class="overview-stat-item blue">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Progress</div>
                        </div>
                        <div class="overview-stat-item orange">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                    <div class="overview-table">
                        <div class="table-scroll">
                            @if(count($projectList))
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Project</th>
                                            <th>Type</th>
                                            <th>ID</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($projectList as $project)
                                            <tr>
                                                <td>
                                                    <div class="item-cell">
                                                        @php
                                                            $projectIcon = $project->project_icon ?? $project->lead_icon ?? null;
                                                        @endphp
                                                        <div class="item-cell-img">
                                                            @if(!empty($projectIcon))
                                                                <img src="{{asset('uploads/project/'.$projectIcon)}}" alt="">
                                                            @else
                                                                <img src="{{asset('uploads/leads/noimage.jpg')}}" alt="">
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="item-cell-text">
                                                                {{ $project->name ?? '-' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="type-badge purple">{{ $project->project_type ?? 'Project' }}</span>
                                                </td>
                                                <td>#{{ $project->id }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="overview-empty">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <p>No projects found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="overview-footer">
                        <span class="footer-dot" style="background:var(--primary)"></span>
                        <span>{{ count($projectList) }} Total</span>
                        <span class="footer-dot" style="background:var(--green)"></span>
                        <span>{{ count($projectList) }} Active</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card overview-section">
                    <div class="section-title">
                        <span>Hosting</span>
                        <a class="view-link" href="#">View All</a>
                    </div>
                    <div class="overview-stats">
                        <div class="overview-stat-item blue">
                            <div class="stat-value">{{ count($hostingList) }}</div>
                            <div class="stat-label">Total</div>
                        </div>
                        <div class="overview-stat-item green">
                            <div class="stat-value">{{ count($hostingList) }}</div>
                            <div class="stat-label">Active</div>
                        </div>
                        <div class="overview-stat-item orange">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Expiring</div>
                        </div>
                        <div class="overview-stat-item red">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Expired</div>
                        </div>
                    </div>
                    <div class="overview-table">
                        <div class="table-scroll">
                            @if(count($hostingList))
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Hosting Service</th>
                                            <th>ID</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($hostingList as $hosting)
                                            <tr>
                                                <td>
                                                    <div class="item-cell">
                                                        <div class="item-cell-img">
                                                            <img src="{{asset('no_image/hosting.png')}}" alt="">
                                                        </div>
                                                        <div>
                                                            <div class="item-cell-text">
                                                                {{ $hosting->name ?? $hosting->domain ?? 'Hosting Service' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>#{{ $hosting->id }}</td>
                                                <td>
                                                    <span class="type-badge green">Active</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="overview-empty">
                                    <i class="fa-solid fa-cloud"></i>
                                    <p>No hosting found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="overview-footer">
                        <span class="footer-dot" style="background:var(--blue)"></span>
                        <span>{{ count($hostingList) }} Total</span>
                        <span class="footer-dot" style="background:var(--green)"></span>
                        <span>{{ count($hostingList) }} Active</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card overview-section">
                    <div class="section-title">
                        <span>Products</span>
                        <a class="view-link" href="#">View All</a>
                    </div>
                    <div class="overview-stats">
                        <div class="overview-stat-item green">
                            <div class="stat-value">{{ count($productList) }}</div>
                            <div class="stat-label">Total</div>
                        </div>
                        <div class="overview-stat-item green">
                            <div class="stat-value">{{ count($productList) }}</div>
                            <div class="stat-label">Active</div>
                        </div>
                        <div class="overview-stat-item blue">
                            <div class="stat-value">0</div>
                            <div class="stat-label">In Dev</div>
                        </div>
                        <div class="overview-stat-item orange">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Review</div>
                        </div>
                    </div>
                    <div class="overview-table">
                        <div class="table-scroll">
                            @if(count($productList))
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Type</th>
                                            <th>ID</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($productList as $product)
                                            <tr>
                                                <td>
                                                    <div class="item-cell">
                                                        @php
                                                            $productIcon = $product->project_icon ?? $product->lead_icon ?? null;
                                                        @endphp
                                                        <div class="item-cell-img">
                                                            @if(!empty($productIcon))
                                                                <img src="{{asset('uploads/project/'.$productIcon)}}" alt="">
                                                            @else
                                                                <img src="{{asset('uploads/leads/noimage.jpg')}}" alt="">
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="item-cell-text">
                                                                {{ $product->product_name ?? $product->name ?? '-' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="type-badge green">Product</span>
                                                </td>
                                                <td>#{{ $product->id }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="overview-empty">
                                    <i class="fa-solid fa-boxes-stacked"></i>
                                    <p>No products found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="overview-footer">
                        <span class="footer-dot" style="background:var(--green)"></span>
                        <span>{{ count($productList) }} Total</span>
                        <span class="footer-dot" style="background:var(--green)"></span>
                        <span>{{ count($productList) }} Active</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card overview-section">
                    <div class="section-title">
                        <span>Consultancy</span>
                        <a class="view-link" href="#">View All</a>
                    </div>
                    <div class="overview-stats">
                        <div class="overview-stat-item orange">
                            <div class="stat-value">{{ count($consultancyList) }}</div>
                            <div class="stat-label">Total</div>
                        </div>
                        <div class="overview-stat-item green">
                            <div class="stat-value">{{ count($consultancyList) }}</div>
                            <div class="stat-label">Active</div>
                        </div>
                        <div class="overview-stat-item orange">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Pending</div>
                        </div>
                        <div class="overview-stat-item red">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Closed</div>
                        </div>
                    </div>
                    <div class="overview-table">
                        <div class="table-scroll">
                            @if(count($consultancyList))
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Engagement</th>
                                            <th>Client</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($consultancyList as $consultancy)
                                            <tr>
                                                <td>
                                                    <div class="item-cell">
                                                        <div class="item-cell-img">
                                                            <img src="{{asset('uploads/leads/noimage.jpg')}}" alt="">
                                                        </div>
                                                        <div>
                                                            <div class="item-cell-text">
                                                                {{ $consultancy->name ?? $consultancy->engagement_name ?? 'Consultancy' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $consultancy->client_name ?? $consultancy->client ?? '-' }}</td>
                                                <td>
                                                    <span class="type-badge green">Active</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="overview-empty">
                                    <i class="fa-solid fa-handshake"></i>
                                    <p>No consultancy found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="overview-footer">
                        <span class="footer-dot" style="background:var(--orange)"></span>
                        <span>{{ count($consultancyList) }} Total</span>
                        <span class="footer-dot" style="background:var(--green)"></span>
                        <span>{{ count($consultancyList) }} Active</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js_after')
@endsection