@extends('layouts.app') 

@section('content')
    <div class="container-fluid flex-grow-1 container-p-y">
        
        <h4 class="font-weight-bold py-3 mb-0">Gradesheets</h4>
        <div class="text-muted small mt-0 mb-4 d-block breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="feather icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('grades') }}">Grades</a></li> 

            </ol>
        </div>
 

        <div class="row">

        
            <div class="col-lg-3">

              <div class="card mb-3">

              <div class="card-header"><a class="btn btn-primary " href="{{ route('grades') }}">Add New</a></div>

                <ul class="list-group list-group-flush">
                    @forelse( $myGrades as $row)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a class="text-dark" href="{{ route('grade.open', $row->id) }}">
                                {{ $row->coursecode }}<br />
                                {{ $row->program }} {{ $row->yrsec }}
                            </a>
                            @if ($row->status == "p")
                                <span class="badge badge-dark badge-pill">Pending</span>
                            @elseif($row->status == "v")
                                <span class="badge badge-primary badge-pill">Verification</span>
                            @elseif($row->status == "a")
                                <span class="badge badge-success  badge-pill">Approved</span>
                            @endif

                        </li>
                    @empty
                        
                    @endforelse
                </ul>
                 
                </div>
                
                    @include('layouts.submissionAccordion')
                 
  
            </div>


            <div class="col-lg-9">
            
                <div class="card">
                    
                            <div class="card-header">
                                <div class="row">

                                @foreach ($errors->all() as $error)
                                    <div class="alert alert-danger">
                                        {{ $error }}
                                    </div>
                                @endforeach

                                    <div class="col-lg-12 text-end mb-3 border-bottom border-dark border-5">
                                        <form action="{{ route('grade.status') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" value="a" name="status"  class="btn btn-success">Approve</button>
                                            <button type="submit" value="v" name="status"  class="btn btn-primary">Needs Verification</button>
                                        </form>
                                    </div>

                                <form id="gradeForm" action="{{ route('grades.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <div class="row">
                                        <div class="col-lg-6">     
                                           {{ $mygrade['coursecode'] }}     
                                         </div>
                                         <div class="col-lg-6">

                                        {{ $mygrade['coursecode'] }}
                                        
                                        </div>
                                        </div>                                         
                                    </div>
                                    
                                </form>

                                </div>
                            </div>
                            <div class="card card-body p-2">
                                @if( ! $myGrades)
                                <table class="table table-hover card-table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th width="60%">Students</th>
                                            <th>CS</th>
                                            <th>EX</th>
                                            <th>PE</th>
                                            <th>FG</th>
                                            <th>MG</th>
                                            <th>CG</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#</td>
                                            <td>Students</td>
                                            <td>CS</td>
                                            <td>EX</td>
                                            <td>PE</td>
                                            <td>FG</td>
                                            <td>MG</td>
                                            <td>CG</td>
                                        </tr>
                                        <tr>
                                            <td>#</td>
                                            <td>Students</td>
                                            <td>CS</td>
                                            <td>EX</td>
                                            <td>PE</td>
                                            <td>FG</td>
                                            <td>MG</td>
                                            <td>CG</td>
                                        </tr>
                                    </tbody>
                                </table>
                                @endif
                            </div>
                        </div>
            </div>

    </div>
@endsection  