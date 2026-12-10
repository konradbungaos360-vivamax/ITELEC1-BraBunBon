@extends('layouts.admin')

@section('title', 'Edit Accommodation')

@section('admin-heading', 'Edit Accommodation')

@section('admin-description',
    'Update accommodation information while preserving existing reservations.')

@section('admin-content')

<div class="admin-back-navigation">

    <a href="{{ route('admin.accommodations.index') }}"
       class="admin-btn admin-btn-outline">

        ← Back to Accommodations

    </a>

</div>

{{-- CURRENT ACCOMMODATION SUMMARY --}}

<section class="admin-card admin-form-card">

    <div class="admin-form-heading">

        <h2>{{ $accommodation->name }}</h2>

        <p>
            {{ $accommodation->category?->name
                ?? 'Uncategorized' }}
        </p>

    </div>

    <div class="admin-edit-summary">

        <article class="admin-edit-stat">

            <small>Current Capacity</small>

            <strong>
                {{ $accommodation->capacity }}
            </strong>

        </article>

        <article class="admin-edit-stat">

            <small>Current Vacancies</small>

            <strong>
                {{ $accommodation->vacancies }}
            </strong>

        </article>

        <article class="admin-edit-stat">

            <small>Allocated Spaces</small>

            <strong>
                {{ $allocatedSpaces }}
            </strong>

        </article>

    </div>

    <p class="admin-reservation-summary">

        Reservation records:
        <strong>
            {{ $accommodation->reservations_count }}
        </strong>

    </p>

</section>

{{-- EDIT ACCOMMODATION FORM --}}

<section class="admin-card admin-form-card">

    <div class="admin-form-heading">

        <h2>Accommodation Information</h2>

        <p>
            Modify the information below and save your changes.
        </p>

    </div>

    @if ($errors->any())

        <div class="admin-filter-errors"
             role="alert">

            <strong>
                Please correct the highlighted fields.
            </strong>

        </div>

    @endif

    @if ($accommodation->reservations_count > 0)

        <div class="admin-edit-warning">

            <strong>Existing Reservation History</strong>

            <p>
                This accommodation has existing reservation
                records. Its category cannot be changed.
                Capacity must not be lower than the number
                of allocated spaces.
            </p>

        </div>

    @endif

    <form
        method="POST"
        action="{{ route(
            'admin.accommodations.update',
            $accommodation
        ) }}"
        class="admin-management-form"
        novalidate>

        @csrf

        @method('PUT')

        @include('admin.accommodations._form')

        <div class="admin-form-notice">

            <strong>Automatic Vacancy Adjustment</strong>

            <p>
                Vacancies will automatically be recalculated
                based on the updated capacity and currently
                allocated spaces.
            </p>

            <p>
                Existing reservation records will not be
                deleted or changed by this operation.
            </p>

        </div>

        <div class="admin-form-actions">

            <button type="submit"
                    class="admin-btn">

                Update Accommodation

            </button>

            <a href="{{ route('admin.accommodations.index') }}"
               class="admin-btn admin-btn-outline">

                Cancel

            </a>

        </div>

    </form>

</section>

@endsection
