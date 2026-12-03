@php
    $variants = \App\Laravel\Models\PageSection::variants('rich_text');
@endphp

<form method="POST" action="{{ $formAction }}">
    @csrf
    @method($formMethod)
    <input type="hidden" name="type" value="rich_text">

    <div class="cms-form-grid">
        <div class="cms-field">
            <label for="richVariant{{ $section->id }}">Layout</label>
            <select class="form-select" id="richVariant{{ $section->id }}" name="content[variant]">
                @foreach ($variants as $value => $label)
                    <option value="{{ $value }}" @selected(old('content.variant', $section->field('variant', 'standard')) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="cms-field">
            <label for="richEyebrow{{ $section->id }}">Eyebrow</label>
            <input type="text" class="form-control" id="richEyebrow{{ $section->id }}"
                name="content[eyebrow]" value="{{ old('content.eyebrow', $section->field('eyebrow')) }}">
        </div>

        <div class="cms-field cms-form-grid--full">
            <label for="richHeading{{ $section->id }}">Heading</label>
            <input type="text" class="form-control" id="richHeading{{ $section->id }}"
                name="content[heading]" value="{{ old('content.heading', $section->field('heading')) }}">
        </div>

        <div class="cms-field cms-form-grid--full">
            <label for="richBody{{ $section->id }}">Body</label>
            <textarea class="form-control" id="richBody{{ $section->id }}" name="content[body]"
                rows="7">{{ old('content.body', $section->field('body')) }}</textarea>
            <p class="cms-hint">Line breaks are preserved. Keep paragraphs separated by a blank line.</p>
        </div>

        <div class="cms-field cms-form-grid--full">
            <div class="cms-check">
                <input type="checkbox" id="richVisible{{ $section->id }}" name="is_visible" value="1"
                    @checked(old('is_visible', $section->is_visible ?? true))>
                <label for="richVisible{{ $section->id }}">Show this section on the public page</label>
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
