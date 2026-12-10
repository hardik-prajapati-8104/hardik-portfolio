{{-- Runs before first paint so there is no light/dark or sidebar flash. --}}
<script>
    (function () {
        try {
            var t = localStorage.getItem('admin-theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', t);
            if (localStorage.getItem('admin-sidebar') === 'collapsed' && innerWidth >= 992) {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch (e) {}
    })();
</script>
