<script type="text/javascript">
    function filterLeaveByType(leaveType) {
        document.getElementById('filter_leave_type').value = leaveType;
        document.getElementById('leaveListFilterForm').submit();
    }
    function filterLeaveByMonth(month) {
        var monthInput = document.getElementById('filter_leave_month');
        if (monthInput) {
            monthInput.value = month;
        }
        document.getElementById('leaveListFilterForm').submit();
    }
</script>
