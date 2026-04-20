 <!-- app-Header -->
 <div class="app-header header sticky">
     <div class="container-fluid main-container">
         <div class="d-flex">
             <a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-bs-toggle="sidebar" href="javascript:void(0)"></a>
             <!-- sidebar-toggle-->
             <a class="logo-horizontal " href="#">
                 <img src="#" class="header-brand-img desktop-logo" alt="logo">
                 <img src="#" class="header-brand-img light-logo1"
                     alt="logo">
             </a>

             <!-- LOGO -->
             <!-- @if(session()->has('impersonator_id'))
             <select id="userSwitcher" class="form-control w-25">
                 <option value="">Select</option>
                 @foreach($users as $user)
                 <option value="{{ $user->id }}"  {{ Auth::id() == $user->id ? 'selected' : '' }}>
                     {{ $user->company_name }}
                 </option>
                 @endforeach
             </select>
             @endif -->


             <div class="d-flex order-lg-2 ms-auto header-right-icons">
                 <div class="dropdown d-none">
                     <a href="javascript:void(0)" class="nav-link icon" data-bs-toggle="dropdown">
                         <i class="fe fe-search"></i>
                     </a>
                     <div class="dropdown-menu header-search dropdown-menu-start">
                         <div class="input-group w-100 p-2">
                             <input type="text" class="form-control" placeholder="Search....">
                             <div class="input-group-text btn btn-primary">
                                 <i class="fe fe-search" aria-hidden="true"></i>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!-- SEARCH -->
                 <button class="navbar-toggler navresponsive-toggler d-lg-none ms-auto" type="button"
                     data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent-4"
                     aria-controls="navbarSupportedContent-4" aria-expanded="false"
                     aria-label="Toggle navigation">
                     <span class="navbar-toggler-icon fe fe-more-vertical"></span>
                 </button>
                 <div class="navbar navbar-collapse responsive-navbar p-0">
                     <div class="collapse navbar-collapse" id="navbarSupportedContent-4">
                         <div class="d-flex order-lg-2">
                             <div class="dropdown d-lg-none d-flex">
                                 <a href="javascript:void(0)" class="nav-link icon" data-bs-toggle="dropdown">
                                     <i class="fe fe-search"></i>
                                 </a>
                                 <div class="dropdown-menu header-search dropdown-menu-start">
                                     <div class="input-group w-100 p-2">
                                         <input type="text" class="form-control" placeholder="Search....">
                                         <div class="input-group-text btn btn-primary">
                                             <i class="fa fa-search" aria-hidden="true"></i>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             <!-- SIDE-MENU -->
                             <div class="dropdown d-flex profile-1">
                                 <a href="javascript:void(0)" data-bs-toggle="dropdown" class="nav-link leading-none d-flex align-items-center">
                                     <!-- <img src="{{ asset('assets/images/users/21.jpg') }}" alt="profile-user"
                                         class="avatar  profile-user brround cover-image"> -->
                                         <!-- <i class="bi bi-person-circle fs-2"></i> 
                                          <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                            <i class="bi bi-person-fill fs-4 text-primary"></i>
                                        </div>-->
                                        
                                        <!-- User Icon -->
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                            <soan class="text-primary fs-6 fw-bold">{{ substr(Auth::user()->name ?? 'U',0,1) }}</span>
                                        </div>
                                        
                                 </a>
                                 <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                     <div class="drop-heading">
                                         <div class="text-center">
                                             <h5 class="text-dark mb-0 fs-14 fw-semibold">{{ Auth::user()->name }}</h5>
                                             <small class="text-muted">User</small>
                                         </div>
                                     </div>
                                     <div class="dropdown-divider m-0"></div>
                                     <!-- <a class="dropdown-item" href="#">
                                         <i class="dropdown-icon fe fe-user"></i> Profile
                                     </a> -->
                                     <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                         @csrf
                                         <button type="submit" class="dropdown-item" >
                                             <i class="dropdown-icon fe fe-alert-circle"></i> Sign out
                                         </button>
                                     </form>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- Not needed -->
 <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script>
     $(document).ready(function() {

         $('#userSwitcher').on('change', function() {
             var subscriber_id = $(this).val();
             if (subscriber_id !== '') {
                 $.ajax({
                     url: '/user/switch/' + subscriber_id,
                     type: 'POST',
                     data: {
                         _token: '{{ csrf_token() }}',
                         subscriber_id: subscriber_id
                     },
                     success: function(response) {
                         location.reload();
                     },
                     error: function(xhr) {
                         console.log(xhr.responseText);
                     }
                 });
             }
         });

     });
 </script> -->

 <!-- /app-Header -->