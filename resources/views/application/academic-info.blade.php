@extends('layouts.app')
@section('title')
    Personal Information - Student Admission Portal
@endsection

@section('subtitle')
    Student Admission Portal
@endsection

@section('content')
<p class="text-uppercase text-sm">Academic Information</p>
<form action="{{ route('user.academic_info') }}" method="POST">
    @csrf
    <div class="row">
        <!-- ## Board for matriculation exam ## -->
        <div class="col-md-4">
            <label for="boardName" class="form-control-label">Board for Matriculation
                Exams</label>
            <select class="form-select" name="board">
                <option disabled selected>Select Board</option>
                <option value="2">Multan Board</option>
                <option value="3">DG Khan Board</option>
                <option value="4">Lahore Board</option>
            </select>
        </div>

        <!-- ## Total Marks ## -->
        <div class="col-md-4">
            <div class="form-group">
                <label for="example-text-input" class="form-control-label">Total Marks</label>
                <input class="form-control" name="t_marks" type="number" placeholder="1100">
            </div>
        </div>

        <!-- ## Obtained Marks ## -->
        <div class="col-md-4">
            <div class="form-group">
                <label for="example-text-input" class="form-control-label">Obtained
                    Marks</label>
                <input class="form-control" name="o_marks" type="number" placeholder="000">
            </div>
        </div>
    </div>
    <div class="ms-auto me-2">
        <a href="{{ route('user.personal_info') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left text-white text-sm opacity-10 me-2"></i>
            Previous</a>
        <button type="submit" class="btn btn-primary">Next 
            <i class="bi bi-arrow-right text-white text-sm opacity-10 ms-2"></i> </button>
    </div>
</form>
<hr class="horizontal dark">
@endsection
