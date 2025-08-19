@extends('layouts.app')
@section('title')
    Dashboard - Student Admission Portal
@endsection

@section('subtitle')
    Student Admission Portal
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header pb-0">
                    @if (session('success'))
                        <div class="alert alert-primary alert-dismissible fade show text-white" role="alert">
                            <span class="alert-text"><strong>Success!</strong> {{ session('success') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        </div>
                    @endif

                    <div class="text-uppercase text-dark">
                        <p class="mb-0">Admission Application Rules & Instructions</p>
                    </div>
                    <hr class="horizontal dark">

                </div>

                <div class="card-body">
                    <p class="text-muted">
                        Please read the following instructions carefully before filling out the application form:
                        <br><br>
                        • All information must be accurate and verifiable.<br>
                        • Use your own CNIC and valid email address.<br>
                        • Upload a clear profile picture.<br>
                        • Once submitted, the application cannot be modified.<br>
                        • False information may result in rejection of your application.<br>
                        • You must select your program, campus, and slot carefully.<br>
                        • Incomplete forms will not be processed.<br>
                        • Your academic details must match your board-issued certificate.<br>
                        • Applications without guardian information will not be accepted.<br>
                    </p>
                </div>
                <div class="ms-auto me-4">
                    <button type="button" class="btn btn-primary"><a href="{{route('user.personal_info')}}" class="text-white">Apply</a></button>
                </div>
                <hr class="horizontal dark">
            </div>

        </div>
    @endsection
