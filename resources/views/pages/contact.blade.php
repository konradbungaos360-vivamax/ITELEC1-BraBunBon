@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

    <!-- Contact Introduction -->
    <section class="contact-hero">
        <div class="container">

            <div class="contact-banner">

                <span class="eyebrow">
                    We'd Love to Hear From You
                </span>

                <h1>Contact Us</h1>

                <p>
                    Have questions about our accommodations,
                    rental rates, or available spaces?
                    Send us a message.
                </p>

            </div>

        </div>
    </section>

    <!-- Contact Information and Form -->
    <section class="section">
        <div class="container contact-grid">

            <!-- Contact Information -->
            <aside class="contact-information">

                <h2>Get in Touch</h2>

                <p>
                    Let us help you find accommodation
                    that suits your student lifestyle
                    and budget.
                </p>

                <div class="contact-info-item">

                    <h3>Boarding House</h3>

                    <p>BraBunBon Boarding House</p>

                </div>

                <div class="contact-info-item">

                    <h3>Location</h3>

                    <p>Mandaue City, Cebu, Philippines</p>

                </div>

                <div class="contact-info-item">

                    <h3>Accommodation Inquiries</h3>

                    <p>
                        Private rooms, shared bed spaces,
                        rental rates, and vacancies.
                    </p>

                </div>

                <div class="contact-info-item">

                    <h3>Explore Our Rooms</h3>

                    <a href="{{ route('accommodations.index') }}"
                       class="btn btn-outline">

                        Browse Accommodations

                    </a>

                </div>

            </aside>

            <!-- Contact Form -->
            <div class="card contact-form-card">

                <h2>Send Us a Message</h2>

                <p class="contact-form-description">
                    Please complete all the fields below.
                </p>

                <form method="POST"
                      action="{{ url('/contact') }}"
                      class="contact-form">

                    @csrf

                    <!-- Full Name -->
                    <div class="contact-field">

                        <label for="name">
                            Full Name
                            <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Enter your full name"
                               maxlength="150"
                               autocomplete="name"
                               class="@error('name') input-error @enderror"
                               required>

                        @error('name')
                            <small class="contact-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <!-- Email Address -->
                    <div class="contact-field">

                        <label for="email">
                            Email Address
                            <span class="required-mark">*</span>
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Enter your email address"
                               maxlength="255"
                               autocomplete="email"
                               class="@error('email') input-error @enderror"
                               required>

                        @error('email')
                            <small class="contact-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <!-- Message -->
                    <div class="contact-field">

                        <label for="message">
                            Message
                            <span class="required-mark">*</span>
                        </label>

                        <textarea id="message"
                                  name="message"
                                  rows="6"
                                  maxlength="2000"
                                  placeholder="How can we help you?"
                                  class="@error('message') input-error @enderror"
                                  required>{{ old('message') }}</textarea>

                        @error('message')
                            <small class="contact-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <p class="contact-form-note">
                        Your information will only be used
                        to handle your accommodation inquiry.
                    </p>

                    <button type="submit"
                            class="btn btn-primary contact-submit"
                            disabled>

                        Send Message

                    </button>

                    <small class="contact-form-note">
                        Message submission will be enabled
                        once backend integration is completed.
                    </small>

                </form>

            </div>

        </div>
    </section>

@endsection