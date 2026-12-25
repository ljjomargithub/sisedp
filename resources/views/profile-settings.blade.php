@extends('layouts.app')
@section('content')
    <div class="container-fluid flex-grow-1 container-p-y">
        <h4 class="font-weight-bold py-3 mb-0">Profile Settings</h4>

        <div class="row">
            <div class="col-lg-4">
                <div class="demo-vertical-spacing-sm bg-white rounded p-4 mb-4 clearfix">
                    6
                </div>
            </div>
            <div class="col-lg-8">
                <div class="demo-vertical-spacing-sm bg-white rounded p-4 mb-4 clearfix">

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        
                        <x-form-input name="name" label="Fullname" :value="$user['name']" />

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary mt-4">Update</button>
                        </div>
                        
                    </form>

                </div>

            </div>
        </div>

    </div>
@endsection  