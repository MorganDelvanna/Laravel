@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Admin Dashboard</h2>
        <p>Welcome, {{ auth()->user() ? auth()->user()->UserName : 'Guest' }}.</p>
        <p>
            <ul>
                <li><a href="{{ route('admin.emailList') }}">Email List</a></li>
                <li><a href="{{ route('admin.blacklist') }}">BlackList</a></li>
            </ul>
        </p>
    </div>
</div>
@endsection
