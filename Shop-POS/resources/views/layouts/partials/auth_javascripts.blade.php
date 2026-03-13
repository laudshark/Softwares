<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        var statusSpan = document.getElementById('status_span');
        if (! statusSpan) {
            return;
        }

        var message = statusSpan.dataset.msg;
        if (! message) {
            return;
        }

        var banner = document.createElement('div');
        banner.className = 'auth-status-banner';
        banner.textContent = message;

        var container = document.querySelector('.right-col') || document.body;
        container.insertBefore(banner, container.firstChild);
    });
</script>
