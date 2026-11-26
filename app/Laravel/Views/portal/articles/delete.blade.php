<div class="modal fade portal-article-modal" id="articleDeleteModal" tabindex="-1"
    aria-labelledby="articleDeleteModalTitle" aria-describedby="articleDeleteModalBody">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="" id="articleDeleteForm">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <div>
                        <p class="portal-article-modal__eyebrow">Move to trash</p>
                        <h2 class="modal-title" id="articleDeleteModalTitle">Delete article?</h2>
                    </div>
                    <button type="button" class="btn-close portal-article-modal__close" data-bs-dismiss="modal"
                        aria-label="Close delete dialog"></button>
                </div>

                <div class="modal-body">
                    <p class="portal-article-modal__copy" id="articleDeleteModalBody">
                        Move <strong data-article-delete-title>this article</strong> to the trash? It will be hidden
                        from the active list, but you can restore it later from the deleted articles view.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="portal-article-modal__cancel" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="portal-article-modal__confirm">
                        Move to trash
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #articleDeleteModal .modal-content {
        border: 1px solid var(--portal-line);
        border-top: 3px solid var(--portal-gold);
        border-radius: 2px;
        background-color: var(--portal-paper);
        box-shadow: 0 24px 64px rgba(34, 34, 34, 0.18);
    }

    #articleDeleteModal .modal-header {
        align-items: flex-start;
        padding: clamp(1.1rem, 4vw, 1.5rem) clamp(1.1rem, 4vw, 1.5rem) 0.6rem;
        border-bottom: 0;
    }

    #articleDeleteModal .modal-title {
        color: var(--portal-ink);
        font-family: "Playfair Display", serif;
        font-size: clamp(1.25rem, 4vw, 1.5rem);
        font-weight: 600;
        line-height: 1.2;
    }

    #articleDeleteModal .modal-body {
        padding: 0 clamp(1.1rem, 4vw, 1.5rem) 1.35rem;
    }

    #articleDeleteModal .modal-footer {
        gap: 0.6rem;
        padding: 0 clamp(1.1rem, 4vw, 1.5rem) clamp(1.1rem, 4vw, 1.5rem);
        border-top: 0;
    }

    .portal-article-modal__eyebrow {
        margin: 0 0 0.35rem;
        color: var(--portal-gold);
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .portal-article-modal__copy {
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.92rem;
        line-height: 1.65;
    }

    .portal-article-modal__copy strong {
        color: var(--portal-ink);
        font-weight: 600;
    }

    .portal-article-modal__cancel,
    .portal-article-modal__confirm {
        padding: 0.72rem 1.15rem;
        border-radius: 2px;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.13em;
        line-height: 1.2;
        text-transform: uppercase;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .portal-article-modal__cancel {
        border: 1px solid var(--portal-line);
        background-color: transparent;
        color: var(--portal-muted);
    }

    .portal-article-modal__cancel:hover {
        border-color: var(--portal-navy);
        background-color: var(--portal-sand);
        color: var(--portal-navy);
    }

    .portal-article-modal__confirm {
        border: 1px solid #8A2B2B;
        background-color: #8A2B2B;
        color: #FFFFFF;
    }

    .portal-article-modal__confirm:hover {
        border-color: #6F2222;
        background-color: #6F2222;
        color: #FFFFFF;
    }

    .portal-article-modal__cancel:focus-visible,
    .portal-article-modal__confirm:focus-visible,
    .portal-article-modal__close:focus-visible {
        outline: 2px solid var(--portal-violet);
        outline-offset: 3px;
    }
</style>
