    <script type="text/javascript">
        function setFieldValidationError(el, isValid) {
            if (!el) return;
            if (isValid) {
                el.classList.remove('dangerBoader');
            } else {
                el.classList.add('dangerBoader');
            }
        }

        function formValidation() {
            var isReturn = true;

            var requiredInputIds = [
                'post_date',
                'post_day',
                'content_category',
                'topic',
                'creative_asset',
                'graphic_links',
                'cta',
                'hashtags',
                'posting_time',
                'notes'
            ];

            requiredInputIds.forEach(function(id) {
                var el = document.getElementById(id);
                if (!el) return;
                var valid = el.value.trim() !== '';
                setFieldValidationError(el, valid);
                if (!valid) isReturn = false;
            });

            var pctInput = document.getElementById('posting_calendar_type_id');
            var pctDiv = document.getElementById('posting_calendar_type_id_div');
            var pctValid = !!(pctInput && pctInput.value.trim() !== '');
            setFieldValidationError(pctDiv, pctValid);
            if (!pctValid) isReturn = false;

            var postEl = document.getElementById('post');
            var postHtml = (typeof post !== 'undefined' && post && typeof post.getData === 'function')
                ? post.getData()
                : (postEl ? postEl.value : '');
            var postPlain = $('<div/>').html(postHtml).text().replace(/\u00a0/g, ' ').trim();
            var ckBox = postEl ? postEl.closest('.form-field').querySelector('.ck-editor') : null;
            var postValid = postPlain !== '';
            setFieldValidationError(ckBox || postEl, postValid);
            if (!postValid) isReturn = false;

            var socialEl = document.getElementById('social_media_platform');
            if (socialEl) {
                var selectedPlatforms = ($(socialEl).val() || []).filter(function(val) {
                    return val !== '';
                });
                var socialValid = selectedPlatforms.length > 0;
                var select2Selection = $(socialEl).next('.select2-container').find('.select2-selection').get(0);
                setFieldValidationError(select2Selection || socialEl, socialValid);
                if (!socialValid) isReturn = false;
            }

            if (!isReturn) {
                var firstInvalid = document.querySelector('.dangerBoader');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }

            return isReturn;
        }
    </script>
