<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h2>Url Shortner Login</h2>

    @if(Session::has('message'))
        <p class="alert {{ Session::get('alert-class', 'alert-danger') }}">{{ Session::get('message') }}</p>
    @endif

    <form method="POST" action="{{ route('postlogin') }}">
        @csrf
        <div class="col-md-4">
            <label>Email:</label>
            <input type="text" name="email" class="form-control">
            @if($errors->has('email'))
                <div class="error" style="color:red;" font-size="10px">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="col-md-4">
            <label>Password:</label>
            <input type="password" name="password" class="form-control">
            @if($errors->has('password'))
                <div class="error" style="color:red;" font-size="10px">{{ $errors->first('password') }}</div>
            @endif
        </div>

        <div class="col-md-4">
            <button class="btn btn-primary" type="submit">Login</button>
            <a href="{{ route('register') }}" class="text-decoration-none">Create an Account</a>
        <div>
    </form>
</body>
</html>