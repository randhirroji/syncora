
@if(session()->get('pmz_user_is_update') == 1)
  <section class="company-profile-tabs">
    <div class="tabs">
        <a href="{{route('user.official')}}" class="tab {{ request()->is('user/official') ? ' active' : '' }}">Official</a>
        <a href="{{route('user.terms_and_condition')}}" class="tab {{ request()->is('user/terms_and_condition') ? ' active' : '' }}">Terms And Condition</a>
        <a href="{{route('user.responsibilities')}}" class="tab {{ request()->is('user/responsibilities') ? ' active' : '' }}">Responsibilities</a>
        <a href="{{route('user.role')}}" class="tab {{ request()->is('user/role') ? ' active' : '' }}">Role</a>
        <a href="{{route('user.personal')}}" class="tab {{ request()->is('user/personal') ? ' active' : '' }}">Personal</a>
        <a href="{{route('user.verification')}}" class="tab {{ request()->is('user/verification') ? ' active' : '' }}">Verification</a>
        <a href="{{route('user.asset')}}" class="tab {{ request()->is('user/asset') ? ' active' : '' }}">Asset</a>
        <a href="{{route('user.bank')}}" class="tab {{ request()->is('user/bank') ? ' active' : '' }}">Bank</a>
        <a href="{{route('user.technology')}}" class="tab {{ request()->is('user/technology') ? ' active' : '' }}">Technology</a>
        <a href="{{route('user.location')}}" class="tab {{ request()->is('user/location') ? ' active' : '' }}">Location</a>

        @if($communication_count > 0)
          <a href="{{route('user.communication')}}" class="tab {{ request()->is('user/communication') ? ' active' : '' }}">Communication</a>
        @endif
    </div>
  </section>

@else
  <section class="company-profile-tabs">
    <div class="tabs">
        <a href="javascript:void(0);" class="tab {{ request()->is('user/official') ? ' active' : '' }}">Official</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/terms_and_condition') ? ' active' : '' }}">Terms And Condition</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/responsibilities') ? ' active' : '' }}">Responsibilities</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/role') ? ' active' : '' }}">Role</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/personal') ? ' active' : '' }}">Personal</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/verification') ? ' active' : '' }}">Verification</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/asset') ? ' active' : '' }}">Asset</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/bank') ? ' active' : '' }}">Bank</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/technology') ? ' active' : '' }}">Technology</a>
        <a href="javascript:void(0);" class="tab {{ request()->is('user/location') ? ' active' : '' }}">Location</a>
        @if($communication_count > 0)
          <a href="javascript:void(0);" class="tab {{ request()->is('user/communication') ? ' active' : '' }}">Communication</a>
        @endif
    </div>
  </section>
@endif