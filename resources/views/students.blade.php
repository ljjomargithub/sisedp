@extends('layouts.app')

@section('content')


<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">Students</h4>
    
       

    <div class="row">
        
     
        
    <div class="col-lg-5">

 
  
  <!-- Table Container Card -->
  <div class="card border-1">
      <div class="card-header">
      
      <div class="input-group">
            <div class="input-group-prepend">
                <span class="feather icon-search text-large"></span>
            </div>
            <input type="text" class="form-control" placeholder="Search">
            <div class="clearfix"></div>
        </div>
           
      </div>
    <div class="">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
       
        <tbody>
          @forelse($students as $row)
            <tr>
              <!-- Profile Avatar & Name Section -->
              <td class="ps-4">
                <div class="d-flex align-items-center gap-3">
                  <img src="{{ $row['photo_path'] ? Storage::url($row['photo_path']) : asset('assets/img/default-avatar.png') }}"
                       class="rounded-circle border" 
                       alt="{{ $row['name'] }}" 
                       style="width: 45px; height: 45px; object-fit: cover;margin-right:10px;">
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


        <div class="col-lg-7">


 
    <div class="card border-0 shadow-sm">

         
        <div class="card-body">

            <!-- Profile Header -->
            <div class="d-flex flex-column flex-md-row align-items-md-end mb-4">

                <img src="https://via.placeholder.com/150"
                     class="rounded-circle border border-4 border-white"
                     width="120" height="120"
                     alt="Profile">

                <div class="ms-md-3 mt-3 mt-md-0 flex-grow-1">
                    <h4 class="mb-1">John Doe</h4>
                    <p class="text-muted mb-0">Administrator</p>
                </div>
                <!--
                  <button class="btn btn-primary btn-sm mt-3 mt-md-0">
                      <i class="bi bi-pencil"></i> Edit Profile
                  </button>
                -->  
            </div>

            <hr>

            <!-- Personal Information -->
            <h6 class="fw-bold mb-3">Personal Information</h6>

            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted">Full Name</small>
                    <p class="fw-semibold mb-0">John Doe</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Email Address</small>
                    <p class="fw-semibold mb-0">john@example.com</p>
                </div>

                 

            </div>

        </div> 

       

             
        </div>
        </div>

    </div>
</div>
@endsection