@extends('admin.layouts.app')

@section('title', 'Users')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Users</span>
@endsection

@section('content')
    <div class="section-title">
        <div>
            <h2 style="margin:0; font-size:18px;">Users</h2>
            <div class="help">Search and manage customers.</div>
        </div>
        <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex; gap:10px; align-items:center;">
            <input name="q" placeholder="Search name/email" value="{{ $q }}" style="width:260px;" />
            <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </form>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th style="width:240px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td style="color: var(--muted);">{{ $user->email }}</td>
                            <td>
                                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                    <a class="btn" href="{{ route('admin.users.show', $user->id) }}"><i class="fa-solid fa-eye"></i> View</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Delete this user? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger" type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="color: var(--muted); text-align:center;">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $users->links() }}
        </div>
    </div>
@endsection
