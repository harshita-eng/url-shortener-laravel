@extends('layout')
@section('content') 

    <!-- form to generate short urls -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Generate Short Url's</h5>
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
        </div>
        <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card-body">

                    @if(Session::has('message'))
                        <p class="alert {{ Session::get('alert-class', 'alert-success') }}">
                            {{ Session::get('message') }}
                        </p>
                    @endif

                    <form method="POST" action="{{ route('storeshortner') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <label>Original Url *</label>
                                <input type="text" name="original_url" class="form-control" placeholder="Enter Url">
                                @if($errors->has('original_url'))
                                    <div class="text-danger small">{{ $errors->first('original_url') }}</div>
                                @endif
                            </div>
                        </div></br>
                        
                        <!-- Submit Button Centered -->
                        <div class="text-center">
                            <button class="btn btn-primary px-5" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
@endsection
