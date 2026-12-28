@extends('layouts.app')
@section('content')
    <div class="container-fluid flex-grow-1 container-p-y">
        
        <h4 class="font-weight-bold py-3 mb-0">On-the-Job Trainings</h4>
        <div class="text-muted small mt-0 mb-4 d-block breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="feather icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('allstudents') }}">Students</a></li>
                <li class="breadcrumb-item"><a href="{{ route('ojt') }}">On-the-Job Trainees</a></li>
            </ol>
        </div>
 

        <div class="row">

        
            <div class="col-lg-12">

            <div class="card">
                            <div class="card-header">BSIT On-the-Job Traininees</div>
                            <table class="table card-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th></th>
                                        <th>Student</th>
                                        <th>Company</th>
                                        <th>Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                      
                                    @forelse($ojts as $row)
                                     <tr>
                                        <th>{{ $loop->iteration }}</th>
                                        <td class="text-wrap" style="max-width:28px;"><img src="{{ $row['photo_path'] ? Storage::url($row['photo_path']) : asset('assets/img/default-avatar.png') }}"
                                                            class="rounded-circle border" 
                                                            alt=" " 
                                                            style="width: 40px; height: 40px; object-fit: cover;"></td>
                                        <td class="text-wrap" style="max-width: 100px;">{{ $row['fullname'] }}</td>
                                        <td class="text-wrap" style="max-width: 100px;">{{ $row['CompanyName'] }}</td>
                                        <td class="text-wrap" style="max-width: 250px;">{{ $row['CompanyAddress'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            No users found in the system database.
                                        </td>
                                    </tr>
                                @endforelse
                                    
                                </tbody>
                            </table>
                        </div>
                
            </div>

    </div>
@endsection  