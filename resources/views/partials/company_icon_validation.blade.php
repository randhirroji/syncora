<script type="text/javascript">
  function validateAllowedImageFile(inputId, errorId, showToast, isRequired, itemLabel) {
    var input = document.getElementById(inputId);
    var errorEl = document.getElementById(errorId);
    var allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp'];
    var allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/x-ms-bmp', 'image/x-windows-bmp'];
    var required = (typeof isRequired === 'undefined') ? true : !!isRequired;
    var label = itemLabel || 'company icon image';

    var showError = function(message) {
      if (input) {
        input.classList.add('dangerBoader');
      }
      if (errorEl) {
        errorEl.textContent = message;
        errorEl.classList.remove('d-none');
        errorEl.classList.add('d-block');
      }
      if (showToast && typeof toastr !== 'undefined') {
        toastr.error(message);
      }
    };

    if (!input || !input.files || input.files.length === 0) {
      if (required) {
        showError('Please select a ' + label + ' (JPG, PNG, GIF, BMP).');
        return false;
      }
      if (input) {
        input.classList.remove('dangerBoader');
      }
      if (errorEl) {
        errorEl.textContent = '';
        errorEl.classList.add('d-none');
        errorEl.classList.remove('d-block');
      }
      return true;
    }

    var file = input.files[0];
    var fileName = file.name || '';
    var ext = fileName.indexOf('.') !== -1 ? fileName.split('.').pop().toLowerCase() : '';
    var mime = (file.type || '').toLowerCase();

    if (allowedExtensions.indexOf(ext) === -1 || (mime && allowedMimeTypes.indexOf(mime) === -1)) {
      input.value = '';
      showError('Only JPG, PNG, GIF, BMP files are allowed.');
      return false;
    }

    input.classList.remove('dangerBoader');
    if (errorEl) {
      errorEl.textContent = '';
      errorEl.classList.add('d-none');
      errorEl.classList.remove('d-block');
    }
    return true;
  }

  function validateCompanyIconFile(showToast, isRequired) {
    return validateAllowedImageFile(
      @json($iconInputId ?? 'logo'),
      @json($iconErrorId ?? 'logoError'),
      showToast,
      isRequired,
      @json($iconLabel ?? 'company icon image')
    );
  }

  (function() {
    var targetInputId = @json($iconInputId ?? 'logo');
    var targetErrorId = @json($iconErrorId ?? 'logoError');
    var targetLabel = @json($iconLabel ?? 'company icon image');
    var imageInput = document.getElementById(targetInputId);
    if (imageInput) {
      imageInput.addEventListener('change', function() {
        validateAllowedImageFile(targetInputId, targetErrorId, true, {{ !empty($iconRequired) ? 'true' : 'false' }}, targetLabel);
      });
    }
  })();
</script>
