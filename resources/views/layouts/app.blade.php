<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
        }

        .content-wrapper {
            min-height: 100vh;
        }
    </style>
</head>
<body>

<div class="d-flex">

    {{-- Sidebar hanya tampil kalau sudah login --}}
    @auth
        @include('layouts.sidebar')
    @endauth

    {{-- Content --}}
    <div class="flex-grow-1 p-4 bg-light content-wrapper">

        @auth
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">@yield('page-title')</h4>

                <div>
                    <span class="me-3">
                        {{ Auth::user()->name }} 
                        ({{ Auth::user()->role }})
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        @endauth

        @yield('content')

    </div>

</div>

</body>
</html>