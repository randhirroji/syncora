<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Client Projects</title>
    <link href="{{asset('')}}image/favicon.png" rel="shortcut icon" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet" /> 
    <link href="{{asset('')}}admin/css/bootstrap.min.css" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('')}}admin/css/all.css">

    <link rel="stylesheet" href="{{asset('')}}admin/css/style-new.css">

    <style>
        body {
            background: #eaf1fb;
            min-height: 100vh;
        }

        .client-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .page-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 900;
            color: var(--text);
        }

        .page-header p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .project-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 17px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(30, 42, 79, 0.12);
        }

        .project-header {
            background: linear-gradient(135deg, #4517d7, #8b22ff);
            color: white;
            padding: 20px 24px;
            position: relative;
            overflow: hidden;
        }

        .project-header::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .project-header h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .project-header small {
            font-size: 12px;
            opacity: 0.85;
            font-weight: 500;
        }

        .project-body {
            padding: 20px 24px;
            flex: 1;
        }

        .project-body p {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .project-meta {
            display: flex;
            justify-content: space-between;
            gap: 16px;
        }

        .meta-item {
            flex: 1;
        }

        .meta-item small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .meta-item strong {
            display: block;
            color: var(--text);
            font-size: 14px;
            font-weight: 700;
        }

        .project-footer {
            border-top: 1px solid var(--line);
            padding: 16px 24px;
            background: rgba(250, 251, 253, 0.8);
        }

        .btn-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 40px;
            padding: 0 20px;
            border: 1px solid var(--primary);
            border-radius: 10px;
            background: transparent;
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-view:hover {
            background: linear-gradient(135deg, #4517d7, #8b22ff);
            color: white;
            border-color: transparent;
            box-shadow: 0 8px 20px rgba(115, 34, 255, 0.25);
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state .empty-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(145deg, #efe7ff, #ddd0ff);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: var(--primary);
        }

        .empty-state h3 {
            margin: 0 0 8px;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
        }

        .empty-state p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
        }

        @media (max-width: 992px) {
            .project-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .project-grid {
                grid-template-columns: 1fr;
            }

            .client-container {
                padding: 24px 16px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<div class="client-container">
    <div class="page-header">
        <div>
            <h2>My Projects</h2>
            <p>View and manage your assigned projects</p>
        </div>
    </div>

    <div class="project-grid">
        @if(count($list) > 0)
            @foreach($list as $value)
                <div class="project-card">
                    <div class="project-header">
                        <h5>
                            @if($value->project_type == "Project")
                                {{$value->project_name}}
                            @else
                                {{$value->product_name}}
                            @endif
                        </h5>
                        <small>{{$value->project_type}}</small>
                    </div>

                    <div class="project-body">
                        <p>{!!$value->description!!}</p>

                        <div class="project-meta">
                            <div class="meta-item">
                                <small>Start Date</small>
                                <strong>{{date('d M, Y', strtotime($value->start_date))}}</strong>
                            </div>
                            <div class="meta-item">
                                <small>Team</small>
                                <strong>{{$value->users}} Members</strong>
                            </div>
                        </div>
                    </div>

                    <div class="project-footer">
                        <a href="{{route('client_project_details',['id'=>$value->id])}}" class="btn-view">
                            <i class="fa-solid fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h3>No Projects Found</h3>
                <p>You don't have any assigned projects yet.</p>
            </div>
        @endif
    </div>
</div>

</body>
</html>
