    <script type="text/javascript">
        function openAddResponsibilityModal() {
            $('#resp_modal_error').html('');
            var nameEl = document.getElementById('new_resp_name');
            var roleTypeEl = document.getElementById('new_resp_role_type_id');
            var descEl = document.getElementById('new_resp_description');

            nameEl.classList.remove('dangerBoader');
            roleTypeEl.classList.remove('dangerBoader');
            nameEl.value = '';
            descEl.value = '';

            var selectedCategories = $('#user_role_type_id').val() || [];
            if (selectedCategories.length > 0) {
                roleTypeEl.value = selectedCategories[0];
            }

            var listModalEl = document.getElementById('responsibilityModal');
            var listModal = bootstrap.Modal.getInstance(listModalEl);
            if (listModal) {
                listModal.hide();
            }

            var addModalObj = bootstrap.Modal.getOrCreateInstance(document.getElementById('addResponsibilityModal'));
            addModalObj.show();
        }

        function closeAddResponsibilityModal() {
            var addModalEl = document.getElementById('addResponsibilityModal');
            var addModal = bootstrap.Modal.getInstance(addModalEl);
            if (addModal) {
                addModal.hide();
            }

            var listModalEl = document.getElementById('responsibilityModal');
            var listModalObj = bootstrap.Modal.getOrCreateInstance(listModalEl);
            listModalObj.show();
        }

        function responsibilityFormValidation() {
            $('#resp_modal_error').html('');
            var isValid = true;
            var roleTypeEl = document.getElementById('new_resp_role_type_id');
            var nameEl = document.getElementById('new_resp_name');
            var descEl = document.getElementById('new_resp_description');
            var roleTypeId = roleTypeEl.value;
            var respName = nameEl.value.trim();
            var company_id = {{ session()->get('pmz_user_company_id') ?: 'null' }};

            if (roleTypeId) {
                roleTypeEl.classList.remove('dangerBoader');
            } else {
                roleTypeEl.classList.add('dangerBoader');
                isValid = false;
            }

            if (respName) {
                nameEl.classList.remove('dangerBoader');
            } else {
                nameEl.classList.add('dangerBoader');
                isValid = false;
            }

            if (isValid) {
                var selectedCategories = $('#user_role_type_id').val() || [];
                $.post("{{ route('api.role_responsibility.add') }}", {
                    _token: "{{ csrf_token() }}",
                    company_id: company_id,
                    user_role_type_id: roleTypeId,
                    selected_user_role_type_ids: selectedCategories.join(','),
                    name: respName,
                    description: descEl.value
                }, function(response, status) {
                    if (status === "success") {
                        response = typeof response === 'string' ? JSON.parse(response) : response;
                        if (response.status == 200) {
                            responsibilities_data = response.data || [];
                            var rHtml = '';
                            responsibilities_data.forEach(function(val) {
                                var checked = (response.latest_data && val.id == response.latest_data.id) ? 'checked' : '';
                                rHtml += `<label class="app-modal-item resp-item">
                                            <span class="app-modal-item-name">${$('<div/>').text(val.name).html()}</span>
                                            <input type="radio" name="resp_radio" id="res_${val.id}" value="${val.id}" ${checked}>
                                          </label>`;
                            });
                            if (!rHtml) {
                                rHtml = '<div class="p-3 text-muted">No responsibilities found.</div>';
                            }
                            $('#responsibility_list_container').html(rHtml);
                            closeAddResponsibilityModal();
                        } else {
                            $('#resp_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }
    </script>
