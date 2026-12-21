
@if(session()->get('pmz_user_is_update') == 1)
  <ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <a href="{{route('company.official')}}" class="nav-link {{ request()->is('company/official') ? ' active' : '' }}">Official</a>
    </li>
    <li class="nav-item" role="presentation">
      <a href="{{route('company.identification')}}" class="nav-link {{ request()->is('company/identification') ? ' active' : '' }}">Identification</a>
    </li>
    <li class="nav-item" role="presentation">
      <a href="{{route('company.verification')}}" class="nav-link {{ request()->is('company/verification') ? ' active' : '' }}">Verification</a>
    </li>
    <li class="nav-item" role="presentation">
      <a href="{{route('company.branch')}}" class="nav-link {{ request()->is('company/branch') ? ' active' : '' }} {{ request()->is('company/branch/*') ? ' active' : '' }}">Branch</a>
    </li>
    @if($communication_count > 0)
      <li class="nav-item" role="presentation">
        <a href="{{route('company.communication')}}" class="nav-link {{ request()->is('company/communication') ? ' active' : '' }}">Communication</a>
      </li>
    @endif
  </ul>

@else
  <ul class="nav nav-tabs" id="myTab" role="tablist">
      <li class="nav-item" role="presentation">
        <a href="javascript:void(0);" class="nav-link {{ request()->is('company/official') ? ' active' : '' }}">Official</a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="javascript:void(0);" class="nav-link {{ request()->is('company/identification') ? ' active' : '' }}">Identification</a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="javascript:void(0);" class="nav-link {{ request()->is('company/verification') ? ' active' : '' }}">Verification</a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="javascript:void(0);" class="nav-link {{ request()->is('company/branch') ? ' active' : '' }} {{ request()->is('company/branch/*') ? ' active' : '' }}">Branch</a>
      </li>
    @if($communication_count > 0)
      <li class="nav-item" role="presentation">
        <a href="javascript:void(0);" class="nav-link {{ request()->is('company/communication') ? ' active' : '' }}">Communication</a>
      </li>
    @endif
  </ul>
@endif