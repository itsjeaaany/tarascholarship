@extends('layouts.app')

@section('title', 'My Reviews')

@section('content')
    <style>
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .btn-primary {
            background-color: var(--sky-blue);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--dark-sky);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
        }

        .btn-secondary {
            background-color: #6B7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4B5563;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(75, 85, 99, 0.3);
        }
    </style>
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #0284C7; margin-bottom: 0.5rem;">My Reviews Dashboard</h1>
        <p class="text-muted">Track your scholarship application status</p>
    </div>

    @if($applications->count() > 0)
        <div class="card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Scholarship</th>
                        <th>Provider</th>
                        <th>Amount</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
                        <tr>
                            <td>
                                <strong>{{ $application->scholarship->title }}</strong>
                            </td>
                            <td>{{ $application->scholarship->provider }}</td>
                            <td>₱ {{ number_format($application->scholarship->amount, 2) }}</td>
                            <td>{{ $application->created_at->format('M d, Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $application->status }}">
                                    @if($application->status === 'viewed')
                                        {{ $application->application_letter ? 'Applied' : 'Viewed' }}
                                    @else
                                        {{ ucfirst($application->status) }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <div class="button-group">
                                    <a href="{{ route('scholarships.dashboard', $application->scholarship) }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">📊 Dashboard</a>
                                    <a href="{{ route('scholarships.show', $application->scholarship) }}" class="btn btn-secondary" style="font-size: 0.9rem; padding: 0.5rem 1rem; margin-left: 0.5rem;">📖 Details</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem;">
            {{ $applications->links() }}
        </div>
    @else
        <div class="card" style="text-align: center; padding: 3rem;">
            <p style="font-size: 1.1rem; color: #6B7280; margin-bottom: 1rem;">You haven't applied for any scholarships yet.</p>
            <a href="{{ route('scholarships.index') }}" class="btn btn-primary">Browse Scholarships</a>
        </div>
    @endif
@endsection
