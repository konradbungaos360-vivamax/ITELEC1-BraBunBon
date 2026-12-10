
@extends('layouts.admin')

@section('title', 'Add Accommodation')

@section('admin-heading', 'Add Accommodation')

@section('admin-description',
    'Create a new accommodation in the boarding house catalog.')

@section('admin-content')

<div class="admin-back-navigation">

    <a href="{{ route('admin.accommodations.index') }}"
       class="admin-btn admin-btn-outline">

        ← Back to Accommodations

    </a>

</div>

<section class="admin-card admin-form-card">

    <div class="admin-form-heading">

        <h2>Accommodation Information</h2>

        <p>
            Complete the required fields to add
            a new accommodation.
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

    <form
        method="POST"
        action="{{ route('admin.accommodations.store') }}"
        class="admin-management-form"
        novalidate>

        @csrf

        @include('admin.accommodations._form')

        <div class="admin-form-actions">

            <button type="submit"
                    class="admin-btn">

                Save Accommodation

            </button>

            <a href="{{ route('admin.accommodations.index') }}"
               class="admin-btn admin-btn-outline">

                Cancel

            </a>

        </div>

    </form>

</section>

@endsection
