@php
  $selectedTagIds = $tag_list ?? [];
@endphp

    <div class="modal fade" id="launchCountriesModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Tag</h4>
                <p class="app-modal-subtitle">Choose tag from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search tag..." name="lcSearch" id="lcSearch">
            </div>

            <div class="app-modal-list" id="ideabox_tag_list">
              @foreach($ideabox_tag_list as $value)
                <label class="app-modal-item lc-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="checkbox" class="form-check-input lc-chk" value="{{$value->id}}" data-name="{{$value->name}}" @if(in_array($value->id, $selectedTagIds)) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectLaunchCountries();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-cubes"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Tag</h4>
                <p class="app-modal-subtitle">Create a new tag entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
            <div class="app-modal-body">
                <div class="form-field">
                  <label for="tag_name">Name <span class="req">*</span></label>
                  <input class="form-input" id="tag_name" type="text" name="name" placeholder="Enter name" />
                  <small class="text-danger" id="tag_name_error"></small>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="login-submit" onclick="formValidationModal();">
                <i class="fa-solid fa-check"></i> Save Tag
              </button>
            </div>
        </div>
      </div>
    </div>
