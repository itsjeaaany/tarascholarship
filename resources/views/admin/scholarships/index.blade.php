@extends('layouts.app')

@section('title', 'Manage Scholarships')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 2.5rem; font-weight: 700; color: #0284C7; margin-bottom: 0.5rem;">Manage Scholarships</h1>
            <p class="text-muted">Create, edit, and manage scholarship opportunities</p>
        </div>
        <a href="{{ route('admin.scholarships.create') }}" class="btn btn-success">+ Add New Scholarship</a>
    </div>

    @if($scholarships->count() > 0)
        <div class="card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Title</th>
                        <th>Provider</th>
                        <th>Amount</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($scholarships as $scholarship)
                        <tr>
                            <td>
                                @if($scholarship->photo)
                                    <img src="{{ asset('storage/' . $scholarship->photo) }}" alt="Logo" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="text-muted">No photo</span>
                                @endif
                            </td>
                            <td><strong>{{ $scholarship->title }}</strong></td>
                            <td>{{ $scholarship->provider }}</td>
                            <td>₱ {{ number_format($scholarship->amount, 2) }}</td>
                            <td>{{ $scholarship->application_deadline->format('M d, Y') }}</td>
                            <td><span class="badge badge-{{ $scholarship->status }}">{{ ucfirst($scholarship->status) }}</span></td>
                            <td>
                                <div class="button-group" style="display: flex; justify-content: center; align-items: center; gap: 0.75rem;">
                                    <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">Edit</a>
                                    <form action="{{ route('admin.scholarships.destroy', $scholarship) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="font-size: 0.9rem; padding: 0.5rem 1rem;" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem;">
            {{ $scholarships->links() }}
        </div>
    @else
        <div class="card" style="text-align: center; padding: 3rem;">
            <p style="font-size: 1.1rem; color: #6B7280; margin-bottom: 1rem;">No scholarships created yet.</p>
            <a href="{{ route('admin.scholarships.create') }}" class="btn btn-primary">Create First Scholarship</a>
        </div>
    @endif
@endsection
