@extends('layouts.admin.dashboard')
@section('title', 'User Management')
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
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">User Management</li>
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Users List</h6>
                <a href="{{ route('admin.users.add') }}" class="btn btn-sm btn-icon bg-gradient btn-primary">
                    <span class="btn-inner--icon"><i class="fas fa-user-plus"></i></span>&nbsp;
                    <span class="btn-inner--text">Add New User</span>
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
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Username</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Membership Type</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Type</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">Status</th>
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

<div class="modal fade" id="modal-default" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="modal-title-default">User Details</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
               <div class="row">
                    <div class="col">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td><p class="fw-bold">ID</p></td>
                                        <td><p id="m-id"></p></td>
                                    </tr>
                                    <tr>
                                        <td><p class="fw-bold">Name</p></td>
                                        <td><p id="m-name"></p></td>
                                    </tr>
                                    <tr>
                                        <td><p class="fw-bold">Email</p></td>
                                        <td><p id="m-email"></p></td>
                                    </tr>
                                    <tr>
                                        <td><p class="fw-bold">Role</p></td>
                                        <td><p id="m-role"></p></td>
                                    </tr>
                                    <tr>
                                        <td><p class="fw-bold">Membership Type</p></td>
                                        <td><p id="m-mt"></p></td>
                                    </tr>
                                    <tr>
                                        <td><p class="fw-bold">Status</p></td>
                                        <td><p id="m-status"></p></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col" id="image-container">
                        <img class="img-fluid" alt="user-profile">
                    </div>
               </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="view-user" data-uid="" class="btn bg-gradient-primary" onclick="viewUser(event)">View All Details</button>
                <button type="button" class="btn btn-link  ml-auto" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-notification" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal-" role="document">
        <div class="modal-content">
            <form method="post" action="{{ route('admin.users.delete') }}">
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
                        <h4 class="text-gradient text-danger mt-4">Do you want to remove this user?</h4>
                        <p>All data associated with this account will also get deleted. Do you still want to delete this user?</p>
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
            <form method="post" action="{{ route('admin.users.status') }}">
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
                        <h4 class="text-gradient text-danger mt-4">Do you want to change status of this user?</h4>
                        <p>By changing user's status his/her account will get <strong>Active/Inactive</strong> depending on the current status of that user?</p>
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
            processing: true,
            serverSide: true,
            ajax: {
                type: "POST",
                url: "{{ route('admin.users.list') }}",
            },
            columns: [
                null,
                null,
                null,
                { className: 'align-middle text-center' },
                null,
                { className: 'align-middle text-center' },
                { className: 'align-middle text-center' },
                { className: 'align-middle' },
            ],
            columnDefs: [{
                targets: [4, 5, 6, 7],
                orderable: false,
                searchable: false
            }],
            order: [[0, "desc"]]
        });
    </script>
    <script>
        "use strict";
        const userDatail = (event, user) => {
            event.preventDefault();
            const imgBaseURL = `${window.location.origin}/membersFile/${btoa(user?.id)}/`;
            var myModal = new bootstrap.Modal(document.getElementById('modal-default'), { backdrop: 'static' });
            myModal.show();

            let imageContainer = document.getElementById("image-container");
            if (user?.detail !== null && user?.detail?.image !== null) {
                imageContainer.style.display = "block";
                imageContainer.querySelector("img").setAttribute("src", `${imgBaseURL}${user?.detail?.image}`);
            } else {
                imageContainer.style.display = "none";
            }

            document.getElementById('m-id').innerHTML = user?.id ?? "";
            document.getElementById('m-name').innerHTML = user?.name ?? "";
            document.getElementById('m-email').innerHTML = user?.email ?? "";
            document.getElementById('m-role').innerHTML = (user?.is_admin && user?.is_admin == 1) ? '<span class="badge bg-gradient-info">Admin</span>' : '<span class="badge bg-gradient-warning">Member</span>';
            document.getElementById('m-mt').innerHTML = (user?.is_company && user?.is_company == 1) ? 'Company' : 'Individual';
            document.getElementById('m-status').innerHTML = (user?.is_inactive && user?.is_inactive == 0) ? '<span class="badge bg-gradient-success">Active</span>' : '<span class="badge bg-gradient-danger">Inactive</span>';
            if (user?.is_admin && user?.is_admin == 1) {
                document.getElementById('view-user').style.display = "none";
            } else {
                document.getElementById('view-user').style.display = "block";
                document.getElementById('view-user').setAttribute('data-uid', btoa(user?.id));
            }
        }

        const delUser = (user) => {
            var myModal = new bootstrap.Modal(document.getElementById('modal-notification'), { backdrop: 'static' });
            myModal.show();
            document.getElementById('del-key').value = user;
        }

        const blockUser = (user, status) => {
            var myModal = new bootstrap.Modal(document.getElementById('modal-status'), { backdrop: 'static' });
            myModal.show();
            document.getElementById('user-key').value = user;
        }

        const viewUser = (event) => {
            event.preventDefault();
            const element = event.target;
            const uid = element.getAttribute('data-uid');
            const url = `${window.location.origin}/user/${encodeURIComponent(uid)}`;
            var myModal = new bootstrap.Modal(document.getElementById('modal-default'), { backdrop: 'static' });
            myModal.hide();
            window.open(url, '_blank');
        }
    </script>
@endsection
