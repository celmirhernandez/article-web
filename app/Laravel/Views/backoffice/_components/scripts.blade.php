<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous">
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('backofficeSidebar');
        const toggle = document.getElementById('boSidebarToggle');
        if (!sidebar || !toggle) return;

        const apply = (collapsed) => {
            sidebar.classList.toggle('bo-sidebar--collapsed', collapsed);
            toggle.setAttribute('aria-expanded', String(!collapsed));
        };

        apply(localStorage.getItem('bo-sidebar-collapsed') === '1');

        toggle.addEventListener('click', () => {
            const collapsed = !sidebar.classList.contains('bo-sidebar--collapsed');
            apply(collapsed);
            localStorage.setItem('bo-sidebar-collapsed', collapsed ? '1' : '0');
        });
    });
</script>
