@extends('layouts.app')
@section('title')
    Personal Information - Student Admission Portal
@endsection

@section('subtitle')
    Student Admission Portal
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header pb-0">
                    <p class="text-uppercase text-sm">Personal Information</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.personal_info') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- ## Profile Image ## -->
                            <div class="col-md-12 mb-2">
                                <div class="form-group">
                                    <label for="profileImage" class="form-label">Profile Picture</label>
                                    <div class="d-flex align-items-center">
                                        <div class="position-relative mx-auto">
                                            <!-- Image Preview (initially hidden) -->
                                            <div id="imagePreviewContainer"
                                                class="avatar-xxl bg-light rounded-circle d-none align-items-center justify-content-center overflow-hidden">
                                                <img id="imagePreview" src="#" alt="Profile Preview"
                                                    class="w-100 h-100 object-fit-cover">
                                            </div>

                                            <!-- Profile Image Placeholder -->
                                            <div id="defaultPlaceholder"
                                                class="avatar-xxl bg-light rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="bi bi-person fs-1 text-muted"></i>
                                            </div>
                                            <!-- Upload Button -->
                                            <div class="position-absolute bottom-0 end-0">
                                                <label for="profileImage"
                                                    class="btn btn-sm btn-primary rounded-circle p-0 px-2 py-1 mb-0">
                                                    <i class="bi bi-camera-fill"></i>
                                                    <input type="file" id="profileImage" class="visually-hidden"
                                                        accept="image/*" name="image" required>
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ## Full Name ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Full Name</label>
                                    <input class="form-control" type="text" name="name" placeholder="Muhammad Ahsan"
                                        required>
                                </div>
                            </div>

                            <!-- ## Email Address ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Email address</label>
                                    <input class="form-control" name="email" type="email" placeholder="abc@example.com"
                                        required>
                                </div>
                            </div>

                            <!-- ## Student Phone no ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Student's Phone
                                        No.</label>
                                    <input class="form-control" name="phone_no" type="number" placeholder="03000000000"
                                        required>
                                </div>
                            </div>

                            <!-- ## Student CNIC ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Student's
                                        CNIC</label>
                                    <input class="form-control" type="number" name="cnic" placeholder="0000000000000"
                                        required>
                                </div>
                            </div>

                            <!-- ## Student DOB ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Date of Birth</label>
                                    <input class="form-control" name="dob" type="date" placeholder="0000000000000"
                                        required>
                                </div>
                            </div>

                            <!-- ## Gender ## -->
                            <div class="col-md-4">
                                <label for="gender" class="form-control-label">Gender</label>
                                <div class="d-flex">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="femaleGender"
                                            value="F" />
                                        <label class="form-check-label" for="femaleGender">Female</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="maleGender"
                                            value="M" checked />
                                        <label class="form-check-label" for="maleGender">Male</label>
                                    </div>
                                </div>
                            </div>

                            <!-- ## Guardian Name ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Guardian
                                        Name</label>
                                    <input class="form-control" name="gar_name" type="text"
                                        placeholder="Muhammad Ahsan" required>
                                </div>
                            </div>

                            <!-- ## Guardian Phone no ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Guardian's Phone
                                        No.</label>
                                    <input class="form-control" name="gar_phone" type="number"
                                        placeholder="03000000000" required>
                                </div>
                            </div>

                            <!-- ## Guardian CNIC ## -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Guardian's
                                        CNIC</label>
                                    <input class="form-control" name="gar_no" type="number"
                                        placeholder="0000000000000" required>
                                </div>
                            </div>

                            <!-- ## Postal Address ## -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Postal
                                        Address</label>
                                    <input class="form-control" name="postal_address" type="text"
                                        placeholder="Abc Block Punjab" required>
                                </div>
                            </div>

                            <!-- ## Permanent Address ## -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Permanent
                                        Address</label>
                                    <input class="form-control" name="perm_address" type="text"
                                        placeholder="Abc Block Punjab" required>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark">
                        <div class="text-end me-2">
                            <button type="submit" class="btn btn-primary">Next <i class="bi bi-arrow-right text-white text-sm opacity-10 ms-2"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
