
{{-- ACCOMMODATION NAME --}}

<div class="admin-form-group">

    <label for="name">
        Accommodation Name <span class="admin-required">*</span>
    </label>

    <input
        type="text"
        id="name"
        name="name"
        maxlength="150"
        value="{{ old('name', $accommodation?->name) }}"
        placeholder="Example: Room 106"
        required
        class="admin-input @error('name') invalid @enderror">

    @error('name')
        <small class="admin-field-error">
            {{ $message }}
        </small>
    @enderror

</div>

{{-- CATEGORY --}}

<div class="admin-form-group">

    <label for="category_id">
        Category <span class="admin-required">*</span>
    </label>

    <select
        id="category_id"
        name="category_id"
        required
        class="admin-input @error('category_id') invalid @enderror">

        <option value="">
            Select a category
        </option>

        @foreach ($categories as $category)

            <option
                value="{{ $category->id }}"
                @selected(
                    (string) old(
                        'category_id',
                        $accommodation?->category_id
                    ) === (string) $category->id
                )>

                {{ $category->name }}

            </option>

        @endforeach

    </select>

    @error('category_id')
        <small class="admin-field-error">
            {{ $message }}
        </small>
    @enderror

</div>

{{-- DESCRIPTION --}}

<div class="admin-form-group">

    <label for="description">
        Description <span class="admin-required">*</span>
    </label>

    <textarea
        id="description"
        name="description"
        rows="5"
        maxlength="1000"
        placeholder="Describe the accommodation..."
        required
        class="admin-input @error('description') invalid @enderror">{{ old('description', $accommodation?->description) }}</textarea>

    @error('description')
        <small class="admin-field-error">
            {{ $message }}
        </small>
    @enderror

</div>

{{-- MONTHLY RENTAL RATE --}}

<div class="admin-form-group">

    <label for="rental_rate">
        Monthly Rental Rate (₱)
        <span class="admin-required">*</span>
    </label>

    <input
        type="number"
        id="rental_rate"
        name="rental_rate"
        min="0.01"
        max="99999999.99"
        step="0.01"
        value="{{ old('rental_rate', $accommodation?->rental_rate) }}"
        placeholder="Example: 3500.00"
        required
        class="admin-input @error('rental_rate') invalid @enderror">

    <small class="admin-field-help">
        Enter the monthly rental rate in Philippine pesos.
    </small>

    @error('rental_rate')
        <small class="admin-field-error">
            {{ $message }}
        </small>
    @enderror

</div>

{{-- CAPACITY --}}

<div class="admin-form-group">

    <label for="capacity">
        Capacity <span class="admin-required">*</span>
    </label>

    <input
        type="number"
        id="capacity"
        name="capacity"
        min="1"
        max="1000"
        step="1"
        value="{{ old('capacity', $accommodation?->capacity) }}"
        placeholder="Example: 1"
        required
        class="admin-input @error('capacity') invalid @enderror">

    <small class="admin-field-help">
        Maximum number of students the accommodation can hold.
    </small>

    @error('capacity')
        <small class="admin-field-error">
            {{ $message }}
        </small>
    @enderror

</div>

{{-- VACANCY INFORMATION --}}

@if (!$accommodation)

    <div class="admin-form-notice">

        <strong>Initial Vacancies</strong>

        <p>
            Initial vacancies will automatically equal the
            accommodation's capacity. All spaces will be
            available upon creation.
        </p>

    </div>

@endif
