<script type="text/javascript">
    if (typeof window.openTimePicker !== 'function') {
        window.openTimePicker = function(id) {
            var input = document.getElementById(id);
            if (!input) return;
            input.focus();
            if (typeof input.showPicker === 'function') {
                try {
                    input.showPicker();
                } catch (e) {}
            }
        };
    }

    document.querySelectorAll('.time-picker-input').forEach(function(input) {
        if (input.dataset.timePickerBound) return;
        input.dataset.timePickerBound = '1';
        input.style.cursor = 'pointer';
        input.addEventListener('click', function() {
            if (typeof this.showPicker === 'function') {
                try {
                    this.showPicker();
                } catch (e) {}
            }
        });
    });
</script>
