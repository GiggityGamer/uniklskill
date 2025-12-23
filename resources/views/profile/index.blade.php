@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header text-primary py-4">
                    <h3 class="mb-0">Profile</h3>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th class="text-muted">Matrix ID</th>
                                    <td class="font-weight-bold">{{ $user->userid }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Name</th>
                                    <td class="font-weight-bold">{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Email</th>
                                    <td class="font-weight-bold">{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Phone</th>
                                    <td class="font-weight-bold">{{ $user->phone }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Role</th>
                                    <td class="font-weight-bold">{{ $displayRole }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('profile.edit') }}" class="btn btn-warning px-5 py-2 btn-lg">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
