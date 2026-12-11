@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Blacklisted Emails</h1>
            </div>
        </div>
        <div class="row">
            <div class="col text-end">
                <a href="/admin">Back to Dashboard</a>
            </div>
        </div>
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @error('email')
            <div class="alert alert-danger" role="alert">{{ $message }}</div>
        @enderror

        <form action="{{ route('admin.blacklist.add') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-4">
                    <div class="form-group">
                        <input type="email" class="form-control" name="email" placeholder="Enter email to blacklist" required>
                    </div>
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Add to Blacklist</button>
                </div>
            </div>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Email</th>
                </tr>
                <tr>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($blacklist as $item)
                    <tr>
                        <td>{{ $item->email }}</td>
                        <td>
                            <button class="btn btn-danger" onclick="deleteEmail('{{ $item->email }}')">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">No blacklisted emails found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <script>
        function deleteEmail(email) {
            if (confirm(`Are you sure you want to delete ${email} from the blacklist?`)) {
                fetch(`/admin/blacklist/${encodeURIComponent(email)}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while trying to delete the email.');
                });
            }
        }
    </script>
@endsection
