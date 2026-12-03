<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('portalSidebar');
        const toggle = document.getElementById('portalSidebarToggle');
        if (!sidebar || !toggle) return;

        const apply = (collapsed) => {
            sidebar.classList.toggle('portal-sidebar--collapsed', collapsed);
            toggle.setAttribute('aria-expanded', String(!collapsed));
        };

        apply(localStorage.getItem('portal-sidebar-collapsed') === '1');

        toggle.addEventListener('click', () => {
            const collapsed = !sidebar.classList.contains('portal-sidebar--collapsed');
            apply(collapsed);
            localStorage.setItem('portal-sidebar-collapsed', collapsed ? '1' : '0');
        });
    });
</script>

<script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
<script>
    document.querySelectorAll('.editor').forEach((element) => {
        ClassicEditor.create(element, {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', '|',
                'bulletedList', 'numberedList', 'link', '|',
                'fontColor', 'fontBackgroundColor', '|',
                'undo', 'redo'
            ],
            heading: {
                options: [{
                        model: 'paragraph',
                        title: 'Paragraph',
                        class: 'ck-heading_paragraph'
                    },
                    {
                        model: 'heading1',
                        view: 'h1',
                        title: 'Heading 1',
                        class: 'ck-heading_heading1'
                    },
                    {
                        model: 'heading2',
                        view: 'h2',
                        title: 'Heading 2',
                        class: 'ck-heading_heading2'
                    },
                    {
                        model: 'heading3',
                        view: 'h3',
                        title: 'Heading 3',
                        class: 'ck-heading_heading3'
                    }
                ]
            }
        }).catch((error) => console.error(error));
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('portalDeleteModal');
        if (!modal) return;

        const form = modal.querySelector('[data-delete-form]');
        const title = modal.querySelector('[data-delete-title]');

        modal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            const action = trigger?.dataset.deleteAction;

            if (!form || !title || !action) {
                event.preventDefault();
                return;
            }

            form.setAttribute('action', action);
            title.textContent = trigger.dataset.deleteTitle || 'this article';
        });
    });
</script>
