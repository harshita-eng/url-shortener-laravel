<!DOCTYPE html>
<html>
<head>
    <title>{{ isset($title) ? $title : ' Url Shortener'}}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <!-- Header Row -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <strong>User Name:</strong> {{ ucwords(Auth::user()->name) }} <br>
                <strong>Role:</strong> 
                @if(Auth::user()->user_roles == 1)
                    {{'Super Admin'}}
                @elseif(Auth::user()->user_roles == 2)
                    {{ 'Admin' }}
                @elseif(Auth::user()->user_roles == 3)
                    {{ 'Member' }}
                @endif
                <br>
            </div>
            <h2 class="text-center flex-grow-1">URL Shortener Dashboard</h2>
            <div>
                <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
        @yield('content')
    </div>
</body>
</html>