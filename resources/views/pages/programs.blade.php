@extends('layouts.app')
@section('title')
   Programs - Student Management Admin Portal
@endsection

@section('section')
   Programs
@endsection

@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mt-4 mb-4">
            <div class="card-header pb-0 d-flex">
              <h6>Programs Offer</h6>
              <button class="btn btn-primary btn-sm ms-auto">Add New</button>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Program Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Department</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Program</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div class="d-flex px-2 py-1">
                          <div>
                            <img src="{{ asset('img/team-2.jpg') }}" class="avatar avatar-sm me-3" alt="user1">
                          </div>
                          <div class="d-flex flex-column justify-content-center">
                            <h6 class="mb-0 text-sm">John Michael</h6>
                            <p class="text-xs text-secondary mb-0">john@creative-tim.com</p>
                          </div>
                        </div>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0">Information Sciences</p>
                      </td>
                      <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">BS IT (4 yrs)</span>
                      </td>
                      <td class="align-middle text-center text-sm">
                        <span class="badge badge-sm bg-gradient-success">Approved</span>
                      </td>
                      <td class="align-middle text-center">
                        {{-- Edit --}}
                        <a href="javascript:;" class="text-secondary font-weight-bold text-xs me-1" data-toggle="tooltip" data-original-title="Edit user">
                          <i class="bi bi-pencil text-primary text-lg"></i>
                        </a>

                        {{-- Delete--}}
                        <a href="javascript:;" class="text-secondary font-weight-bold text-xs me-1" data-toggle="tooltip" data-original-title="Edit user">
                          <i class="bi bi-trash text-danger text-lg"></i>
                        </a>
                        
                        {{-- Info --}}
                        <a href="javascript:;" class="text-secondary font-weight-bold text-xs me-1" data-toggle="tooltip" data-original-title="Edit user">
                          <i class="bi bi-eye text-info text-lg"></i>
                        </a>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
@endsection