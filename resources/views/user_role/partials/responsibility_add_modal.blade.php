<div class="modal fade" id="addResponsibilityModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content app-modal">
      <div class="app-modal-header">
        <div class="app-modal-header-left">
          <div class="app-modal-icon">
            <i class="fa-solid fa-list-check"></i>
          </div>
          <div>
            <h4 class="app-modal-title">Add New Responsibility</h4>
            <p class="app-modal-subtitle">Create a new responsibility</p>
          </div>
        </div>
        <button type="button" class="app-modal-close" onclick="closeAddResponsibilityModal();">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <form onsubmit="return responsibilityFormValidation();">
        @csrf
        <div class="app-modal-body">
          <div class="form-field mb-3">
            <label for="new_resp_role_type_id">Role Category <span class="req">*</span></label>
            <select class="form-input" id="new_resp_role_type_id" name="user_role_type_id">
              <option value="">Select Role Category</option>
              @foreach($user_role_type_list as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-field mb-3">
            <label for="new_resp_name">Name <span class="req">*</span></label>
            <input class="form-input" id="new_resp_name" type="text" name="name" placeholder="Enter responsibility name" />
          </div>
          <div class="form-field">
            <label for="new_resp_description">Description</label>
            <textarea class="form-input" id="new_resp_description" name="description" rows="2" placeholder="Enter description (optional)"></textarea>
          </div>
          <div class="app-modal-error" id="resp_modal_error"></div>
        </div>
        <div class="app-modal-footer login-location-actions">
          <button type="button" class="login-error-btn-outline" onclick="closeAddResponsibilityModal();">Cancel</button>
          <button type="submit" class="login-submit">
            <i class="fa-solid fa-check"></i> Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
