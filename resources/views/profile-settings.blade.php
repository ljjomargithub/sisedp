@extends('layouts.app')
@section('content')
    <div class="container-fluid flex-grow-1 container-p-y">
        <h4 class="font-weight-bold py-3 mb-0">Account Settings</h4>
        <div class="text-muted small mt-0 mb-4 d-block breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href=""><i class="feather icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('profile') }}">Account Settings</a></li>
            </ol>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="demo-vertical-spacing-sm bg-white rounded p-4 mb-4 clearfix text-center">

                    <div class="d-flex flex-column align-items-center gap-2 max-width-300 mx-auto">

                        <img src="{{ $user['photo_path'] ? Storage::url($user['photo_path']) : asset('assets/img/default-avatar.png') }}"
                            alt="Profile Picture"
                            class="rounded-circle img-thumbnail mb-3"
                            style="width: 50%; object-fit: cover;">

                        <h5 class="mb-1 fw-bold">{{ $user['name'] }}</h5>

                        <p class="text-muted small mb-3"></p>

                    </div>

                            <!-- Action Buttons Layout -->
                            <div class="d-flex justify-content-center gap-2 max-width-300 mx-auto">
                                
                                <form action="{{ route('profile.photo.destroy') }}" method="POST" class="d-inline mr-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Are you sure you want to delete your profile photo?')">
                                        Delete
                                    </button>
                                </form>

                                <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <label for="photo-upload-input" class="btn btn-primary btn-sm px-3 mb-0">
                                        Change Photo
                                    </label>
                                    <input type="file" name="photo" id="photo-upload-input" class="d-none" onchange="this.form.submit()">
                                </form>

                                
                            </div>

                            <!-- Display Validation Errors Safely -->
                            @error('photo')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                

                </div>
            </div>
            <div class="col-lg-8">
                <div class="demo-vertical-spacing-sm bg-white rounded p-4 mb-4 clearfix">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <x-form-input name="name" label="Fullname" :value="$user['name']" />
                        <x-form-input name="myemail" disabled="disabled" label="Email Address" :value="$user['email']" />
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary mt-4">Update</button>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <h6 class="card-header">Password Settings</h6>
                    <div class="card-body">
                        <form action="{{ route('profile.PassUpdate') }}" method="POST">
                            @csrf
                            <x-form-input type="password" name="current_password"  label="Current Password" />
                            <x-form-input type="password" name="password" label="New Password" />
                            <x-form-input type="password" name="password_confirmation" label="Confirm Password" />
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary mt-4">Update</button>
                            </div>
                        </form>
                    </div>
                </div> 
            </div>
        </div>

    </div>
@endsection  