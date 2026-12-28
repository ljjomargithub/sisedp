@extends('layouts.app')

@section('content')


<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">Teachers</h4>
    
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Add new teacher</div>
                <div class="card-body">
                 <form action="{{ route('SendLink') }}" method="POST">
                        @csrf <!-- Required for security -->       
                    <!-- Row 1: First and Last Name -->
                    <div class="row">
                        <div class="col-md">
                             <x-form-input name="name" label="Fullname"  />
                        </div>                       
                    </div>

                    <!-- Row 2: Email and Phone -->
                    <div class="row">
                        <div class="col-md">
                             <x-form-input name="email" label="Email Address" />
                        </div>
                        
                    </div>
  
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-2"> 
                        <button type="submit" class="btn btn-primary px-4">Send Link</button>
                    </div>
                </form>
            </div>
        </div>
        </div>
     
        
    <div class="col-lg-8">

 
  
        <!-- Table Container Card -->
        <div class="card border-1">
          <div class="card-header">
              <i class="fas fa-user me-1"></i>
              Teachers
          </div>
          <div class="">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
            
              <tbody>
                @forelse($teachers as $row)
                  <tr>
                    <!-- Profile Avatar & Name Section -->
                    <td class="ps-4">
                      <div class="d-flex align-items-center gap-3">
                        <img src="{{ $row['photo_path'] ? Storage::url($row['photo_path']) : asset('assets/img/default-avatar.png') }}"
                            class="rounded-circle border" 
                            alt="{{ $row['name'] }}" 
                            style="width: 45px; height: 45px; object-fit: cover;">
                        <div>
                          <h6 class="mb-0 fw-semibold">{{ $row['name'] }}</h6>
                          <span class="text-secondary">{{ $row['email'] }}</span>
                        </div>
                      </div>
                    </td>
                    
                
                    
                    
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                      No users found in the system database.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          </div>
        </div> 



             
        </div>
        
    </div>

</div>
@endsection