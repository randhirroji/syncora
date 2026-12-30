@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Add Page Placeholder</h2>
          <p>Configure a placeholder for a specific page and field.</p>
          <div class="breadcrumb">Dashboard / CMS / Page Placeholders / Add</div>
        </div>
    </section>

    <section class="company-profile-content">
      @include('page_placeholder._form', ['formAction' => route('page_placeholder.save')])
    </section>

@endsection


@section('js_after')
    @include('page_placeholder._form_scripts')
@endsection
