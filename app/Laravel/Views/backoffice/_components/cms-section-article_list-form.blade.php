@php
    $variants = \App\Laravel\Models\PageSection::variants('article_list');
    $sorts = [
        'newest' => 'Newest first',
        'oldest' => 'Oldest first',
        'most_viewed' => 'Most viewed',
    ];
@endphp

<form method="POST" action="{{ $formAction }}">
    @csrf
    @method($formMethod)
    <input type="hidden" name="type" value="article_list">

    <div class="cms-form-grid">
        <div class="cms-field">
            <label for="listVariant{{ $section->id }}">Layout</label>
            <select class="form-select" id="listVariant{{ $section->id }}" name="content[variant]">
                @foreach ($variants as $value => $label)
                    <option value="{{ $value }}" @selected(old('content.variant', $section->field('variant', 'grid')) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="cms-field">
            <label for="listSort{{ $section->id }}">Sort articles</label>
            <select class="form-select" id="listSort{{ $section->id }}" name="content[sort]">
                @foreach ($sorts as $value => $label)
                    <option value="{{ $value }}" @selected(old('content.sort', $section->field('sort', 'newest')) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="cms-field">
            <label for="listLimit{{ $section->id }}">How many articles</label>
            <input type="number" class="form-control @error('content.limit') is-invalid @enderror"
                id="listLimit{{ $section->id }}" name="content[limit]"
                value="{{ old('content.limit', $section->field('limit', 6)) }}" min="1" max="12" required>
            @error('content.limit')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="cms-field">
            <label for="listEyebrow{{ $section->id }}">Eyebrow</label>
            <input type="text" class="form-control" id="listEyebrow{{ $section->id }}"
                name="content[eyebrow]" value="{{ old('content.eyebrow', $section->field('eyebrow')) }}">
        </div>

        <div class="cms-field">
            <label for="listHeading{{ $section->id }}">Heading</label>
            <input type="text" class="form-control" id="listHeading{{ $section->id }}"
                name="content[heading]" value="{{ old('content.heading', $section->field('heading')) }}">
        </div>

        <div class="cms-field cms-form-grid--full">
            <div class="cms-check">
                <input type="checkbox" id="listVisible{{ $section->id }}" name="is_visible" value="1"
                    @checked(old('is_visible', $section->is_visible ?? true))>
                <label for="listVisible{{ $section->id }}">Show this section on the public page</label>
            </div>
        </div>
    </div>

    <div class="cms-form-footer">
        <button type="submit" class="cms-btn cms-btn--primary">
            <i class="bi bi-check2" aria-hidden="true"></i>
            Save section
        </button>
    </div>
</form>
