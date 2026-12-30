@php
  $isEdit = isset($details) && $details;
  $currentStatus = old('status', $isEdit ? (string) $details->status : '1');
@endphp
<form action="{{ $formAction }}" method="post" onsubmit="return placeholderFormValidation();">
  @csrf
  @if($isEdit)
    <input type="hidden" name="id" value="{{ $details->id }}">
  @endif
  <div class="row g-4">
    <div class="col-xl-12">
      <div class="s-card form-card">
        <h3>Placeholder Details</h3>
        <div class="form-grid">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="form-field">
                <label for="page_name">Page Name</label>
                <input type="text" class="form-input" id="page_name" name="page_name" value="{{ old('page_name', $isEdit ? $details->page_name : '') }}" placeholder="e.g. Project Add">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-field">
                <label for="page_url">Page URL / Path <span class="req">*</span></label>
                <input type="text" class="form-input" id="page_url" name="page_url" value="{{ old('page_url', $isEdit ? $details->page_url : '') }}" placeholder="e.g. project/add or * for global">
                <small style="font-size: 11px; color: var(--muted); margin-top: 4px; display: block;">Enter route path such as <code>project/add</code>, <code>employee/add</code>, <code>login</code>, or <code>*</code> for all pages.</small>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-field">
                <label for="field_key">Field Key (Name / ID / Selector) <span class="req">*</span></label>
                <input type="text" class="form-input" id="field_key" name="field_key" value="{{ old('field_key', $isEdit ? $details->field_key : '') }}" placeholder="e.g. project_name, search, #email">
                <small style="font-size: 11px; color: var(--muted); margin-top: 4px; display: block;">Matches input/textarea/select <code>name</code>, <code>id</code>, array prefix (<code>social_media_link</code>), or CSS selector.</small>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-field">
                <label for="field_label">Field Label</label>
                <input type="text" class="form-input" id="field_label" name="field_label" value="{{ old('field_label', $isEdit ? $details->field_label : '') }}" placeholder="e.g. Project Name">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-field">
                <label for="placeholder_text">Placeholder Text <span class="req">*</span></label>
                <input type="text" class="form-input" id="placeholder_text" name="placeholder_text" value="{{ old('placeholder_text', $isEdit ? $details->placeholder_text : '') }}" placeholder="Enter placeholder text shown on site">
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-field">
                <label>Status <span class="req">*</span></label>
                <div class="status-radio-group">
                  <label class="status-radio-item form-input {{ (string) $currentStatus === '1' ? 'active' : '' }}" for="status_active">
                    <input type="radio" id="status_active" name="status" value="1" {{ (string) $currentStatus === '1' ? 'checked' : '' }}>
                    <span class="status-radio-circle green"></span>
                    <span class="status-radio-label">Active</span>
                  </label>
                  <label class="status-radio-item form-input {{ (string) $currentStatus === '0' ? 'active' : '' }}" for="status_inactive">
                    <input type="radio" id="status_inactive" name="status" value="0" {{ (string) $currentStatus === '0' ? 'checked' : '' }}>
                    <span class="status-radio-circle red"></span>
                    <span class="status-radio-label">Inactive</span>
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="company-profile-footer">
    <div class="s-card security-notice">
      <i class="fa-solid fa-shield-halved"></i> Changes take effect automatically on active pages.
    </div>
    <div class="company-actions">
      <a href="{{ route('page_placeholder') }}" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Cancel</a>
      <button type="submit" class="btn btn-primary">Submit <i class="fa-solid fa-arrow-right"></i></button>
    </div>
  </div>

  <div class="mb-5">&nbsp;</div>
</form>
