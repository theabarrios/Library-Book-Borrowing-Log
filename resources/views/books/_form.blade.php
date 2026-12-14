@csrf

<fieldset>
    <legend class="fs-5">Book details</legend>

    @foreach (['title' => 'Title', 'author' => 'Author', 'isbn' => 'ISBN',
               'category' => 'Category', 'copies_available' => 'Copies Available'] as $field => $label)
        <p class="mb-3">
            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
            <input id="{{ $field }}" name="{{ $field }}" class="form-control"
                   value="{{ old($field, $book->$field ?? ($field === 'copies_available' ? 1 : '')) }}">
            @error($field)
                <small class="d-block text-danger">{{ $message }}</small>
            @enderror
        </p>
    @endforeach
</fieldset>

<button type="submit" class="btn btn-success">Save</button>