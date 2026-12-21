<div class="modal fade" id="addDeploymentTargetModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content app-modal">
      <div class="app-modal-header">
        <div class="app-modal-header-left">
          <div class="app-modal-icon">
            <i class="fa-solid fa-server"></i>
          </div>
          <div>
            <h4 class="app-modal-title">Add New Deployment Target</h4>
            <p class="app-modal-subtitle">Create a new deployment target</p>
          </div>
        </div>
        <button type="button" class="app-modal-close" onclick="closeAddDeploymentTargetModal();">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <form onsubmit="return deploymentTargetFormValidation();">
        @csrf
        <div class="app-modal-body">
          <div class="form-field">
            <label for="new_dt_name">Name <span class="req">*</span></label>
            <input class="form-input" id="new_dt_name" type="text" name="name" placeholder="Enter deployment target name" />
          </div>
          <div class="app-modal-error" id="dt_modal_error"></div>
        </div>
        <div class="app-modal-footer login-location-actions">
          <button type="button" class="login-error-btn-outline" onclick="closeAddDeploymentTargetModal();">Cancel</button>
          <button type="submit" class="login-submit">
            <i class="fa-solid fa-check"></i> Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
