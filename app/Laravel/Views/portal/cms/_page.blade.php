<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $page->title }}</h1>
        <p class="text-muted mb-0">/{{ $page->slug }}</p>
    </div>

    <form method="POST" action="{{ route('portal.cms.sections.store', ['page' => $page->slug]) }}"
        class="d-flex flex-wrap align-items-center gap-2">
        @csrf
        <label class="visually-hidden" for="section-type">Section type</label>
        <select class="form-select form-select-sm" id="section-type" name="type" style="min-width: 9rem;">
            @foreach (\App\Laravel\Models\PageSection::options() as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark btn-sm">Add section</button>
    </form>
</div>

<div class="card">
    <div class="card-body">
        <h2 class="h5 mb-3">Sections</h2>

        @if ($page->sections->isEmpty())
            <p class="text-muted mb-0">No sections yet.</p>
        @else
            <ul class="list-group list-group-flush">
                @foreach ($page->sections as $section)
                    <li class="list-group-item px-0">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small">#{{ $loop->iteration }}</span>
                                <span>{{ \App\Laravel\Models\PageSection::definition($section->type)['label'] ?? $section->type }}</span>
                                <span class="badge {{ $section->is_visible ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $section->is_visible ? 'Visible' : 'Hidden' }}
                                </span>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <a href="{{ route('portal.cms.sections.edit', ['page' => $page->slug, 'section' => $section->id]) }}"
                                    class="btn btn-outline-dark btn-sm">Edit</a>

                                <form method="POST"
                                    action="{{ route('portal.cms.sections.duplicate', ['page' => $page->slug, 'section' => $section->id]) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">Duplicate</button>
                                </form>

                                <form method="POST"
                                    action="{{ route('portal.cms.sections.toggle', ['page' => $page->slug, 'section' => $section->id]) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                        {{ $section->is_visible ? 'Hide' : 'Show' }}
                                    </button>
                                </form>

                                <form method="POST"
                                    action="{{ route('portal.cms.sections.move', ['page' => $page->slug, 'section' => $section->id]) }}">
                                    @csrf
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm"
                                        @disabled($loop->first) aria-label="Move section up">
                                        <i class="bi bi-arrow-up" aria-hidden="true"></i>
                                    </button>
                                </form>

                                <form method="POST"
                                    action="{{ route('portal.cms.sections.move', ['page' => $page->slug, 'section' => $section->id]) }}">
                                    @csrf
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm"
                                        @disabled($loop->last) aria-label="Move section down">
                                        <i class="bi bi-arrow-down" aria-hidden="true"></i>
                                    </button>
                                </form>

                                <form method="POST"
                                    action="{{ route('portal.cms.sections.destroy', ['page' => $page->slug, 'section' => $section->id]) }}"
                                    onsubmit="return confirm('Delete this section?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
