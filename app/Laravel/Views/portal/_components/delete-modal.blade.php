@once
    <div class="modal fade portal-modal" id="portalDeleteModal" tabindex="-1" aria-labelledby="portalDeleteModalLabel"
        aria-describedby="portalDeleteModalText" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="portal-modal__icon" aria-hidden="true">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>

                    <div class="portal-modal__copy">
                        <h2 class="portal-modal__title" id="portalDeleteModalLabel">Archive article?</h2>
                        <p class="portal-modal__text" id="portalDeleteModalText">
                            You're about to archive <strong data-delete-title>this article</strong>. It will be hidden
                            from the public site and can be restored later.
                        </p>
                    </div>

                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-footer">
                    <button class="portal-articles__button portal-articles__button--ghost" type="button"
                        data-bs-dismiss="modal">Cancel</button>

                    <form method="POST" data-delete-form>
                        @csrf
                        @method('DELETE')
                        <button class="portal-articles__button portal-articles__button--danger" type="submit">
                            Archive article
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endonce
