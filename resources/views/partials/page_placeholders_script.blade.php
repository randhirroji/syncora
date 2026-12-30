@php
  $__pagePlaceholders = get_page_placeholders();
@endphp
@if(!empty($__pagePlaceholders))
  <script type="text/javascript">
    (function () {
      var placeholderMap = @json($__pagePlaceholders);
      window.__pagePlaceholders = placeholderMap;

      function applyToElement(el, text) {
        if (!el || el.nodeType !== 1) return;
        var tag = el.tagName ? el.tagName.toLowerCase() : '';

        if (tag === 'input' || tag === 'textarea') {
          el.setAttribute('placeholder', text);
          return;
        }

        if (tag === 'select') {
          el.setAttribute('data-placeholder', text);
          for (var i = 0; i < el.options.length; i++) {
            if (el.options[i].value === '') {
              el.options[i].text = text;
              break;
            }
          }
          if (window.jQuery && window.jQuery(el).data('select2')) {
            var $container = window.jQuery(el).next('.select2-container');
            $container.find('.select2-selection__placeholder').text(text);
          }
          return;
        }

        if (el.hasAttribute('data-placeholder-key') || el.classList.contains('form-input')) {
          var hiddenTargetId = el.id && el.id.endsWith('_div') ? el.id.slice(0, -4) : null;
          var hiddenTarget = hiddenTargetId ? document.getElementById(hiddenTargetId) : null;
          if (!hiddenTarget || !hiddenTarget.value) {
            el.textContent = text;
          }
        }
      }

      function applyPlaceholders(root) {
        root = root || document;
        if (!root.querySelectorAll) return;

        var controls = root.querySelectorAll('input, textarea, select, [data-placeholder-key]');

        Object.keys(placeholderMap).forEach(function (key) {
          var text = placeholderMap[key];
          if (text === null || text === undefined) return;

          if (key.charAt(0) === '#' || key.charAt(0) === '.' || key.charAt(0) === '[') {
            try {
              root.querySelectorAll(key).forEach(function (el) {
                applyToElement(el, text);
              });
            } catch (e) {}
            return;
          }

          for (var i = 0; i < controls.length; i++) {
            var el = controls[i];
            var name = el.getAttribute('name') || '';
            var id = el.getAttribute('id') || '';
            var dataKey = el.getAttribute('data-placeholder-key') || '';
            if (
              name === key ||
              id === key ||
              dataKey === key ||
              name.indexOf(key + '[') === 0
            ) {
              applyToElement(el, text);
            }
          }

          var directById = document.getElementById(key);
          if (directById && (root === document || root.contains(directById))) {
            applyToElement(directById, text);
          }
        });
      }

      document.addEventListener('DOMContentLoaded', function () {
        applyPlaceholders(document);
        setTimeout(function () {
          applyPlaceholders(document);
        }, 0);

        if (typeof MutationObserver !== 'undefined' && document.body) {
          var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
              for (var i = 0; i < mutation.addedNodes.length; i++) {
                var node = mutation.addedNodes[i];
                if (node && node.nodeType === 1) {
                  applyPlaceholders(node);
                }
              }
            });
          });
          observer.observe(document.body, { childList: true, subtree: true });
        }
      });
    })();
  </script>
@endif
