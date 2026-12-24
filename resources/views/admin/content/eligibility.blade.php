@extends('layouts.admin.dashboard')
@section('title', 'Content Management - Eligibility Page')
@section('stylesheets')
    <link rel="stylesheet" href="{{ asset('vendor/dataTable/datatables.min.css') }}">
    <style>
        .dataTable .dropdown .dropdown-toggle:after, .dataTable .dropup .dropdown-toggle:after, .dataTable .dropstart .dropdown-toggle:after, .dataTable .dropend .dropdown-toggle:after {
            content: unset;
        }
        div.dataTables_wrapper div.dataTables_length select {
            background-position: right 0.30rem center;
        }
    </style>
@endsection
@section('breadcrum')
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">CineAfri</a></li>
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Manage Content</li>
@endsection
@section('content')
    <div class="row">
        <div class="px-3">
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
        <div>
    </div>
    <div class="row">
        <div class="col-md-6 col-12">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0">
                            <h6>Eligibility List for Individual Members</h6>
                            <a href="javascript:void(0)" class="btn btn-sm btn-icon bg-gradient btn-primary" onclick="addItem('ind')">
                                <span class="btn-inner--icon"><i class="fas fa-plus-circle"></i></span>&nbsp;
                                <span class="btn-inner--text small">Add New Eligibility</span>
                            </a>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive px-2">
                                <table class="table align-items-center mb-0 dataTable" id="tableInd">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Eligibility</th>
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
        </div>
        <div class="col-md-6 col-12">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0">
                            <h6>Eligibility List for Company Members</h6>
                            <a href="javascript:void(0)" class="btn btn-sm btn-icon bg-gradient btn-primary" onclick="addItem('com')">
                                <span class="btn-inner--icon"><i class="fas fa-plus-circle"></i></span>&nbsp;
                                <span class="btn-inner--text small">Add New Eligibility</span>
                            </a>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive px-2">
                                <table class="table align-items-center mb-0 dataTable" id="tableCom">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Eligibility</th>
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
        </div>
    </div>


    <div class="modal fade" id="modal-notification" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal-" role="document">
            <div class="modal-content">
                <form id="delForm" method="post">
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
                            <h4 class="text-gradient text-danger mt-4">Do you want to remove this eligibility?</h4>
                            <p>Deleting this eligibility will also affect the data related to <strong>cineafri</strong> user.</p>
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

    <div class="modal fade" id="exampleModalMessage" tabindex="-1" role="dialog" aria-labelledby="exampleModalMessageTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Eligibility</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" id="editForm">
                        @csrf
                        <input type="hidden" name="eligibleId" id="eligibleId">
                        <div class="form-group">
                            <label for="eligibility-name" class="col-form-label">Eligibility:</label>
                            <input type="text" class="form-control @error('eligibilityName') is-invalid @enderror" id="eligibility-name" name="eligibilityName">
                            <div class="invalid-feedback">@error('eligibilityName') {{ $message }} @enderror</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn bg-gradient-primary" onclick="submitForm('editForm')">Edit Eligibility</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModalMessage2" tabindex="-1" role="dialog" aria-labelledby="exampleModalMessageTitle2" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel2">Add Eligibility</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" id="addForm">
                        @csrf
                        <div class="form-group">
                            <label for="eligibility-name" class="col-form-label">Eligibility:</label>
                            <input type="text" class="form-control @error('eligibilityName') is-invalid @enderror" name="eligibilityName">
                            <div class="invalid-feedback">@error('eligibilityName') {{ $message }} @enderror</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn bg-gradient-primary" onclick="submitForm('addForm')">Add Eligibility</button>
                </div>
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
        $("#tableInd").DataTable({
            autoWidth: false,
            scrollX: false,
            language: {
                paginate: {
                    previous: '<i class="fa fa-angle-left"></i>',
                    next: '<i class="fa fa-angle-right"></i>'
                }
            },
            processing: true,
            serverSide: true,
            ajax: {
                type: "POST",
                url: "{{ route('admin.cm.eligible', ['target' => 'ind']) }}",
            },
            columns: [
                null,
                { className: 'align-middle text-center' },
                { className: 'align-middle' },
            ],
            columnDefs: [{
                targets: [2],
                orderable: false,
                searchable: false
            }],
            order: [[0, "desc"]]
        });
        $("#tableCom").DataTable({
            autoWidth: false,
            scrollX: false,
            language: {
                paginate: {
                    previous: '<i class="fa fa-angle-left"></i>',
                    next: '<i class="fa fa-angle-right"></i>'
                }
            },
            processing: true,
            serverSide: true,
            ajax: {
                type: "POST",
                url: "{{ route('admin.cm.eligible', ['target' => 'com']) }}",
            },
            columns: [
                null,
                { className: 'align-middle text-center' },
                { className: 'align-middle' },
            ],
            columnDefs: [{
                targets: [2],
                orderable: false,
                searchable: false
            }],
            order: [[0, "desc"]]
        });

        const deleteItem = (target = "", item) => {
            let url = (target === "ind") ? "{{ route('admin.cm.del.eligible', ['target' => 'ind']) }}" : (target === "com") ? "{{ route('admin.cm.del.eligible', ['target' => 'com']) }}" : "";
            if (url === "") {
                console.error("Error : Invalid target value.");
                return;
            }
            document.getElementById("delForm").setAttribute("action", url);
            var myModal = new bootstrap.Modal(document.getElementById('modal-notification'), { backdrop: 'static' });
            myModal.show();
            document.getElementById('del-key').value = item;
        }

        const editItem = (target = "", key, data) => {
            let url = (target === "ind") ? "{{ route('admin.cm.edit.eligible', ['target' => 'ind']) }}" : (target === "com") ? "{{ route('admin.cm.edit.eligible', ['target' => 'com']) }}" : "";
            if (url === "") {
                console.error("Error : Invalid target value.");
                return;
            }
            document.getElementById("editForm").setAttribute("action", url);
            var myModal = new bootstrap.Modal(document.getElementById('exampleModalMessage'), { backdrop: 'static' });
            myModal.show();
            document.getElementById('eligibleId').value = key;
            document.getElementById('eligibility-name').value = data;
        }

        const addItem = (target = "") => {
            let url = (target === "ind") ? "{{ route('admin.cm.add.eligible', ['target' => 'ind']) }}" : (target === "com") ? "{{ route('admin.cm.add.eligible', ['target' => 'com']) }}" : "";
            if (url === "") {
                console.error("Error : Invalid target value.");
                return;
            }
            document.getElementById("addForm").setAttribute("action", url);
            var myModal = new bootstrap.Modal(document.getElementById('exampleModalMessage2'), { backdrop: 'static' });
            myModal.show();
        }

        const submitForm = (target) => {
            document.getElementById(target).submit();
        }
    </script>
@endsection
