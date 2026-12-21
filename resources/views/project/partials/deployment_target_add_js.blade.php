    <script type="text/javascript">
        function openAddDeploymentTargetModal() {
            $('#dt_modal_error').html('');
            var nameEl = document.getElementById('new_dt_name');
            nameEl.classList.remove('dangerBoader');
            nameEl.value = '';

            var listModalEl = document.getElementById('deploymentTargetModal');
            var listModal = bootstrap.Modal.getInstance(listModalEl);
            if (listModal) {
                listModal.hide();
            }

            var addModalObj = bootstrap.Modal.getOrCreateInstance(document.getElementById('addDeploymentTargetModal'));
            addModalObj.show();
        }

        function closeAddDeploymentTargetModal() {
            var addModalEl = document.getElementById('addDeploymentTargetModal');
            var addModal = bootstrap.Modal.getInstance(addModalEl);
            if (addModal) {
                addModal.hide();
            }

            var listModalEl = document.getElementById('deploymentTargetModal');
            var listModalObj = bootstrap.Modal.getOrCreateInstance(listModalEl);
            listModalObj.show();
        }

        function deploymentTargetFormValidation() {
            $('#dt_modal_error').html('');
            var nameEl = document.getElementById('new_dt_name');
            var dtName = nameEl.value.trim();
            var company_id = {{ session()->get('pmz_user_company_id') ?: 'null' }};

            if (dtName) {
                nameEl.classList.remove('dangerBoader');
            } else {
                nameEl.classList.add('dangerBoader');
                return false;
            }

            var checkedIds = [];
            $('.dt-chk:checked').each(function() {
                checkedIds.push(String($(this).val()));
            });

            $.post("{{ route('api.deployment_target.add') }}", {
                _token: "{{ csrf_token() }}",
                company_id: company_id,
                name: dtName
            }, function(response, status) {
                if (status === "success") {
                    response = typeof response === 'string' ? JSON.parse(response) : response;
                    if (response.status == 200) {
                        var latestId = response.latest_data ? String(response.latest_data.id) : null;
                        if (latestId && checkedIds.indexOf(latestId) === -1) {
                            checkedIds.push(latestId);
                        }
                        var html = '';
                        (response.data || []).forEach(function(val) {
                            var isChecked = checkedIds.indexOf(String(val.id)) !== -1 ? 'checked' : '';
                            var safeName = $('<div/>').text(val.name).html();
                            html += `<label class="app-modal-item dt-item justify-content-between align-items-center">
                                      <span class="app-modal-item-name">${safeName}</span>
                                      <input type="checkbox" class="form-check-input dt-chk" value="${val.id}" data-name="${safeName}" ${isChecked}>
                                    </label>`;
                        });
                        $('#deployment_target_modal_list').html(html);
                        closeAddDeploymentTargetModal();
                    } else {
                        $('#dt_modal_error').html(response.message);
                    }
                }
            });

            return false;
        }
    </script>
