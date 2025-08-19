@extends('layouts.app')
@section('title')
    Personal Information - Student Admission Portal
@endsection

@section('subtitle')
    Student Admission Portal
@endsection

@section('content')
<form action="{{ route('application.submit') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header pb-0">
            <p class="mb-0">Review Application</p>
        </div>
        <div class="card-body">
            <h5>Personal Information</h5>
            <pre>{{ print_r($data['personal'], true) }}</pre>

            <h5>Education</h5>
            <pre>{{ print_r($data['education'], true) }}</pre>

            <h5>Program</h5>
            <pre>{{ print_r($data['program'], true) }}</pre>
        </div>
        <div class="ms-auto me-2">
            <a href="{{ route('user.program_details') }}" class="btn btn-secondary">Previous</a>
            <button type="submit" class="btn btn-success">Submit Application</button>
        </div>
    </div>
</form>
@endsection
