    <script type="text/javascript">
        var countries = <?php echo json_encode($country_list);?>;

        function selectCountry() {
            var country_type = document.getElementById('country_type').value;
            var selected = $('input[name="country"]:checked');
            var country = selected.val();
            var country_details = countries.find(item => item.id == country);

            if (country_details) {
                var targetDiv = document.getElementById(country_type + '_div');
                targetDiv.innerHTML = country_details.name;
                targetDiv.classList.remove('dangerBoader');
                document.getElementById(country_type).value = country_details.id;

                var modal = bootstrap.Modal.getInstance(document.getElementById('countryModal'));
                if (modal) modal.hide();
            } else {
                alert('Please select country');
            }
        }

        function clickCountry(index) {
            document.getElementById('country_type').value = index;
            $('#countrySearch').val('');
            $('.country-item').show();

            var currentVal = document.getElementById(index).value;
            $('input[name="country"]').prop('checked', false);
            if (currentVal) {
                $('input[name="country"][value="' + currentVal + '"]').prop('checked', true);
            }

            var modalObj = new bootstrap.Modal(document.getElementById('countryModal'));
            modalObj.show();
        }

        $(document).on('input keyup', '#countrySearch', function () {
            var value = $(this).val().toLowerCase();
            $('.country-item').each(function () {
                var country = $(this).find('span').text().toLowerCase();
                $(this).toggle(country.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.country-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });
    </script>
