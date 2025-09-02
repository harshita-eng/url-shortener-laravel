<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h4>URL Shortener - User Registration</h4>
                    </div>
                    <div class="card-body">

                        @if(Session::has('message'))
                            <p class="alert {{ Session::get('alert-class', 'alert-danger') }}">
                                {{ Session::get('message') }}
                            </p>
                        @endif

                        <form method="POST" action="{{ route('postregister') }}">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Company:</label>
                                    <select name="company" class="form-control">
                                        @if(!empty($companies))
                                            @foreach($companies as $company)
                                                @if($company['name'] != '' && $company['id'] != '')  
                                                    <option value="{{ $company['id'] }}">{{ ucwords($company['name']) }}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                    @if($errors->has('company'))
                                        <div class="text-danger small">{{ $errors->first('company') }}</div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label>User Role:</label>
                                    <select name="role" class="form-control">
                                        <option value="">Select User Role</option>
                                        <option value="2">Admin</option>
                                        <option value="3">Member</option>
                                    </select>
                                    @if($errors->has('role'))
                                        <div class="text-danger small">{{ $errors->first('role') }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Name:</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Name">
                                    @if($errors->has('name'))
                                        <div class="text-danger small">{{ $errors->first('name') }}</div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label>Email:</label>
                                    <input type="text" name="email" class="form-control" placeholder="Enter Email">
                                    @if($errors->has('email'))
                                        <div class="text-danger small">{{ $errors->first('email') }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label>Password:</label>
                                    <input type="password" name="password" class="form-control" placeholder="Enter Password">
                                    @if($errors->has('password'))
                                        <div class="text-danger small">{{ $errors->first('password') }}</div>
                                    @endif
                                </div>
                            </div>

                            <!-- Submit Button Centered -->
                            <div class="text-center">
                                <button class="btn btn-primary px-5" type="submit">Submit</button>
                            </div>

                            <!-- Link to Login -->
                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="text-decoration-none">
                                    Already have an account? Login
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
