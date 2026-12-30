    <script type="text/javascript">
        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        function placeholderFormValidation() {
            var isReturn = true;
            ['page_url', 'field_key', 'placeholder_text'].forEach(function(fieldId) {
                var el = document.getElementById(fieldId);
                if (el && el.value.trim() !== '') {
                    el.classList.remove('dangerBoader');
                } else if (el) {
                    el.classList.add('dangerBoader');
                    isReturn = false;
                }
            });
            return isReturn;
        }
    </script>
