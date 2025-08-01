<!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
 <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <meta name="csrf-token" content="{{ csrf_token() }}">

     <title>@yield('title', 'Listrik App')</title>

     <link rel="dns-prefetch" href="//fonts.bunny.net">
     <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <style>
         body {
             font-family: 'Nunito', sans-serif;
             background-color: #f8f9fa;
         }
         .navbar {
             background-color: #007bff; /* Warna biru primer */
         }
         .navbar-brand, .nav-link {
             color: #fff !important;
         }
         .navbar-brand:hover, .nav-link:hover {
             color: #e2e6ea !important;
         }
         .dropdown-menu {
             background-color: #007bff;
             border: none;
         }
         .dropdown-item {
             color: #fff !important;
         }
         .dropdown-item:hover {
             background-color: #0056b3;
             color: #fff !important;
         }
         .card {
             border-radius: 0.5rem;
             box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
         }
         .card-header {
             border-radius: 0.5rem 0.5rem 0 0 !important;
         }
         /* Style untuk lonceng notifikasi */
         .notification-icon {
             position: relative;
             display: inline-block;
             margin-right: 15px; /* Sesuaikan jarak dari nama user */
         }
         .notification-icon .badge {
             position: absolute;
             top: -5px;
             right: -5px;
             padding: 5px 8px;
             border-radius: 50%;
             background-color: red;
             color: white;
             font-size: 0.7em;
         }
     </style>
 </head>
 <body>
     <div id="app">
         <nav class="navbar navbar-expand-md navbar-light shadow-sm">
             <div class="container">
                 <a class="navbar-brand" href="{{ url('/') }}">
                     VoltPay ⚡
                 </a>
                 <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                     <span class="navbar-toggler-icon"></span>
                 </button>

                 <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav mr-auto">
                         @auth('admin')
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('admin.penggunaans.index') }}">Penggunaan</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('admin.tagihans.index') }}">Tagihan</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('admin.pembayarans.index') }}">Pembayaran</a>
                             </li>
                             <li class="nav-item dropdown">
                                 <a id="navbarDropdowphn" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                     Manajemen
                                 </a>
                                 <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                     <a class="dropdown-item" href="{{ route('admin.levels.index') }}">Level</a>
                                     <a class="dropdown-item" href="{{ route('admin.users.index') }}">User Admin</a>
                                     <a class="dropdown-item" href="{{ route('admin.tarifs.index') }}">Tarif</a>
                                     <a class="dropdown-item" href="{{ route('admin.pelanggans.index') }}">Pelanggan</a>
                                 </div>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('admin.laporan.index') }}">Laporan</a>
                             </li>
                         @endauth
                     </ul>

                     <ul class="navbar-nav ml-auto">
                         @guest('admin')
                         @guest('pelanggan')
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('pelanggan.login') }}">{{ __('Login Pelanggan') }}</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('pelanggan.register') }}">{{ __('Register Pelanggan') }}</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('admin.login') }}">{{ __('Login Admin') }}</a>
                             </li>
                         @endguest
                         @endguest

                         @auth('admin')
                             <li class="nav-item dropdown">
                                 <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                     {{ Auth::guard('admin')->user()->nama_admin }}
                                 </a>

                                 <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                     <a class="dropdown-item" href="{{ route('admin.logout') }}"
                                        onclick="event.preventDefault();
                                                      document.getElementById('admin-logout-form').submit();">
                                         {{ __('Logout') }}
                                     </a>

                                     <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                         @csrf
                                     </form>
                                 </div>
                             </li>
                         @endauth

                         @auth('pelanggan')
                             <li class="nav-item d-flex align-items-center">
                                 {{-- Ikon Lonceng Notifikasi --}}
                                 <a class="nav-link notification-icon" href="#">
                                     <i class="fas fa-bell"></i>
                                     @if (isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                    <span class="badge badge-pill badge-danger">{{ $unreadNotificationsCount }}</span>
                                    @endif
                                 </a>
                                 {{-- Dropdown Profil Pelanggan --}}
                                 <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                     {{ Auth::guard('pelanggan')->user()->nama_pelanggan }}
                                 </a>

                                 <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                     <a class="dropdown-item" href="{{ route('pelanggan.profil.index') }}">
                                         {{ __('Profil') }}
                                     </a>
                                     <a class="dropdown-item" href="{{ route('pelanggan.logout') }}"
                                        onclick="event.preventDefault();
                                                      document.getElementById('pelanggan-logout-form').submit();">
                                         {{ __('Logout') }}
                                     </a>

                                     <form id="pelanggan-logout-form" action="{{ route('pelanggan.logout') }}" method="POST" class="d-none">
                                         @csrf
                                     </form>
                                 </div>
                             </li>
                         @endauth
                     </ul>
                 </div>
             </div>
         </nav>

         <main class="py-4">
             @yield('content')
         </main>
     </div>

     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
     @stack('scripts')
 </body>
 </html>