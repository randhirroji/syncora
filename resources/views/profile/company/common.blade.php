
@if(session()->get('pmz_user_is_update') == 1)
  <section class="company-profile-tabs">
    <div class="tabs">
        <a href="{{route('company.official')}}" class="tab {{ request()->is('company/official') ? ' active' : '' }}">Official</a>
        <a href="{{route('company.identification')}}" class="tab {{ request()->is('company/identification') ? ' active' : '' }}">Identification</a>
        <a href="{{route('company.verification')}}" class="tab {{ request()->is('company/verification') ? ' active' : '' }}">Verification</a>
        <a href="{{route('company.branch')}}" class="tab {{ request()->is('company/branch') ? ' active' : '' }} {{ request()->is('company/branch/*') ? ' active' : '' }}">Branch</a>
        @if($communication_count > 0)
            <a href="{{route('company.communication')}}" class="tab {{ request()->is('company/communication') ? ' active' : '' }}">Communication</a>
        @endif
    </div>
  </section>

@else
  <section class="company-profile-tabs">
    <div class="tabs">
        <a href="javascript:void(0);" class="tab {{ request()->is('company/official') ? ' active' : '' }}">Official</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('company/identification') ? ' active' : '' }}">Identification</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('company/verification') ? ' active' : '' }}">Verification</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('company/branch') ? ' active' : '' }} {{ request()->is('company/branch/*') ? ' active' : '' }}">Branch</a>
        @if($communication_count > 0)
            <a href="javascript:void(0);" class="tab {{ request()->is('company/communication') ? ' active' : '' }}">Communication</a>
        @endif
    </div>
  </section>
@endif