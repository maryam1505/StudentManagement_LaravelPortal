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
                <p class="text-uppercase text-sm">Program Details</p>
            </div>
            <div class="card-body">
                <form action="{{ route('user.program_info') }}" method="POST">
                    @csrf
                    <div class="row mb-2">
                        <!-- ## Program Information ## -->
                        <div class="col-md-4">
                            <label for="programName" class="form-control-label">Program Information</label>
                            <select class="form-select" name="program">
                                <option disabled selected>Select Program</option>
                                <option value="1">FSc</option>
                                <option value="2">FA</option>
                                <option value="3">ICS</option>
                                <option value="4">ICOM</option>
                            </select>
                        </div>
                        <!-- ## Campus ## -->
                        <div class="col-md-4">
                            <label for="programName" class="form-control-label">Campus</label>
                            <select class="form-select" name="campus">
                                <option disabled selected>Select Campus</option>
                                <option value="1">Multan Campus</option>
                                <option value="2">DG Khan Campus</option>
                                <option value="3">Lahore Campus</option>
                            </select>
                        </div>
                        <!-- ## Slot ## -->
                        <div class="col-md-4">
                            <label for="programName" class="form-control-label">Slot</label>
                            <select class="form-select" name="slot">
                                <option disabled selected>Select Slot</option>
                                <option value="2">Morning</option>
                                <option value="3">Evening</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-end me-2">
                        <a href="{{ route('user.academic_info') }}" class="btn btn-secondary"><i class="bi bi-arrow-left text-white text-sm opacity-10 ms-2"></i> Previous</a>
                        <button type="submit" class="btn btn-primary">Next 
                            <i class="bi bi-arrow-right text-white text-sm opacity-10 ms-2"></i> </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<hr class="horizontal dark">
@endsection
