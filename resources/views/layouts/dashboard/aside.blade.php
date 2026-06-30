<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.css"
  integrity="sha512-Velp0ebMKjcd9RiCoaHhLXkR1sFoCCWXNp6w4zj1hfMifYB5441C+sKeBl/T/Ka6NjBiRfBBQRaQq65ekYz3UQ=="
  crossorigin="anonymous" referrerpolicy="no-referrer" />
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="index3.html" class="brand-link">
    <img src="{{asset('assets/dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo"
      class="brand-image img-circle elevation-3" style="opacity: 0.8" />
    <span class="brand-text font-weight-light">{{ Auth::user()->name ?? 'Guest' }}</span>
  </a>

  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        @if (Auth::check() && Auth::user()->image)
        <img src="{{ url('storage/uploads/images/' . Auth::user()->image) }}" data-toggle="lightbox"
          class="img-circle elevation-2" alt="User Image" />
        @else
        <img src="https://avatars.githubusercontent.com/u/37823431?v=4" data-toggle="lightbox"
          class="img-circle elevation-2" alt="Default User Image" />
        @endif
      </div>

      <div class="info">
        <a href="#" class="d-block">{{ Auth::user()->name ?? 'Guest User' }}</a>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-header">Content Management</li>
        <li class="nav-item">
          <a href="{{route('cities.index')}}" class="nav-link">
            <i class="nav-icon fa fa-city"></i>
            <p>Cities</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{route('workspace.index')}}" class="nav-link">
            <i class="nav-icon fa fa-layer-group"></i>
            <p>WorkSpace Categories</p>
          </a>
        </li>
        
        <li class="nav-header">Settings</li>
        <li class="nav-item ">
          <a href="#" class="nav-link">
            <i class="fa-solid fa-gear"></i>
            <p> Settings <i class="right fas fa-angle-left"></i> </p>
          </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
          <a href="{{route('cms.logout')}}" class="nav-link">
            <i class="fas fa-sign-out-alt"></i>
            <p> Logout </p>
          </a>
        </li>
        </ul>
        </li>
      </ul>
    </nav>
  </div>
</aside>

<script src="{{ asset('assets/plugins/filterizr/jquery.filterizr.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.min.js"
  integrity="sha512-Y2IiVZeaBwXG1wSV7f13plqlmFOx8MdjuHyYFVoYzhyRr3nH/NMDjTBSswijzADdNzMyWNetbLMfOpIPl6Cv9g=="
  crossorigin="anonymous" referrerpolicy="no-referrer"></script>