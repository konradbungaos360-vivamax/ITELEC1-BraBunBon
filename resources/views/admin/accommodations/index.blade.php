
@extends('layouts.admin')

@section('title', 'Manage Accommodations')

@section('admin-heading', 'Manage Accommodations')

@section('admin-description',
    'Manage accommodation details, rental rates and available spaces.')

@section('admin-content')

{{-- SEARCH AND FILTERS --}}

<section class="admin-card">

    <h2>Search and Filter</h2>

    @if ($errors->any())
        <div class="admin-filter-errors">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="GET"
          action="{{ route('admin.accommodations.index') }}"
          class="admin-filter-grid">

        <div class="admin-form-group">

            <label for="search">
                Search Accommodations
            </label>

            <input
                type="text"
                id="search"
                name="search"
                class="admin-input"
                value="{{ $search }}"
                maxlength="150"
                placeholder="Enter accommodation name...">

        </div>

        <div class="admin-form-group">

            <label for="category_id">
                Category
            </label>

            <select name="category_id"
                    id="category_id"
                    class="admin-input">

                <option value="">
                    All Categories
                </option>

                @foreach ($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        @selected($categoryId == $category->id)>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="admin-form-group">

            <label for="availability">
                Availability
            </label>

            <select name="availability"
                    id="availability"
                    class="admin-input">

                <option value="">
                    All Availability
                </option>

                <option value="available"
                    @selected($availability === 'available')>
                    Available
                </option>

                <option value="unavailable"
                    @selected($availability === 'unavailable')>
                    No Available Spaces
                </option>

            </select>

        </div>

        <div class="admin-filter-actions">

            <button type="submit"
                    class="admin-btn">
                Search
            </button>

            <a href="{{ route('admin.accommodations.index') }}"
               class="admin-btn admin-btn-outline">
                Reset
            </a>

        </div>

    </form>

</section>

{{-- ACCOMMODATION LISTING --}}

<section class="admin-card">

    <div class="admin-card-heading">

        <div>

            <h2>Accommodation List</h2>

            <p>
                Showing {{ $accommodations->total() }}
                accommodation(s).
            </p>

        </div>

        <a href="{{ route('admin.accommodations.create') }}"
           class="admin-btn">
            + Add Accommodation
        </a>

    </div>

    <div class="admin-table-wrapper">

        <table class="admin-table admin-accommodation-table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Accommodation</th>
                    <th>Category</th>
                    <th>Monthly Rate</th>
                    <th>Capacity</th>
                    <th>Vacancies</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($accommodations as $accommodation)

                    <tr>

                        <td>{{ $accommodation->id }}</td>

                        <td>

                            <strong>
                                {{ $accommodation->name }}
                            </strong>

                            <small class="admin-table-detail">

                                {{ $accommodation->reservations_count }}
                                reservation(s)

                            </small>

                        </td>

                        <td>

                            {{ $accommodation->category?->name
                                ?? 'Uncategorized' }}

                        </td>

                        <td class="admin-rate">

                            ₱{{ number_format(
                                $accommodation->rental_rate,
                                2
                            ) }}

                        </td>

                        <td>
                            {{ $accommodation->capacity }}
                        </td>

                        <td>
                            {{ $accommodation->vacancies }}
                        </td>

                        <td>

                            @if ($accommodation->vacancies > 0)

                                <span class="admin-status
                                    status-approved">
                                    Available
                                </span>

                            @else

                                <span class="admin-status
                                    status-rejected">
                                    No Available Spaces
                                </span>

                            @endif

                        </td>

                        <td>

                            
                        <div class="admin-table-actions">

                            {{-- EDIT ACCOMMODATION --}}

                            <a href="{{ route(
                                'admin.accommodations.edit',
                                $accommodation
                            ) }}"
                            class="admin-btn
                                    admin-btn-outline
                                    admin-btn-small">

                                Edit

                            </a>

                            {{-- DELETE ACCOMMODATION --}}

                            @if (
                                $accommodation->reservations_count === 0 &&
                                (int) $accommodation->capacity >= 1 &&
                                (int) $accommodation->vacancies ===
                                    (int) $accommodation->capacity
                            )

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'admin.accommodations.destroy',
                                        $accommodation
                                    ) }}"
                                    class="admin-delete-form"
                                    onsubmit="return confirm('Are you sure you want to delete this accommodation? This action cannot be undone.');">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="admin-btn
                                            admin-btn-danger
                                            admin-btn-small">

                                        Delete

                                    </button>

                                </form>

                            @else

                                <button
                                    type="button"
                                    class="admin-btn
                                        admin-btn-small
                                        admin-btn-protected"
                                    title="Accommodations with reservation history or allocated spaces cannot be deleted."
                                    disabled>

                                    Protected

                                </button>

                            @endif

                        </div>


                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="admin-empty">

                            <strong>
                                No accommodations found.
                            </strong>

                            <p>
                                Try changing your search
                                or filter selections.
                            </p>

                            <a href="{{ route(
                                'admin.accommodations.index'
                            ) }}"
                               class="admin-btn
                                      admin-btn-outline">
                                Clear Filters
                            </a>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}

    <div class="admin-pagination">

        <p>

            Showing
            {{ $accommodations->firstItem() ?? 0 }}
            to
            {{ $accommodations->lastItem() ?? 0 }}
            of
            {{ $accommodations->total() }}
            accommodations

        </p>

        @if ($accommodations->hasPages())

            <div class="admin-pagination-links">

                @if ($accommodations->onFirstPage())

                    <button class="admin-btn
                                   admin-btn-outline
                                   admin-btn-small"
                            type="button"
                            disabled>
                        Previous
                    </button>

                @else

                    <a href="{{ $accommodations->previousPageUrl() }}"
                       class="admin-btn
                              admin-btn-outline
                              admin-btn-small">
                        Previous
                    </a>

                @endif

                <span class="admin-page-number">

                    Page {{ $accommodations->currentPage() }}
                    of {{ $accommodations->lastPage() }}

                </span>

                @if ($accommodations->hasMorePages())

                    <a href="{{ $accommodations->nextPageUrl() }}"
                       class="admin-btn
                              admin-btn-outline
                              admin-btn-small">
                        Next
                    </a>

                @else

                    <button class="admin-btn
                                   admin-btn-outline
                                   admin-btn-small"
                            type="button"
                            disabled>
                        Next
                    </button>

                @endif

            </div>

        @endif

    </div>

</section>

@endsection
