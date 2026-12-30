@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Page Placeholder</h2>
          <p>Update the placeholder text for this page and field.</p>
          <div class="breadcrumb">Dashboard / CMS / Page Placeholders / Edit</div>
        </div>
    </section>

    <section class="company-profile-content">
      @include('page_placeholder._form', ['formAction' => route('page_placeholder.update'), 'details' => $details])
    </section>

@endsection


@section('js_after')
    @include('page_placeholder._form_scripts')
@endsection
