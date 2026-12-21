    <script type="text/javascript">
        function syncSelectedTagsFromModal() {
            var selectedNames = [];
            var inputsHtml = '';

            $('#ideabox_tag_list .lc-chk:checked').each(function() {
                var id = $(this).val();
                var name = $(this).attr('data-name');
                selectedNames.push(name);
                inputsHtml += '<input type="hidden" name="tag_id[]" value="' + $('<div/>').text(id).html() + '">';
            });

            $('#tags').html(inputsHtml);

            if (selectedNames.length > 0) {
                $('#tags_div').text(selectedNames.join(', '));
            } else {
                $('#tags_div').text('Select Tag');
            }
        }

        function filterIdeaboxTagList() {
            var value = ($('#lcSearch').val() || '').toLowerCase();
            $('#ideabox_tag_list .lc-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        }

        function renderIdeaboxTagList(tagList, newlyCreatedId) {
            var selectedIds = {};
            $('#ideabox_tag_list .lc-chk:checked').each(function () {
                selectedIds[String($(this).val())] = true;
            });
            $('#tags input[name="tag_id[]"]').each(function () {
                selectedIds[String($(this).val())] = true;
            });
            if (newlyCreatedId !== undefined && newlyCreatedId !== null) {
                selectedIds[String(newlyCreatedId)] = true;
            }

            var listEl = $('#ideabox_tag_list');
            listEl.empty();

            (tagList || []).forEach(function (val) {
                var label = $('<label/>', { class: 'app-modal-item lc-item' });
                var span = $('<span/>', { class: 'app-modal-item-name' }).text(val.name);
                var checkbox = $('<input/>', {
                    type: 'checkbox',
                    class: 'form-check-input lc-chk',
                    value: val.id
                }).attr('data-name', val.name);

                if (selectedIds[String(val.id)]) {
                    checkbox.prop('checked', true);
                }

                label.append(span).append(checkbox);
                listEl.append(label);
            });

            filterIdeaboxTagList();
            syncSelectedTagsFromModal();
        }

        function formValidationModal() {
            var isReturn = true;
            var tagInput = document.getElementById('tag_name');
            var tagError = document.getElementById('tag_name_error');
            var tag_name = (tagInput.value || '').trim();

            tagError.innerHTML = '';

            if (tag_name) {
                tagInput.classList.remove('dangerBoader');
            } else {
                tagInput.classList.add('dangerBoader');
                tagError.innerHTML = 'Tag name is required.';
                isReturn = false;
            }

            if (isReturn) {
                $.get("{{route('ideabox.tag_save')}}", { name: tag_name })
                    .done(function (response) {
                        var res = typeof response === 'string' ? JSON.parse(response) : response;

                        if (res.status) {
                            var newId = res.latest_data ? res.latest_data.id : null;
                            renderIdeaboxTagList(res.result, newId);

                            var modalElement = document.getElementById('openModal');
                            var modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                            modal.hide();
                        } else {
                            tagError.innerHTML = res.message || 'Tag already exist.';
                        }
                    });
            }
        }

        function openTagModal() {
            document.getElementById('tag_name').classList.remove('dangerBoader');
            document.getElementById('tag_name').value = '';
            document.getElementById('tag_name_error').innerHTML = '';

            var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('openModal'));
            modal.show();
        }

        /* Select Tag Modal JS */
        function selectLaunchCountries() {
            syncSelectedTagsFromModal();

            var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('launchCountriesModal'));
            modal.hide();
        }

        function clickLaunchCountries(index) {
            var modalObj = bootstrap.Modal.getOrCreateInstance(document.getElementById('launchCountriesModal'));
            modalObj.show();
        }

        $(document).on('keyup input', '#lcSearch', function () {
            filterIdeaboxTagList();
        });
    </script>
