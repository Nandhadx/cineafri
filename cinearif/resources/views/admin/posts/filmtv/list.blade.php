@extends('layouts.admin.dashboard')
@section('title', 'Film & TV | Post Mangement')
@section('stylesheets')
    <link rel="stylesheet" href="{{ asset('vendor/dataTable/datatables.min.css') }}">
    <style>
        #dataTable .dropdown .dropdown-toggle:after, #dataTable .dropup .dropdown-toggle:after, #dataTable .dropstart .dropdown-toggle:after, #dataTable .dropend .dropdown-toggle:after {
            content: unset;
        }
        div.dataTables_wrapper div.dataTables_length select {
            background-position: right 0.30rem center;
        }
    </style>
@endsection
@section('breadcrum')
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">CineAfri</a></li>
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Post Management</a></li>
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Film & TV Jobs</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Film & TV Job List</h6>
                    <a href="{{ route('post.film.tv') }}" target="_blank" class="btn btn-sm btn-icon bg-gradient btn-primary">
                        <span class="btn-inner--icon"><i class="fas fa-user-plus"></i></span>&nbsp;
                        <span class="btn-inner--text">Post New Job</span>
                    </a>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    @error('critical')
                        <div class="alert alert-danger alert-dismissible fade text-white show mx-4" role="alert">
                            <span class="alert-icon"><i class="ni ni-bell-55"></i></span>
                            <span class="alert-text"><strong>Oops!</strong> {{ $message }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @enderror
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade text-white show mx-4" role="alert">
                            <span class="alert-icon"><i class="ni ni-like-2"></i></span>
                            <span class="alert-text"><strong>Success!</strong> {{session('success')}}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="table-responsive px-4">
                        <table id="dataTable" class="table align-items-center justify-content-center mb-0">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Title</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Posted By</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Location</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Start Date</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-notification" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal-" role="document">
        <div class="modal-content">
            <form method="post" action="{{ route('admin.post.job.del') }}">
                @csrf
                <input id="del-key" type="hidden" name="key" value="">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-notification">Your attention is required</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="py-3 text-center">
                        <i class="ni ni-bell-55 ni-3x"></i>
                        <h4 class="text-gradient text-danger mt-4">Do you want to remove this job?</h4>
                        <p>All data associated with this job will also get deleted. Do you still want to delete this job?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-white">Yes</button>
                    <button type="button" class="btn btn-link ml-auto" data-bs-dismiss="modal">No</button>
                </div>
            </form>
        </div>
        </div>
    </div>

    <div class="modal fade" id="modal-status" tabindex="-1" role="dialog" aria-labelledby="modal-status" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal-" role="document">
        <div class="modal-content">
            <form method="post" action="{{ route('admin.post.job.status') }}">
                @csrf
                <input id="user-key" type="hidden" name="key" value="">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-status">Your attention is required</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="py-3 text-center">
                        <i class="ni ni-bell-55 ni-3x"></i>
                        <h4 class="text-gradient text-danger mt-4">Do you want to change status of this job?</h4>
                        <p>By changing job's status it will become <strong>Active/Inactive</strong> depending on the current status of the job?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-white">Yes</button>
                    <button type="button" class="btn btn-link ml-auto" data-bs-dismiss="modal">No</button>
                </div>
            </form>
        </div>
        </div>
    </div>
@endsection
@section('scripts')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/dataTable/datatables.min.js') }}"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        }
    });
    $("#dataTable").DataTable({
        autoWidth: false,
        scrollX: false,
        language: {
            paginate: { 
                previous: '<i class="fa fa-angle-left"></i>',
                next: '<i class="fa fa-angle-right"></i>'
            }
        },
        // dom: '<"px-4"lf<"p-0"t>ip>',
        order: [[ 0, 'desc' ]],
        processing: true,
        serverSide: true,
        ajax: {
            type: "POST",
            url: "{{ route('admin.post.jobs') }}",
            
        },

        columns: [
            { className: 'align-middle' },
            { className: 'align-middle' },
            { className: 'align-middle' },
            { className: 'align-middle text-center' },
            { className: 'align-middle text-center' },
            { className: 'align-middle text-center' },
            { className: 'align-middle' },
        ],
        columnDefs: [{
            targets: [2, 3, 4, 5, 6],
            orderable: false,
            searchable: false
        }]
    });
</script>
<script>
    "use strict";
    const delJob = (user) => {
        var myModal = new bootstrap.Modal(document.getElementById('modal-notification'), { backdrop: 'static' });
        myModal.show();
        document.getElementById('del-key').value = user;
    }

    const blockJob = (user, status) => {
        var myModal = new bootstrap.Modal(document.getElementById('modal-status'), { backdrop: 'static' });
        myModal.show();
        document.getElementById('user-key').value = user;
    }
</script>
@endsection