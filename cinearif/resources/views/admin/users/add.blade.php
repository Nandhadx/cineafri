@extends('layouts.admin.dashboard')
@section('title', 'User Management - Add New User')
@section('breadcrum')
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">CineAfri</a></li>
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ route('admin.users.list') }}">User Management</a></li>
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Add User</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Add New User</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    @error('critical')
                        <div class="alert alert-danger alert-dismissible fade show text-white mx-4" role="alert">
                            <span class="alert-icon"><i class="ni ni-bell-55"></i></span>
                            <span class="alert-text"><strong>Oops!</strong> {{ $message }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @enderror

                    <form method="post" action="{{ route('admin.users.add') }}">
                        @csrf
                        <div class="row px-4">
                            <div class="form-group col-md-6">
                                <label for="name">Name/Contact Name (Optional)</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                                <div class="invalid-feedback">@error('name') {{ $message }} @enderror</div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="accountType">Account Type</label>
                                <select class="form-select @error('accountType') is-invalid @enderror" id="accountType" name="accountType">
                                    <option value="">Select Account Type</option>
                                    <option value="0">Individual</option>
                                    <option value="1">Company</option>
                                </select>
                                <div class="invalid-feedback">@error('accountType') {{ $message }} @enderror</div>
                            </div>
                        </div>

                        <div class="row px-4">
                            <div class="form-group col-md-6">
                                <label for="email">E-mail</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                                <div class="invalid-feedback">@error('email') {{ $message }} @enderror</div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="username">Username</label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}">
                                <div class="invalid-feedback">@error('username') {{ $message }} @enderror</div>
                            </div>
                        </div>

                        <div class="row px-4">
                            <div class="form-group col-md-6">
                                <label for="password">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="off" value="">
                                <div class="invalid-feedback">@error('password') {{ $message }} @enderror</div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" class="form-control" id="password_confirmation " name="password_confirmation" autocomplete="off" value="">
                            </div>
                        </div>

                        <div class="row px-4">
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="sub-admin" name="is_staff">
                                        <label class="form-check-label" for="sub-admin">Make this user a Sub Admin?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row px-4">
                            <div class="col-md-12">
                                <button type="submit" class="btn bg-gradient btn-primary">Add User</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection