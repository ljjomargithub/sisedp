@extends('layouts.app')
@section('content')
    <div class="container-fluid flex-grow-1 container-p-y">
        
        <h4 class="font-weight-bold py-3 mb-0">On-the-Job Training</h4>
        <div class="text-muted small mt-0 mb-4 d-block breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="feather icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('ojt') }}">On-the-Job Training</a></li>
            </ol>
        </div>
 

        <div class="row">

        
            <div class="col-lg-9">
                
            
                <div class="card mb-4">
                    <h6 class="card-header">Information</h6>
                    <div class="card-body">
                        <form action="{{ route('addojt') }}" method="post">
                            @csrf
                            <strong>Memorandom of Agreement</strong>
                            <hr/>

                            <x-form-input type="text" layout="horizontal" name="fullname" label="Full Name" :value="$ojtData['fullname'] ?? ''" />
                            <x-form-input type="text" layout="horizontal" name="currentaddress" label="Current Address" :value="$ojtData['currentaddress'] ?? ''" />
                            
                            <x-form-input type="text" layout="horizontal" name="CompanyName" label="Company Name" :value="$ojtData['CompanyName'] ?? ''" />
                            <x-form-input type="text" layout="horizontal" name="CompanyAddress" label="Company Address" :value="$ojtData['CompanyAddress'] ?? ''" />
                            <x-form-input type="text" layout="horizontal" name="cmpcoorfn" label="OJT Coordinator" :value="$ojtData['cmpcoorfn'] ?? ''" />
                            <x-form-input type="text" layout="horizontal" name="cmpcoorjp" label="OJT Coor's Job Description" :value="$ojtData['cmpcoorjp'] ?? ''" />
                            <x-form-input type="text" layout="horizontal" name="guardian" label="Guardian" :value="$ojtData['guardian'] ?? ''" />

                            <strong>Endorsement Letter</strong>
                            <hr />

                            <x-form-input type="text" layout="horizontal" name="endrecpfn" label="Recipient" :value="$ojtData['endrecpfn'] ?? ''" />

                            <x-form-input type="text" layout="horizontal" name="endrecpjp" label="Recipient's Job Description" :value="$ojtData['endrecpjp'] ?? ''" />

                            <strong>Student's Contact Details</strong>
                            <hr />

                            <x-form-input type="text" layout="horizontal" name="messgracc" label="Messenger Account" :value="$ojtData['messgracc'] ?? ''" />

                            <div class="form-group row">
                                <div class="col-sm-10 col-lg-9 ml-sm-auto">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </div>
                             
                        </form>

                    </div>
                </div>

                 
 
            </div>

            <div class="col-lg-3">

                <strong>Attachments</strong>
                <br />
                <br />
                <a href="{{ route('word.ojtmoa') }}" class="btn btn-outline-danger">
                    <i class="feather icon-paperclip"></i> Memo of Agreement
                </a>
                <br />
                <br />
                <button type="button" class="btn btn-outline-danger">
                    <i class="feather icon-thumbs-up"></i> Endorsement Letter
                </button>
            </div>
          
        </div>

    </div>
@endsection  