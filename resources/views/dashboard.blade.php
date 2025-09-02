@extends('layout')
@section('content') 

    <!-- short urls listing -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Generated Short URLs (Total URL {{ count( $shortUrls) }})</h5>
            @if(Auth::user()->user_roles == 2 || Auth::user()->user_roles == 3)
                <a href="{{ route('createshortner') }}" class="btn btn-primary btn-sm">+ Add URL</a>
            @endif
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Company</th>
                        <th>Short URL</th>
                        <th>Original URL</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($shortUrls) > 0)
                        @php $i = 1; @endphp
                        @foreach($shortUrls as $url)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ isset($url->user) ? ucwords($url->user->name) : '' }}</a></td>
                                <td>{{ isset($url->user->company) ? $url->user->company->name : 'No Company' }}</td>
                                <td><a href="{{ $url->main_url }}" target="_blank">{{ $url->short_code}}</a></td>
                                <td><a href="{{ $url->main_url }}" target="_blank">{{ $url->main_url }}</a></td>
                                <td>{{ date('Y-m-d', strtotime($url->created_at) )}}</td>
                            </tr>
                        @endforeach
                    @else
                        <span>No Record Available</span>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    
    @include('Pagination.pagination', ['paginator' => $shortUrls]) 
    </br>
    </br>
    
    <!-- Clients List -->
    @if(Auth::user()->user_roles == 1)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Clients</h5>
                <a href="{{ route('invite') }}" class="btn btn-primary btn-sm">Invite</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Client Name</th>
                            <th>Total Users</th>
                            <th>Total Generated URL's</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($companies) > 0)
                            @php $i = 1; @endphp
                            @foreach($companies as $company)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ ($company['name'] != '') ? ucwords($company['name']) : '' }}</a></td>
                                    <td>{{ ($company['totalUsers'] != '') ? $company['totalUsers'] : '' }}</a></td>
                                    <td>{{ ($company['totalUrls'] != '') ? $company['totalUrls'] : '' }}</a></td>
                                </tr>
                            @endforeach
                        @else
                            <span>No Record Available</span>
                        @endif
                    </tbody>
                </table>
            </div>
        </div></br>
    @endif

    @if(Auth::user()->user_roles == 2)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Team Members</h5>
                <a href="{{ route('invite') }}" class="btn btn-primary btn-sm">Invite</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>User Role</th>
                            <th>Total Generated Urls</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($teamMembers) > 0)
                            @php $i = 1; @endphp
                            @foreach($teamMembers as $team)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ ($team['name'] != '') ? ucwords($team['name']) : '' }}</a></td>
                                    <td>{{ ($team['email'] != '') ? $team['email'] : '' }}</a></td>
                                    <td>{{ ($team['user_roles'] != '' && $team['user_roles'] == 2)  ? 'Admin' : 'Member' }}</td>
                                    <td>0</td>
                                </tr>
                            @endforeach
                        @else
                            <span>No Record Available</span>
                        @endif
                    </tbody>
                </table>
            </div>
        </div></br>
    @endif
    
@endsection