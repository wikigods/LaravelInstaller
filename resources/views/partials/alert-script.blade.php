<script>
    (function () {
        var alert = document.getElementById('error_alert');
        var close = document.getElementById('close_alert');

        if (alert && close) {
            close.addEventListener('click', function () {
                alert.style.display = 'none';
            });
        }
    })();
</script>
