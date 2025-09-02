@extends('layout')
@section('content') 

    <!-- form to create new invites -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Invite New Client</h5>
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

                    <form method="POST" action="{{ route('saveinvite') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label>Name*</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter Name">
                                @if($errors->has('name'))
                                    <div class="text-danger small">{{ $errors->first('name') }}</div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label>Email*</label>
                                <input type="text" name="email" class="form-control" placeholder="Enter Email">
                                @if($errors->has('email'))
                                    <div class="text-danger small">{{ $errors->first('email') }}</div>
                                @endif
                            </div>
                        </div></br>
                        
                        <!-- Submit Button Centered -->
                        <div class="text-center">
                            <button class="btn btn-primary px-5" type="submit">Send Invitation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection