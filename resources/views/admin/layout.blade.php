<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>#buildlk admin - @yield('title', 'Home')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" type="text/css" href="/css/jquery.tagsinput-revisited.css">
    <link rel="stylesheet" href="/assets/admin/css/style.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script> {{-- article tags autocomplete --}}
    <script src="/js/jquery.tagsinput-revisited.js"></script>
    @stack('head')

    <style>
        .table td, .table th { vertical-align: middle; }
        .sort-link { color: inherit; text-decoration: none; white-space: nowrap; }
        .sort-link:hover { text-decoration: underline; }
        .admin-field { margin-bottom: 1.25rem; }
        .admin-field label { display: block; font-weight: 500; margin-bottom: .35rem; }
        .admin-field .invalid-feedback { display: block; }
        .detail-row { display: flex; gap: 1rem; padding: .4rem 0; border-bottom: 1px solid #f1f1f1; }
        .detail-row .label { flex: 0 0 220px; color: #6c757d; }
    </style>
</head>

<body>

<div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
     data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">

    <header class="topbar" data-navbarbg="skin6">
        <nav class="navbar top-navbar navbar-expand-md">
            <div class="navbar-header" data-logobg="skin6">
                <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                        class="ti-menu ti-close"></i></a>
                <div class="navbar-brand">
                    <a href="{{ route('admin.home') }}"><span class="logo-text">#buildlk</span></a>
                </div>
            </div>

            <div class="navbar-collapse collapse" id="navbarSupportedContent">
                <ul class="navbar-nav float-left mr-auto ml-3 pl-1"></ul>
                <ul class="navbar-nav float-right">
                    <li class="nav-item">
                        <a class="nav-link" href="/"><span class="ml-2 d-none d-lg-inline-block">Home</span></a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link ml-2 d-none d-lg-inline-block">Hello, <span class="text-dark">{{ auth()->user()->name }}</span></span>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <aside class="left-sidebar" data-sidebarbg="skin6">
        <div class="scroll-sidebar" data-sidebarbg="skin6">
            <nav class="sidebar-nav">
                <ul id="sidebarnav">
                    <li class="nav-small-cap"><span class="hide-menu">Applications</span></li>

                    @php
                        $menu = [
                            ['route' => 'admin.home', 'match' => 'admin.home', 'icon' => 'home', 'label' => 'Home'],
                            ['route' => 'admin.articles.index', 'match' => 'admin.articles.*', 'icon' => 'file-text', 'label' => 'Articles'],
                            ['route' => 'admin.organization-reviews.index', 'match' => 'admin.organization-reviews.*', 'icon' => 'star', 'label' => 'Organization reviews'],
                            ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'users', 'label' => 'Users'],
                            ['route' => 'audits', 'match' => 'audits', 'icon' => 'list', 'label' => 'Audit log'],
                        ];
                    @endphp

                    @foreach ($menu as $item)
                        <li class="sidebar-item {{ request()->routeIs($item['match']) ? 'selected' : '' }}">
                            <a class="sidebar-link {{ request()->routeIs($item['match']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                                <i data-feather="{{ $item['icon'] }}" class="feather-icon"></i>
                                <span class="hide-menu">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach

                    <li class="list-divider"></li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link" onclick="event.preventDefault(); document.querySelector('#logout').submit()">
                            <i data-feather="log-out" class="feather-icon"></i>
                            <span class="hide-menu">Logout</span>
                        </a>
                        <form id="logout" action="{{ route('logout', app()->getLocale()) }}" method="post">@csrf</form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="page-wrapper">
        <div class="container-fluid">

            @if (session('status'))
                <div class="alert alert-success animate__animated animate__fadeIn" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')

        </div>

        <footer class="footer text-center text-muted">
            A citizen driven deployment by Sri Lankan volunteers to sustainably develop a corruption free Sri Lanka.<br>
            Thank you Adminmart Template.
        </footer>
    </div>
</div>

<script src="/assets/admin/js/popper.min.js"></script>
<script src="/assets/admin/js/bootstrap.min.js"></script>
<script src="/assets/admin/js/perfect-scrollbar.jquery.min.js"></script>
<script src="/assets/admin/js/app-style-switcher.min.js"></script>
<script src="/assets/admin/js/feather.min.js"></script>
<script src="/assets/admin/js/sidebarmenu.min.js"></script>
<script src="/assets/admin/js/custom.min.js"></script>
@stack('scripts')

</body>

</html>
