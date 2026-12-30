<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>{{session()->get('pmz_softwate_name')}}</title>
        <!-- Load Favicon-->
        <link href="{{asset('')}}image/favicon.png" rel="shortcut icon" type="image/x-icon" />
        <!-- Load Material Icons from Google Fonts-->
        <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet" />
        <!-- Load Simple DataTables Stylesheet-->
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" /> -->
        <link href="{{asset('')}}admin/css/bootstrap.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <!-- Roboto and Roboto Mono fonts from Google Fonts-->
        <!--<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />-->
        <!--<link href="https://fonts.googleapis.com/css?family=Roboto+Mono:400,500" rel="stylesheet" />-->
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{asset('')}}admin/css/all.css">
  
        <!-- Load main stylesheet-->
        <link href="{{asset('')}}admin/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        
        <!--<link href="{{asset('')}}admin/css/styles.css" rel="stylesheet" />-->
        <link rel="stylesheet" href="{{asset('')}}admin/css/style-new.css">
        
        @yield('css_after')

        <style>
            
          .dangerBoader{
            border: 1px solid red !important;
          }
        </style>

    </head>
    <body class="nav-fixed">
        <div class="overlay" id="overlay"></div>
        <div class="app">
            <aside class="sidebar">
              <div class="logo">
                <img src="{{asset('')}}admin/img/logo.png" alt="Syncora" class="logo-img" />
              </div>
              <nav class="menu">
                @if(session()->get('pmz_user_is_update') == 1 && session()->get('pmz_user_is_verified') == 1)
                    @if(session()->get('pmz_user_type') == 'super_admin')
                        <a class="{{ request()->is('dashboard/super') ? ' active' : '' }}" href="{{route('dashboard.super')}}">
                            <span class="icon"><i class="fa-solid fa-grip"></i></span><span>Dashboard</span>
                        </a>
                    @elseif(session()->get('pmz_user_type') == 'company')
                        <a class="{{ request()->is('dashboard/company') ? ' active' : '' }}" href="{{route('dashboard.company')}}">
                            <span class="icon"><i class="fa-solid fa-grip"></i></span><span>Dashboard</span>
                        </a>
                    @elseif(session()->get('pmz_user_type') == 'user')
                        <a class="{{ request()->is('dashboard/user') ? ' active' : '' }}" href="{{route('dashboard.user')}}">
                            <span class="icon"><i class="fa-solid fa-grip"></i></span><span>Dashboard</span>
                        </a>
                    @endif
                    
                    @if(session()->get('pmz_user_type') == 'super_admin')
                        <!-- CMS -->
                        <div class="menu-item has-submenu">
                        
                            <a href="#" 
                               class="submenu-toggle collapsed {{
                                    request()->is('country*') ||
                                    request()->is('state*') ||
                                    request()->is('city*') ||
                                    request()->is('master-holiday*') ||
                                    request()->is('bank*') ||
                                    request()->is('holding_type*') ||
                                    request()->is('account_type*') ||
                                    request()->is('social-media-platform*') ||
                                    request()->is('email_content*') ||
                                    request()->is('email_footer*') ||
                                    request()->is('page-placeholder*')
                                    ? 'active' : '' }}" 
                               aria-expanded="false">
                        
                                <span class="icon">
                                    <i class="fa-solid fa-database"></i>
                                </span>
                        
                                <span class="label">CMS</span>
                        
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                        
                            </a>
                        
                            <ul class="submenu">
                        
                                <li>
                                    <a href="{{ route('country') }}" class="{{ request()->is('country*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-earth-asia"></i></span>
                                        <span>Country List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('state') }}" class="{{ request()->is('state*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-map"></i></span>
                                        <span>State List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('city') }}" class="{{ request()->is('city*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-city"></i></span>
                                        <span>City List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('master_holiday') }}" class="{{ request()->is('master-holiday*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-calendar-days"></i></span>
                                        <span>Holiday Master List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('bank') }}" class="{{ request()->is('bank*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-landmark"></i></span>
                                        <span>Bank List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('holding_type') }}" class="{{ request()->is('holding_type*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-wallet"></i></span>
                                        <span>Account Holding Type List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('account_type') }}" class="{{ request()->is('account_type*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-credit-card"></i></span>
                                        <span>Account Type List</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="{{ request()->is('social-media-platform') ? ' active' : '' }}" href="{{route('social_media_platform')}}"><span class="icon"><i class="fa-solid fa-list"></i></span><span>Social Media Platform List</span></a>
                                </li>
                                <li>
                                    <a href="{{ route('email_content') }}"
                                       class="{{ request()->is('email_content*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-file-lines"></i></span>
                                        <span>Email Content</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('email_footer') }}"
                                       class="{{ request()->is('email_footer*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-signature"></i></span>
                                        <span>Email Data</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('page_placeholder') }}"
                                       class="{{ request()->is('page-placeholder*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-i-cursor"></i></span>
                                        <span>Page Placeholders</span>
                                    </a>
                                </li>
                        
                            </ul>
                        </div>
                    @endif
                    
                    @if(session()->get('pmz_user_type') == 'super_admin')
    
                        <div class="menu-item has-submenu">
                        
                            <a href="#"
                               class="submenu-toggle collapsed {{
                                    request()->is('company_role*') ||
                                    request()->is('companies*') ||
                                    request()->is('business-type*')
                                    ? 'active' : '' }}"
                               aria-expanded="false">
                        
                                <span class="icon">
                                    <i class="fa-solid fa-building"></i>
                                </span>
                        
                                <span class="label">Company</span>
                        
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                        
                            </a>
                        
                            <ul class="submenu">
                        
                                <li>
                                    <a href="{{ route('company_role') }}"
                                       class="{{ request()->is('company_role*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-user-tie"></i></span>
                                        <span>Company Contact Person Role</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('companies') }}"
                                       class="{{ request()->is('companies*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-city"></i></span>
                                        <span>Company</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('companies.not_verified') }}"
                                       class="{{ request()->is('companies/not_verified') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                                        <span>Not Verified Company</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('companies.pending') }}"
                                       class="{{ request()->is('companies/pending') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-clock"></i></span>
                                        <span>Pending Company</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('business_type') }}"
                                       class="{{ request()->is('business-type*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-briefcase"></i></span>
                                        <span>Business Type List</span>
                                    </a>
                                </li>
                        
                            </ul>
                        </div>
                    
                    @endif
                    
                    @if(session()->get('pmz_user_type') == 'super_admin')
                        <!-- User Reach Us -->
                        <div class="menu-item has-submenu">
                        
                            <a href="#" 
                               class="submenu-toggle collapsed {{
                                    request()->is('user_reach_us*') }}" 
                               aria-expanded="false">
                        
                                <span class="icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                        
                                <span class="label">User Reach Us</span>
                        
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                        
                            </a>
                        
                            <ul class="submenu">
                        
                                <li>
                                    <a href="{{ route('user_reach_us') }}"
                                       class="{{ request()->is('user_reach_us*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-inbox"></i></span>
                                        <span>User Reach Us List</span>
                                    </a>
                                </li>
                        
                        
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('setting', 'menu'))
                        <div class="menu-item has-submenu">
                            <a class="submenu-toggle {{ request()->is('branch') ? ' active' : '' }} {{ request()->is('branch/*') ? ' active' : '' }}  
                                {{ request()->is('technology') ? ' active' : '' }} {{ request()->is('technology/*') ? ' active' : '' }} 
                                {{ request()->is('bank') ? ' active' : '' }} {{ request()->is('bank/*') ? ' active' : '' }} 
                                {{ request()->is('holding_type') ? ' active' : '' }} {{ request()->is('holding_type/*') ? ' active' : '' }} 
                                {{ request()->is('account_type') ? ' active' : '' }} {{ request()->is('account_type/*') ? ' active' : '' }} 
                                {{ request()->is('social-media-platform') ? ' active' : '' }} {{ request()->is('social-media-platform/*') ? ' active' : '' }} 
                                {{ request()->is('work-sector') ? ' active' : '' }} {{ request()->is('work-sector/*') ? ' active' : '' }}
                                {{ request()->is('business_document') ? ' active' : '' }} {{ request()->is('business_document/*') ? ' active' : '' }} " href="javascript:void(0);" aria-expanded="false">
                                <span class="icon"><i class="fa-solid fa-gear"></i></span>
                                <span class="label">Settings</span>
                                <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <ul class="submenu">
                                
                                @if(isUserPermitted('branch-list', 'list'))
                                    <li><a class="{{ request()->is('branch') ? ' active' : '' }} {{ request()->is('branch/*') ? ' active' : '' }}" href="{{route('branch')}}"><span class="icon"><i class="fa-solid fa-code-branch"></i></span><span>Branches</span></a></li>
                                @endif
                                @if(isUserPermitted('business-verticals-list', 'list'))
                                    <li><a class="{{ request()->is('work-sector') ? ' active' : '' }} {{ request()->is('work-sector/*') ? ' active' : '' }}" href="{{route('work_sector')}}"><span class="icon"><i class="fa-solid fa-briefcase"></i></span><span>Business Verticals</span></a></li>
                                @endif
                                @if(isUserPermitted('technology-stack', 'list'))
                                    <li><a class="{{ request()->is('technology') ? ' active' : '' }} {{ request()->is('technology/*') ? ' active' : '' }}" href="{{route('technology')}}"><span class="icon"><i class="fa-solid fa-layer-group"></i></span><span>Technology Stack</span></a></li>
                                @endif
                                @if(isUserPermitted('banks-list', 'list'))
                                    <li><a class="{{ request()->is('bank') ? ' active' : '' }} {{ request()->is('bank/*') ? ' active' : '' }}" href="{{route('bank')}}"><span class="icon"><i class="fa-solid fa-landmark"></i></span><span>Banks</span></a></li>
                                @endif
                                @if(isUserPermitted('holding-types-list', 'list'))
                                    <li><a class="{{ request()->is('holding_type') ? ' active' : '' }} {{ request()->is('holding_type/*') ? ' active' : '' }}" href="{{route('holding_type')}}"><span class="icon"><i class="fa-solid fa-wallet"></i></span><span>Account Holding Types</span></a></li>
                                @endif
                                @if(isUserPermitted('account-types-list', 'list'))
                                    <li><a class="{{ request()->is('account_type') ? ' active' : '' }} {{ request()->is('account_type/*') ? ' active' : '' }}" href="{{route('account_type')}}"><span class="icon"><i class="fa-solid fa-credit-card"></i></span><span>Account Types</span></a></li>
                                @endif
                                @if(isUserPermitted('account-types-list', 'list'))
                                    <li><a class="{{ request()->is('business_document') ? ' active' : '' }} {{ request()->is('business_document/*') ? ' active' : '' }}" href="{{route('business_document')}}"><span class="icon"><i class="fa-solid fa-credit-card"></i></span><span>Business Document</span></a></li>
                                @endif
                                @if(isUserPermitted('social-media-platform-list', 'list'))
                                    <!-- <li><a class="{{ request()->is('social-media-platform') ? ' active' : '' }}" href="{{route('social_media_platform')}}"><span class="icon"><i class="fa-solid fa-list"></i></span><span>Social Media Platform List</span></a></li> -->
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('business', 'menu'))
                        <div class="menu-item has-submenu">
                            <a class="submenu-toggle 
                                    {{ request()->is('terms_and_condition') ? ' active' : '' }} {{ request()->is('terms_and_condition/*') ? ' active' : '' }} 
                                    {{ request()->is('hr-policy') ? ' active' : '' }} {{ request()->is('hr-policy/*') ? ' active' : '' }} 
                                    {{ request()->is('holiday') ? ' active' : '' }} {{ request()->is('holiday/*') ? ' active' : '' }} 
                                    {{ request()->is('financial_year') ? ' active' : '' }} {{ request()->is('financial_year/*') ? ' active' : '' }} 
                                    {{ request()->is('goal') ? ' active' : '' }} {{ request()->is('goal/*') ? ' active' : '' }} 
                                    {{ request()->is('sub_goal') ? ' active' : '' }} {{ request()->is('sub_goal/*') ? ' active' : '' }} 
                                    {{ request()->is('financial_year') ? ' active' : '' }} {{ request()->is('financial_year/*') ? ' active' : '' }}   
                                    {{ request()->is('task') ? ' active' : '' }} {{ request()->is('task/*') ? ' active' : '' }} {{ request()->is('leave_setting') ? ' active' : '' }}  
                                    
                                " href="javascript:void(0);" aria-expanded="false">
                                <span class="icon"><i class="fa-solid fa-building"></i></span>
                                <span class="label">Organization</span>
                                <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <ul class="submenu">
                                @if(isUserPermitted('business-financial-year-list', 'list'))
                                    <li><a class="{{ request()->is('financial_year') ? ' active' : '' }} {{ request()->is('financial_year/*') ? ' active' : '' }}" href="{{route('financial_year')}}"><span class="icon"><i class="fa-solid fa-calendar-days"></i></span><span>Fiscal Years</span></a></li>
                                @endif
                                @if(isUserPermitted('default-setting-list', 'list'))
                                    <li><a class="{{ request()->is('leave_setting') ? ' active' : '' }} {{ request()->is('leave_setting/*') ? ' active' : '' }}" href="{{route('leave_setting')}}"><span class="icon"><i class="fa-solid fa-briefcase"></i></span><span>Business Settings</span></a></li>
                                @endif
                                @if(isUserPermitted('hr-policy-list', 'list'))
                                    <li><a class="{{ request()->is('hr-policy') ? ' active' : '' }} {{ request()->is('hr-policy/*') ? ' active' : '' }}" href="{{route('hr_policy')}}"><span class="icon"><i class="fa-solid fa-user-tie"></i></span><span>HR Policies</span></a></li>
                                @endif
                                @if(isUserPermitted('terms-and-condition-list', 'list'))
                                    <li><a class="{{ request()->is('terms_and_condition') ? ' active' : '' }} {{ request()->is('terms_and_condition/*') ? ' active' : '' }}" href="{{route('terms_and_condition')}}"><span class="icon"><i class="fa-solid fa-file-contract"></i></span><span>Terms And Condition</span></a></li>
                                @endif
                                @if(isUserPermitted('holiday-list', 'list'))
                                    <li><a class="{{ request()->is('holiday') ? ' active' : '' }} {{ request()->is('holiday/*') ? ' active' : '' }}" href="{{route('holiday')}}"><span class="icon"><i class="fa-solid fa-umbrella-beach"></i></span><span>Holidays</span></a></li>
                                @endif
                                @if(isUserPermitted('business-goal-list', 'list'))
                                    <li><a class="{{ request()->is('goal') ? ' active' : '' }} {{ request()->is('goal/*') ? ' active' : '' }}" href="{{route('goal')}}"><span class="icon"><i class="fa-solid fa-bullseye"></i></span><span>Goals</span></a></li>
                                @endif
                                @if(isUserPermitted('business-sub-goal-list', 'list'))
                                    <li><a class="{{ request()->is('sub_goal') ? ' active' : '' }} {{ request()->is('sub_goal/*') ? ' active' : '' }}" href="{{route('sub_goal')}}"><span class="icon"><i class="fa-solid fa-flag-checkered"></i></span><span>Milestones</span></a></li>
                                @endif
                                @if(isUserPermitted('business-task-list', 'list'))
                                    <li><a class="{{ request()->is('task') ? ' active' : '' }} {{ request()->is('task/*') ? ' active' : '' }}" href="{{route('task')}}"><span class="icon"><i class="fa-solid fa-list-check"></i></span><span>Tasks</span></a></li>
                                @endif
                                @if(isUserPermitted('business-goal-dashboard-list', 'list'))
                                    <li><a class="{{ request()->is('goal/dashboard') ? ' active' : '' }}" href="{{route('goal.dashboard')}}"><span class="icon"><i class="fa-solid fa-chart-line"></i></span><span>Performance Dashboard</span></a></li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('user', 'menu'))
                        <div class="menu-item has-submenu">
                                <a class="submenu-toggle 
                                    {{ request()->is('employee') ? ' active' : '' }} {{ request()->is('employee/*') ? ' active' : '' }} 
                                    {{ request()->is('leave') ? ' active' : '' }} {{ request()->is('leave/*') ? ' active' : '' }} 
                                    {{ request()->is('birthday') ? ' active' : '' }} {{ request()->is('birthday/*') ? ' active' : '' }} 
                                    {{ request()->is('user_expenses') ? ' active' : '' }} {{ request()->is('user_expenses/*') ? ' active' : '' }} 
                                    {{ request()->is('user-role') ? ' active' : '' }} {{ request()->is('user-role/*') ? ' active' : '' }} 
                                    {{ request()->is('role_category') ? ' active' : '' }} {{ request()->is('role_category/*') ? ' active' : '' }} 
                                    {{ request()->is('role_responsibility') ? ' active' : '' }} {{ request()->is('role_responsibility/*') ? ' active' : '' }}" href="javascript:void(0);" aria-expanded="false">
                                    <span class="icon"><i class="fa-solid fa-user-group"></i></span>
                                    <span class="label">Team Members</span>
                                    <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                                </a>
                                <ul class="submenu">
                                    @if(isUserPermitted('user-categories-list', 'list'))
                                        <li><a class="{{ request()->is('role_category') ? ' active' : '' }} {{ request()->is('role_category/*') ? ' active' : '' }}" href="{{route('role_category')}}"><span class="icon"><i class="fa-solid fa-id-badge"></i></span><span>Role Categories</span></a></li>
                                    @endif
                                    @if(isUserPermitted('user-responsibilities-list', 'list'))
                                        <li><a class="{{ request()->is('role_responsibility') ? ' active' : '' }} {{ request()->is('role_responsibility/*') ? ' active' : '' }}" href="{{route('role_responsibility')}}"><span class="icon"><i class="fa-solid fa-list-check"></i></span><span>Responsibilities</span></a></li>
                                    @endif
                                    @if(isUserPermitted('user-role-list', 'list'))
                                        <li><a class="{{ request()->is('user-role') ? ' active' : '' }} {{ request()->is('user-role/*') ? ' active' : '' }}" href="{{route('user_role')}}"><span class="icon"><i class="fa-solid fa-user-shield"></i></span><span>Roles</span></a></li>
                                    @endif
                                    @if(isUserPermitted('user-list', 'list'))
                                        <li><a class="{{ request()->is('employee') ? ' active' : '' }}" href="{{route('employee')}}"><span class="icon"><i class="fa-solid fa-users"></i></span><span>Users</span></a></li>
                                    @endif
                                    @if(isUserPermitted('not-verified-employee', 'list'))
                                        <li><a class="{{ request()->is('employee/not_verified') ? ' active' : '' }}" href="{{route('employee.not_verified')}}"><span class="icon"><i class="fa-solid fa-user-xmark"></i></span><span>Unverified Users</span></a></li>
                                    @endif
                                    @if(isUserPermitted('pending-employee', 'list'))
                                        <li><a class="{{ request()->is('employee/pending') ? ' active' : '' }}" href="{{route('employee.pending')}}"><span class="icon"><i class="fa-solid fa-user-clock"></i></span><span>Pending Approvals</span></a></li>
                                    @endif
                                    @if(isUserPermitted('old-employee', 'list'))
                                        <li><a class="{{ request()->is('employee/old') ? ' active' : '' }}" href="{{route('employee.old')}}"><span class="icon"><i class="fa-solid fa-user-clock"></i></span><span>Old Users</span></a></li>
                                    @endif
                                    @if(isUserPermitted('pending-list', 'list'))
                                        <li><a class="{{ request()->is('leave/pending') ? ' active' : '' }}" href="{{route('leave.pending_list')}}"><span class="icon"><i class="fa-solid fa-calendar-xmark"></i></span><span>Leave Requests</span></a></li>
                                    @endif
                                    @if(isUserPermitted('leave-list', 'list'))
                                        <li><a class="{{ request()->is('leave/list') ? ' active' : '' }}" href="{{route('leave.leave_list')}}"><span class="icon"><i class="fa-solid fa-calendar-check"></i></span><span>Approved Leaves</span></a></li>
                                    @endif
                                    @if(isUserPermitted('birthday', 'list'))
                                        <li><a class="{{ request()->is('birthday') ? ' active' : '' }}" href="{{route('birthday')}}"><span class="icon"><i class="fa-solid fa-cake-candles"></i></span><span>Birthdays</span></a></li>
                                    @endif
                                    @if(isUserPermitted('user-expenses', 'list'))
                                        <li><a class="{{ request()->is('user_expenses') ? ' active' : '' }}" href="{{route('user_expenses')}}"><span class="icon"><i class="fa-solid fa-cake-candles"></i></span><span>User Expense</span></a></li>
                                    @endif
                                </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('asset', 'menu'))
                        <div class="menu-item has-submenu">
                            <a class="submenu-toggle 
                                {{ request()->is('asset-type') ? ' active' : '' }} {{ request()->is('asset-type/*') ? ' active' : '' }} 
                                {{ request()->is('asset') ? ' active' : '' }} {{ request()->is('asset/*') ? ' active' : '' }} " href="javascript:void(0);" aria-expanded="false">
                                <span class="icon"><i class="fa-solid fa-box"></i></span>
                                <span class="label">Assets</span>
                                <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <ul class="submenu">
                                @if(isUserPermitted('asset-type-list', 'list'))
                                    <li><a class="{{ request()->is('asset-type') ? ' active' : '' }} {{ request()->is('asset-type/*') ? ' active' : '' }}" href="{{route('asset_type')}}"><span class="icon"><i class="fa-solid fa-layer-group"></i></span><span>Asset Categories</span></a></li>
                                @endif
                                @if(isUserPermitted('asset-list', 'list'))
                                    <li><a class="{{ request()->is('asset') ? ' active' : '' }} {{ request()->is('asset/*') ? ' active' : '' }}" href="{{route('asset')}}"><span class="icon"><i class="fa-solid fa-box"></i></span><span>Asset</span></a></li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('service', 'menu'))
                        <div class="menu-item has-submenu">
                            <a class="submenu-toggle {{ request()->is('service') ? ' active' : '' }} {{ request()->is('service/*') ? ' active' : '' }} {{ request()->is('hosting') ? ' active' : '' }} {{ request()->is('hosting/*') ? ' active' : '' }} " href="javascript:void(0);" aria-expanded="false">
                                <span class="icon"><i class="fa-solid fa-circle-info"></i></span>
                                <span class="label">Services</span>
                                <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <ul class="submenu">
                                @if(isUserPermitted('service-hosting-list', 'list'))                                            
                                    <li><a class="{{ request()->is('hosting') ? ' active' : '' }} {{ request()->is('hosting/*') ? ' active' : '' }}" href="{{route('hosting')}}"><span class="icon"><i class="fa-solid fa-server"></i></span><span>Hostings</span></a></li>
                                @endif
                                @if(isUserPermitted('service-service-list', 'list'))
                                    <li><a class="{{ request()->is('service') ? ' active' : '' }} {{ request()->is('service/*') ? ' active' : '' }}" href="{{route('service')}}"><span class="icon"><i class="fa-solid fa-book"></i></span><span>Services Catalog</span></a></li>
                                @endif
                                @if(isUserPermitted('service-dashboard-list', 'list'))
                                    <li><a class="{{ request()->is('service/dashboard') ? ' active' : '' }}" href="{{route('service.dashboard')}}"><span class="icon"><i class="fa-solid fa-gauge-high"></i></span><span>Service Dashboard</span></a></li>
                                @endif
                            </ul>
                        </div>
                    @endif


                    
                    @if(isUserPermitted('leads', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('leads') ? ' active' : '' }} {{ request()->is('leads/*') ? ' active' : '' }} {{ request()->is('lead-type') ? ' active' : '' }} {{ request()->is('lead-type/*') ? ' active' : '' }} 
                                        {{ request()->is('posting_calendar_types') ? ' active' : '' }}  {{ request()->is('posting_calendar_types/*') ? ' active' : '' }}
                                        {{ request()->is('posting_calendars') ? ' active' : '' }}  {{ request()->is('posting_calendars/*') ? ' active' : '' }}
                                        {{ request()->is('leave_setting/*') ? ' active' : '' }} {{ request()->is('team_and_condition') ? ' active' : '' }}  {{ request()->is('team_and_condition/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-user-plus"></i>
                                </span>
                                <span class="label">Marketing</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('lead-list', 'list'))
                                <li>
                                    <a href="{{ route('leads') }}"
                                       class="{{ request()->is('leads') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-user-plus"></i>
                                        </span>
                                        <span>Leads</span>
                                    </a>
                                </li>
                                @endif
                        
                                @if(isUserPermitted('lead-type-list', 'list'))
                                <li>
                                    <a href="{{ route('lead_type') }}"
                                       class="{{ request()->is('lead-type') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-tags"></i>
                                        </span>
                                        <span>Lead Type</span>
                                    </a>
                                </li>
                                @endif

                                @if(isUserPermitted('posting_calendars-list', 'list'))
                                    <li><a class="{{ request()->is('posting_calendar_types') ? ' active' : '' }}" href="{{route('posting_calendar_types')}}"><span class="icon"><i class="fa-solid fa-file-invoice"></i></span><span>Posting Calendar Type</span></a></li>
                                @endif
                                @if(isUserPermitted('posting_calendars-list', 'list'))
                                    <li><a class="{{ request()->is('posting_calendars') ? ' active' : '' }}" href="{{route('posting_calendars')}}"><span class="icon"><i class="fa-solid fa-file-invoice"></i></span><span>Posting Calendars</span></a></li>
                                @endif
                            </ul>
                        </div>
                    @endif


                    
                    @if(isUserPermitted('estimation', 'menu'))
                        <div class="menu-item has-submenu">
                            <a class="submenu-toggle {{ request()->is('estimation') ? ' active' : '' }} {{ request()->is('estimation/*') ? ' active' : '' }} {{ request()->is('estimation-type') ? ' active' : '' }} {{ request()->is('estimation-type/*') ? ' active' : '' }} " href="javascript:void(0);" aria-expanded="false">
                                <span class="icon"><i class="fa-solid fa-file-lines"></i></span>
                                <span class="label">Quotations</span>
                                <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <ul class="submenu">                    
                                @if(isUserPermitted('estimation-type-list', 'list'))
                                    <li><a class="{{ request()->is('estimation-type') ? ' active' : '' }}" href="{{route('estimation_type')}}"><span class="icon"><i class="fa-solid fa-list"></i></span><span>Estimation Type List</span></a></li>
                                @endif
                                @if(isUserPermitted('estimation-list', 'list'))
                                    <li><a class="{{ request()->is('estimation') ? ' active' : '' }}" href="{{route('estimation')}}"><span class="icon"><i class="fa-solid fa-file-invoice"></i></span><span>Estimation List</span></a></li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('client', 'menu'))
                        <div class="menu-item has-submenu">
                            <a class="submenu-toggle {{ request()->is('client') ? ' active' : '' }} {{ request()->is('client/*') ? ' active' : '' }} {{ request()->is('client-time-sheet/download') ? ' active' : '' }} {{ request()->is('client-time-sheet/upload') ? ' active' : '' }} " href="javascript:void(0);" aria-expanded="false">
                                <span class="icon"><i class="fa-solid fa-user-tie"></i></span>
                                <span class="label">Clients</span>
                                <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <ul class="submenu">                
                                @if(isUserPermitted('client-list', 'list'))
                                    <li><a class="{{ request()->is('client') ? ' active' : '' }} {{ request()->is('client/*') ? ' active' : '' }}" href="{{route('client')}}"><span class="icon"><i class="fa-solid fa-address-book"></i></span><span>Client List</span></a></li>
                                @endif
                                @if(isUserPermitted('client-download-time-sheet-list', 'list'))
                                    <li><a class="{{ request()->is('client-time-sheet/download') ? ' active' : '' }}" href="{{route('client_time_sheet.download')}}"><span class="icon"><i class="fa-solid fa-download"></i></span><span>Download Timesheet</span></a></li>
                                @endif
                                @if(isUserPermitted('client-upload-time-sheet-list', 'list'))
                                    <li><a class="{{ request()->is('client-time-sheet/upload') ? ' active' : '' }}" href="{{route('client_time_sheet.upload')}}"><span class="icon"><i class="fa-solid fa-upload"></i></span><span>Upload Timesheet</span></a></li>
                                @endif
                            </ul>                    
                        </div>
                    @endif
                    
                    @if(isUserPermitted('project', 'menu'))
                        <div class="menu-item has-submenu">
                            <a class="submenu-toggle {{ request()->is('ideabox') ? ' active' : '' }} {{ request()->is('ideabox/*') ? ' active' : '' }} {{ request()->is('product') ? ' active' : '' }} {{ request()->is('product/*') ? ' active' : '' }} {{ request()->is('user_access') ? ' active' : '' }} {{ request()->is('user_access/*') ? ' active' : '' }} {{ request()->is('deployment-target') ? ' active' : '' }} {{ request()->is('deployment-target/*') ? ' active' : '' }} {{ request()->is('project') ? ' active' : '' }} {{ request()->is('project/*') ? ' active' : '' }} {{ request()->is('notes') ? ' active' : '' }} {{ request()->is('notes/*') ? ' active' : '' }} {{ request()->is('modules') ? ' active' : '' }} {{ request()->is('modules/*') ? ' active' : '' }} {{ request()->is('check_list') ? ' active' : '' }} {{ request()->is('check_list/*') ? ' active' : '' }} {{ request()->is('roles') ? ' active' : '' }} {{ request()->is('roles/*') ? ' active' : '' }} {{ request()->is('project-completed') ? ' active' : '' }} {{ request()->is('project-completed/*') ? ' active' : '' }} {{ request()->is('delivery_department') ? ' active' : '' }} {{ request()->is('delivery_department/*') ? ' active' : '' }} " href="javascript:void(0);" aria-expanded="false">
                                <span class="icon"><i class="fa-solid fa-folder-open"></i></span>
                                <span class="label">Projects</span>
                                <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </a>
                            <ul class="submenu">
                                @if(isUserPermitted('roles-list', 'list'))
                                    <li><a class="{{ request()->is('roles') ? ' active' : '' }}" href="{{route('roles')}}"><span class="icon"><i class="fa-solid fa-id-badge"></i></span><span>Role List</span></a></li>
                                @endif
                                @if(isUserPermitted('ideabox-list', 'list'))
                                    <li><a class="{{ request()->is('ideabox') ? ' active' : '' }}" href="{{route('ideabox')}}"><span class="icon"><i class="fa-solid fa-box"></i></span><span>Ideabox List</span></a></li>
                                @endif
                                @if(isUserPermitted('product-list', 'list'))
                                    <li><a class="{{ request()->is('product') ? ' active' : '' }}" href="{{route('product')}}"><span class="icon"><i class="fa-solid fa-box"></i></span><span>Product List</span></a></li>
                                @endif
                                @if(isUserPermitted('project-list', 'list'))
                                    <li><a class="{{ request()->is('project') ? ' active' : '' }}" href="{{route('project')}}"><span class="icon"><i class="fa-solid fa-folder-open"></i></span><span>Project List</span></a></li>
                                @endif
                                @if(isUserPermitted('project-completed-list', 'list'))
                                    <li><a class="{{ request()->is('project-completed') ? ' active' : '' }}" href="{{route('project_completed')}}"><span class="icon"><i class="fa-solid fa-circle-check"></i></span><span>Project Completed List</span></a></li>
                                @endif
                                @if(isUserPermitted('project-dashboard-list', 'list'))
                                    <li><a class="{{ request()->is('project/dashboard') ? ' active' : '' }}" href="{{route('project.dashboard')}}"><span class="icon"><i class="fa-solid fa-gauge-high"></i></span><span>Project Dashboard</span></a></li>
                                @endif
                                @if(isUserPermitted('deployment-target-list', 'list'))
                                    <li><a class="{{ request()->is('deployment-target') ? ' active' : '' }}" href="{{route('deployment_target')}}"><span class="icon"><i class="fa-solid fa-crosshairs"></i></span><span>Deployment Target List</span></a></li>
                                @endif
                                @if(isUserPermitted('check-list', 'list'))
                                    <li><a class="{{ request()->is('check_list') ? ' active' : '' }}" href="{{route('check_list')}}"><span class="icon"><i class="fa-solid fa-list-check"></i></span><span>Check List</span></a></li>
                                @endif
                                @if(isUserPermitted('project-modules-list', 'list'))
                                    <li><a class="{{ request()->is('modules') ? ' active' : '' }}" href="{{route('modules')}}"><span class="icon"><i class="fa-solid fa-cubes"></i></span><span>Common Modules List</span></a></li>
                                @endif
                                @if(isUserPermitted('user-access-list', 'list'))
                                    <li><a class="{{ request()->is('user_access') ? ' active' : '' }}" href="{{route('user_access')}}"><span class="icon"><i class="fa-solid fa-lock"></i></span><span>Project Related Access</span></a></li>
                                @endif
                                @if(isUserPermitted('delivery-department-list', 'list'))
                                    <li><a class="{{ request()->is('delivery_department') ? ' active' : '' }}" href="{{route('delivery_department')}}"><span class="icon"><i class="fa-solid fa-truck"></i></span><span>Delivery Department List</span></a></li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('rnd', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('rnd') ? ' active' : '' }} {{ request()->is('rnd/*') ? ' active' : '' }} {{ request()->is('rnd_keyword') ? ' active' : '' }} {{ request()->is('rnd_keyword/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-flask"></i>
                                </span>
                                <span class="label">R&D Center</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('rnd-keyword-list', 'list'))
                                <li>
                                    <a href="{{ route('rnd_keyword') }}"
                                       class="{{ request()->is('rnd_keyword') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-tags"></i>
                                        </span>
                                        <span>R&D Keyword List</span>
                                    </a>
                                </li>
                                @endif
                        
                                @if(isUserPermitted('rnd-list', 'list'))
                                <li>
                                    <a href="{{ route('rnd') }}"
                                       class="{{ request()->is('rnd') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-flask"></i>
                                        </span>
                                        <span>R&D List</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('training', 'menu'))
                    <div class="menu-item has-submenu">
                        <a href="javascript:void(0);"
                           class="submenu-toggle {{ request()->is('training') ? ' active' : '' }} {{ request()->is('training/*') ? ' active' : '' }}"
                           aria-expanded="false">
                            <span class="icon">
                                <i class="fa-solid fa-book-open"></i>
                            </span>
                            <span class="label">Learning Center</span>
                            <span class="arrow">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </a>
                    
                        <ul class="submenu">
                            @if(isUserPermitted('training-list', 'list'))
                            <li>
                                <a href="{{ route('training') }}"
                                   class="{{ request()->is('training') ? ' active' : '' }}">
                                    <span class="icon">
                                        <i class="fa-solid fa-list"></i>
                                    </span>
                                    <span>Training List</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    @endif
                    
                    @if(isUserPermitted('activity', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('activity') ? ' active' : '' }} {{ request()->is('activity/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-chart-line"></i>
                                </span>
                                <span class="label">Activity</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('activity-list', 'list'))
                                <li>
                                    <a href="{{ route('activity') }}"
                                       class="{{ request()->is('activity') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>Activity List</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('visitor', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('visitor') ? ' active' : '' }} {{ request()->is('visitor/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-calendar-minus"></i>
                                </span>
                                <span class="label">Visitor</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('visitor-list', 'list'))
                                <li>
                                    <a href="{{ route('visitor') }}"
                                       class="{{ request()->is('visitor') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>List</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('communication', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('communication') ? ' active' : '' }} {{ request()->is('communication/*') ? ' active' : '' }} {{ request()->is('communication_type') ? ' active' : '' }} {{ request()->is('communication_type/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-calendar-minus"></i>
                                </span>
                                <span class="label">Communication</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('communication-type-list', 'list'))
                                <li>
                                    <a href="{{ route('communication_type') }}"
                                       class="{{ request()->is('communication_type') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>Communication Type List</span>
                                    </a>
                                </li>
                                @endif
                                @if(isUserPermitted('communication-list', 'list'))
                                <li>
                                    <a href="{{ route('communication') }}"
                                       class="{{ request()->is('communication') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>Communication List</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(isUserPermitted('notification', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('notification') ? ' active' : '' }} {{ request()->is('notification/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-bell"></i>
                                </span>
                                <span class="label">Notifications</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('notification-list', 'list'))
                                <li>
                                    <a href="{{ route('notification') }}"
                                       class="{{ request()->is('notification') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-bell"></i>
                                        </span>
                                        <span>Notification</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(session()->get('pmz_user_type') == 'user')
    
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('user-training') ? ' active' : '' }} {{ request()->is('user-training/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-book-open"></i>
                                </span>
                                <span class="label">Your Learning Center</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                <li>
                                    <a href="{{ route('user_training') }}"
                                       class="{{ request()->is('user-training') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>Training List</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('user-rnd') ? ' active' : '' }} {{ request()->is('user-rnd/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-flask"></i>
                                </span>
                                <span class="label">Your R&D Center</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                <li>
                                    <a href="{{ route('user_rnd') }}"
                                       class="{{ request()->is('user-rnd') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>R&D List</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('user-activity') ? ' active' : '' }} {{ request()->is('user-activity/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-chart-line"></i>
                                </span>
                                <span class="label">Your Activity</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                <li>
                                    <a href="{{ route('user_activity') }}"
                                       class="{{ request()->is('user-activity') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>Activity List</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('leave') ? ' active' : '' }} {{ request()->is('leave/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-calendar-minus"></i>
                                </span>
                                <span class="label">Leave</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                <li>
                                    <a href="{{ route('leave') }}"
                                       class="{{ request()->is('leave') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('leave.add') }}"
                                       class="{{ request()->is('leave/add') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-plus"></i>
                                        </span>
                                        <span>Apply Leave</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('user_expense') ? ' active' : '' }} {{ request()->is('user_expense/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-calendar-minus"></i>
                                </span>
                                <span class="label">Expense</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                <li>
                                    <a href="{{ route('user_expense') }}"
                                       class="{{ request()->is('user_expense') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>List</span>
                                    </a>
                                </li>
                        
                                <li>
                                    <a href="{{ route('user_expense.add') }}"
                                       class="{{ request()->is('user_expense/add') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-plus"></i>
                                        </span>
                                        <span>Apply Expense</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    
                    @endif
                    
                    @if(isUserPermitted('time-sheet', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('company_time_sheet') ? ' active' : '' }} {{ request()->is('company_time_sheet/*') ? ' active' : '' }} {{ request()->is('time_sheet_type') ? ' active' : '' }} {{ request()->is('time_sheet_type/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-clock"></i>
                                </span>
                                <span class="label">Timesheets</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('user-time-sheet-list', 'list'))
                                <li>
                                    <a href="{{ route('company_time_sheet') }}"
                                       class="{{ request()->is('company_time_sheet') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-clock"></i>
                                        </span>
                                        <span>Time Sheet</span>
                                    </a>
                                </li>
                                @endif
                        
                                @if(isUserPermitted('time-sheet-type', 'list'))
                                <li>
                                    <a href="{{ route('time_sheet_type') }}"
                                       class="{{ request()->is('time_sheet_type') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-tags"></i>
                                        </span>
                                        <span>Time Sheet Type</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    @endif


                    
                    @if(isUserPermitted('vendor', 'menu'))
                        <div class="menu-item has-submenu">
                            <a href="javascript:void(0);"
                               class="submenu-toggle {{ request()->is('vendors') ? ' active' : '' }} {{ request()->is('vendors/*') ? ' active' : '' }} {{ request()->is('vendor-type') ? ' active' : '' }} {{ request()->is('vendor-type/*') ? ' active' : '' }}"
                               aria-expanded="false">
                                <span class="icon">
                                    <i class="fa-solid fa-shop"></i>
                                </span>
                                <span class="label">Vendors</span>
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                        
                            <ul class="submenu">
                                @if(isUserPermitted('vendor-list', 'list'))
                                <li>
                                    <a href="{{ route('vendors') }}"
                                       class="{{ request()->is('vendors') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-list"></i>
                                        </span>
                                        <span>Vendor List</span>
                                    </a>
                                </li>
                                @endif
                        
                                @if(isUserPermitted('vendor-type-list', 'list'))
                                <li>
                                    <a href="{{ route('vendor_type') }}"
                                       class="{{ request()->is('vendor-type') ? ' active' : '' }}">
                                        <span class="icon">
                                            <i class="fa-solid fa-tags"></i>
                                        </span>
                                        <span>Vendor type List</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    @if(session()->get('pmz_user_type') == 'user')
                    <div class="menu-item has-submenu">
                        <a href="javascript:void(0);"
                           class="submenu-toggle {{ request()->is('user_time_sheet') ? ' active' : '' }} {{ request()->is('user_time_sheet/*') ? ' active' : '' }}"
                           aria-expanded="false">
                            <span class="icon">
                                <i class="fa-solid fa-clock"></i>
                            </span>
                            <span class="label">Timesheets</span>
                            <span class="arrow">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </a>
                    
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('user_time_sheet') }}"
                                   class="{{ request()->is('user_time_sheet') ? ' active' : '' }}">
                                    <span class="icon">
                                        <i class="fa-solid fa-clock"></i>
                                    </span>
                                    <span>Time Sheet</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    @endif
                    
                    @if(isUserPermitted('report', 'menu'))
                    <div class="menu-item has-submenu">
                        <a href="javascript:void(0);"
                           class="submenu-toggle {{ request()->is('report') ? ' active' : '' }} {{ request()->is('report/*') ? ' active' : '' }}"
                           aria-expanded="false">
                            <span class="icon">
                                <i class="fa-solid fa-chart-column"></i>
                            </span>
                            <span class="label">Reports</span>
                            <span class="arrow">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </a>
                    
                        <ul class="submenu">
                            @if(isUserPermitted('month-report', 'list'))
                            <li>
                                <a href="{{ route('report.month') }}"
                                   class="{{ request()->is('report/month') ? ' active' : '' }}">
                                    <span class="icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                    <span>Month Report</span>
                                </a>
                            </li>
                            @endif
                    
                            @if(isUserPermitted('year-report', 'list'))
                            <li>
                                <a href="{{ route('report.year') }}"
                                   class="{{ request()->is('report/year') ? ' active' : '' }}">
                                    <span class="icon">
                                        <i class="fa-solid fa-calendar-days"></i>
                                    </span>
                                    <span>Year Report</span>
                                </a>
                            </li>
                            @endif
                    
                            @if(isUserPermitted('poject-report', 'list'))
                            <li>
                                <a href="{{ route('report.project') }}"
                                   class="{{ request()->is('report/project') ? ' active' : '' }}">
                                    <span class="icon">
                                        <i class="fa-solid fa-folder-open"></i>
                                    </span>
                                    <span>Project Report</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    @endif
                
                    <div class="menu-item has-submenu">
                        <a href="javascript:void(0);"
                           class="submenu-toggle {{ request()->is('suggestion') ? ' active' : '' }} {{ request()->is('suggestion/*') ? ' active' : '' }} {{ request()->is('bug') ? ' active' : '' }} {{ request()->is('bug/*') ? ' active' : '' }}"
                           aria-expanded="false">
                            <span class="icon">
                                <i class="fa-solid fa-bug"></i>
                            </span>
                            <span class="label">Bugs & Feedback</span>
                            <span class="arrow">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </a>
                    
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('suggestion') }}"
                                   class="{{ request()->is('suggestion') ? ' active' : '' }}">
                                    <span class="icon">
                                        <i class="fa-solid fa-lightbulb"></i>
                                    </span>
                                    <span>Suggestion List</span>
                                </a>
                            </li>
                    
                            <li>
                                <a href="{{ route('bug') }}"
                                   class="{{ request()->is('bug') ? ' active' : '' }}">
                                    <span class="icon">
                                        <i class="fa-solid fa-bug"></i>
                                    </span>
                                    <span>Bug List</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    @if(session()->get('pmz_user_type') == 'super_admin')
                    
                        <!-- Database Backup -->
                        <div class="menu-item has-submenu">
                        
                            <a href="#"
                               class="submenu-toggle collapsed {{ request()->is('databasebackup*') ? 'active' : '' }}"
                               aria-expanded="false">
                        
                                <span class="icon">
                                    <i class="fa-solid fa-database"></i>
                                </span>
                        
                                <span class="label">Database Backup</span>
                        
                                <span class="arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                        
                            </a>
                        
                            <ul class="submenu">
                        
                                <li>
                                    <a href="{{ route('databasebackup') }}"
                                       class="{{ request()->is('databasebackup*') ? 'active' : '' }}">
                                        <span class="icon"><i class="fa-solid fa-server"></i></span>
                                        <span>Database Backups</span>
                                    </a>
                                </li>
                        
                            </ul>
                        </div>
                    
                    @endif
                @endif
              </nav>
              
              <div class="side-profile">
                <div class="avatar-ns">
                    @if(session()->get('pmz_user_type') == 'super_admin')
                        <img src="{{asset('no_image/super.png')}}" class="avatar-img" alt="">
                    @elseif(session()->get('pmz_user_type') == 'company')
                        <img src="{{asset('no_image/company.png')}}" class="avatar-img" alt="">
                    @else
                        <img src="{{asset('no_image/user.png')}}" class="avatar-img" alt="">
                    @endif
                </div>
            
                <div>
                    <strong>
                        @if(session()->get('pmz_user_type') == 'super_admin')
                            {{ session()->get('pmz_user_first_name') }}
                        @elseif(session()->get('pmz_user_type') == 'company')
                            {{ session()->get('pmz_user_first_name') }}
                        @else
                            {{ session()->get('pmz_user_title') }}
                            {{ session()->get('pmz_user_first_name') }}
                            {{ session()->get('pmz_user_middle_name') }}
                            {{ strtoupper(substr(session()->get('pmz_user_last_name'), 0, 1)) }}
                        @endif
                    </strong>
            
                    <small>
                        @if(session()->get('pmz_user_type') == 'super_admin')
                            System Administrator
                        @elseif(session()->get('pmz_user_type') == 'company')
                            Business Account
                        @else
                            Personal Account
                        @endif
                    </small>
                </div>
            
                <span class="chev" style="margin-left:auto">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
              </div>
            </aside>
            
            
            <!-- Layout wrapper-->
                <!-- Layout navigation-->
                    
                    <!-- Main page content-->
                        <main class="main">
                            <!-- Top Bar -->
                            <header class="topbar">
                                <div class="title-wrap">
                                  <button class="menu-toggle" id="menuBtn" aria-label="Toggle menu" aria-expanded="false">
                                    <span class="hamburger" aria-hidden="true">
                                      <span></span><span></span><span></span>
                                    </span>
                                  </button>
                                  <div class="header-title">
                                    <h1>Welcome Back
                                        
                                        ! &#x1F44B;</h1>
                                    <p class="subtitle">Here's what's happening in Syncora today.</p>
                                  </div>
                                </div>
                                <div class="header-actions">
                                  <!-- <div class="search">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text" class="search-input" placeholder="Search anything..." aria-label="Search">
                                    <b>⌘K</b>
                                  </div>
                                  <div class="top-icon"><i class="fa-regular fa-bell"></i><span class="notif-badge">3</span></div>
                                  <div class="top-icon"><i class="fa-regular fa-comment-dots"></i></div>
                                  <div class="top-icon"><i class="fa-regular fa-circle-question"></i></div> -->
                                  <div class="avatar" data-dropdown>
                                        @if(session()->get('pmz_user_type') == 'super_admin')
                                            <img src="{{asset('no_image/super.png')}}" class="avatar-img" alt="">
                                        @elseif(session()->get('pmz_user_type') == 'company')
                                            <img src="{{asset('no_image/company.png')}}" class="avatar-img" alt="">
                                        @else
                                            <img src="{{asset('no_image/user.png')}}" class="avatar-img" alt="">
                                        @endif
                                
                                    <ul class="avatar-menu">
                                        <li>
                                            @if(session()->get('pmz_user_type') == 'super_admin')
                                                <a href="{{ route('profile') }}">
                                                    <i class="fa-regular fa-user"></i> Profile
                                                </a>
                                            @elseif(session()->get('pmz_user_type') == 'company')
                                                <a href="{{ route('company.official') }}">
                                                    <i class="fa-regular fa-user"></i> Profile
                                                </a>
                                            @else
                                                <a href="{{ route('user.official') }}">
                                                    <i class="fa-regular fa-user"></i> Profile
                                                </a>
                                            @endif
                                        </li>
                                
                                        <li>
                                            <a href="{{ route('change_password') }}">
                                                <i class="fa-solid fa-key"></i> Change Password
                                            </a>
                                        </li>
                                
                                        @if(session()->get('pmz_user_type') == 'super_admin')
                                        <li>
                                            <a href="{{ route('setting') }}">
                                                <i class="fa-solid fa-gear"></i> Settings
                                            </a>
                                        </li>
                                        @endif
                                
                                        <li class="divider"></li>
                                
                                        <li>
                                            <a href="{{ route('logout') }}">
                                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                                            </a>
                                        </li>
                                    </ul>
                                  </div>
                                </div>
                             </header>
                             
                            <section class="top-section">
                                <div class="date-pill" data-dropdown>
                                  <i class="fa-regular fa-calendar"></i>
                                  <span class="date-pill-text">{{date('l, d F Y')}}</span>
                                  <!-- <i class="fa-solid fa-chevron-down chev"></i>
                                  <ul class="date-pill-menu">
                                    <li>Today</li>
                                    <li>Yesterday</li>
                                    <li>Last 7 Days</li>
                                    <li>Last 30 Days</li>
                                    <li>This Month</li>
                                    <li>Last Month</li>
                                  </ul> -->
                                </div>
                              </section>
                             
                            <!-- Layout content-->
                            
                            @yield('content')
                        </main>
                    <!-- Footer-->
    
                    
        </div>
        
        
        <script src="{{asset('')}}admin/js/script-new.js"></script>
        <script src="{{asset('')}}admin/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script> -->
        <!-- Load global scripts-->
        <script type="module" src="{{asset('')}}admin/js/material.js"></script>
        <script src="{{asset('')}}admin/js/scripts.js"></script>
        <!--  Load Chart.js via CDN-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.0.2/chart.min.js" crossorigin="anonymous"></script>
        <!--  Load Chart.js customized defaults-->
        <script src="{{asset('')}}admin/js/charts/chart-defaults.js"></script>
        <!--  Load chart demos for this page-->
        <script src="{{asset('')}}admin/js/charts/demos/chart-pie-demo.js"></script>
        <script src="{{asset('')}}admin/js/charts/demos/dashboard-chart-bar-grouped-demo.js"></script>
        <!-- Load Simple DataTables Scripts-->
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="{{asset('')}}admin/js/datatables/datatables-simple-demo.js?v={{ @filemtime(public_path('admin/js/datatables/datatables-simple-demo.js')) ?: time() }}"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        <script src="{{asset('')}}admin/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="{{asset('')}}admin/ckeditor5/ckeditor.js"></script>

        <style type="text/css">
            .select2-dropdown {
                z-index: 99999;
            }
        </style>
        @yield('js_after')
        @include('partials.page_placeholders_script')

        <script type="text/javascript">
            
            function togglePassword(type) {
                const password = document.getElementById(type);
                const eye_off = document.getElementById(type+"_eye_off");
                const eye_on = document.getElementById(type+"_eye_on");

                if (password.type === "password") {
                    password.type = "text";
                    eye_off.style.display = "none";
                    eye_on.style.display = "block";
                } else {
                    password.type = "password";
                    eye_off.style.display = "block";
                    eye_on.style.display = "none";
                }
            }
        </script>
    </body>
</html>
