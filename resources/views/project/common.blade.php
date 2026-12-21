@php
  
  $project_details = \App\Models\Project::where('id',$project_id)->first();

  $is_completed_init = 0;
  if($project_details){
    $is_completed_init = $project_details->is_completed_init;
  }
@endphp
  
  <section class="company-profile-tabs">
    <div class="tabs">
      @if(isUserProjectPermitted('general-information',$role_id, 'list'))
        <a href="{{route('project.edit',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/edit') ? ' active' : '' }}">General Information</a>
      @endif
      @if(isUserProjectPermitted('nda',$role_id, 'list'))
        <a href="{{route('project.nda',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/nda') ? ' active' : '' }}">NDA</a>
      @endif
      @if(isUserProjectPermitted('version',$role_id, 'list'))
        <a href="{{route('project.version',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/version') ? ' active' : '' }}">Version</a>
      @endif
      @if(isUserProjectPermitted('user',$role_id, 'list'))
        <a href="{{route('project.user',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/user') ? ' active' : '' }}">Users</a>
      @endif
      @if(isUserProjectPermitted('scope',$role_id, 'list'))
        <a href="{{route('project.scope',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/scope') ? ' active' : '' }}">Scope</a>
      @endif
      @if(isUserProjectPermitted('modules',$role_id, 'list'))
        <a href="{{route('project.modules',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/modules') ? ' active' : '' }}">Modules</a>
      @endif
      @if(isUserProjectPermitted('time',$role_id, 'list'))
        <a href="{{route('project.time',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/time') ? ' active' : '' }}">Time</a>
      @endif
      @if(isUserProjectPermitted('third_party',$role_id, 'list'))
        <a href="{{route('project.third_party',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/third_party') ? ' active' : '' }}">Third Party</a>
      @endif
      @if(isUserProjectPermitted('test-case',$role_id, 'list'))
        <a href="{{route('project.test_case',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/test-case') ? ' active' : '' }}">Test Case</a>
      @endif
      @if(isUserProjectPermitted('change-request',$role_id, 'list'))
        <a href="{{route('project.change_request',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/change-request') ? ' active' : '' }}">Change Request</a>
      @endif
      @if(isUserProjectPermitted('maintenance',$role_id, 'list'))
        <a href="{{route('project.maintenance',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/maintenance') ? ' active' : '' }}">Maintenance</a>
      @endif
      @if(isUserProjectPermitted('task',$role_id, 'list'))
        <a href="{{route('project.task',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/task') ? ' active' : '' }}">Task</a>
      @endif
      @if(isUserProjectPermitted('roles',$role_id, 'list'))
        <a href="{{route('project.roles',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/roles') ? ' active' : '' }}">Roles</a>
      @endif
      @if(isUserProjectPermitted('assets',$role_id, 'list'))
        <a href="{{route('project.assets',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/assets') ? ' active' : '' }}">Assets</a>
      @endif
      @if(isUserProjectPermitted('updates',$role_id, 'list'))
        <a href="{{route('project.updates',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/updates') ? ' active' : '' }}">Updates</a>
      @endif
      @if(isUserProjectPermitted('faq',$role_id, 'list'))
        <a href="{{route('project.faq',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/faq') ? ' active' : '' }}">Faq</a>
      @endif
      @if(isUserProjectPermitted('notes',$role_id, 'list'))
        <a href="{{route('project.notes',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/notes') ? ' active' : '' }}">Notes</a>
      @endif
      @if(isUserProjectPermitted('issues',$role_id, 'list'))
        <a href="{{route('project.issues',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/issues') ? ' active' : '' }}">Issues</a>
      @endif
      @if(isUserProjectPermitted('test_event',$role_id, 'list'))
        <a href="{{route('project.test_event',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/test-event') ? ' active' : '' }}">Test Event</a>
      @endif
      @if(isUserProjectPermitted('deployment',$role_id, 'list'))
        <a href="{{route('project.deployment',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/deployment') ? ' active' : '' }}">Deployment</a>
      @endif
      @if(isUserProjectPermitted('meeting',$role_id, 'list'))
        <a href="{{route('project.meeting',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/meeting') ? ' active' : '' }}">Meeting</a>
      @endif
      @if(isUserProjectPermitted('dependencie',$role_id, 'list'))
        <a href="{{route('project.dependencie',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/dependencie') ? ' active' : '' }}">Dependency</a>
      @endif
      @if(isUserProjectPermitted('message',$role_id, 'list'))
        <a href="{{route('project.message',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/message') ? ' active' : '' }}">Message</a>
      @endif
      @if(isUserProjectPermitted('completed',$role_id, 'list'))
        <a href="{{route('project.completed',['project_id'=>$project_id])}}" class="tab {{ request()->is('project/completed') ? ' active' : '' }}">Completed</a>
      @endif
    </div>
  </section>