@extends('layouts.master')

@section('content')
<section class="section py-5">
    <div class="container" data-aos="fade-up">

        <div class="section-title text-center mb-5">
            <h2>My Profile</h2>
            <p>Manage your account information</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                {{-- Update Profile Info --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header fw-bold">
                        <i class="bi bi-person"></i> Profile Information
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                {{-- Update Password --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header fw-bold">
                        <i class="bi bi-lock"></i> Update Password
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                {{-- Delete Account --}}
                <div class="card shadow-sm border-0 mb-4 border-danger">
                    <div class="card-header fw-bold text-danger">
                        <i class="bi bi-trash"></i> Delete Account
                    </div>
                    <div class="card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
@endsection