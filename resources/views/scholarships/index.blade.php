@extends('layouts.app')

@section('title', 'Available Scholarships')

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

        .btn-success {
            background-color: #10B981;
            color: white;
        }

        .btn-success:hover {
            background-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
    </style>
    <div style="margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
        <div>
            <h1 style="font-size: 2.5rem; font-weight: 700; color: #0284C7; margin-bottom: 0.5rem;">Available Scholarships</h1>
            <p class="text-muted">Explore and apply for scholarships available in Davao</p>
        </div>

        <form method="GET" action="{{ route('scholarships.index') }}" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
            <input type="search" name="q" value="{{ old('q', $search ?? '') }}" placeholder="Search by title, provider, description, or requirement" style="flex: 1; min-width: 240px; padding: 0.85rem 1rem; border: 2px solid #E5E7EB; border-radius: 10px; font-size: 1rem; outline: none;">
            <button type="submit" class="btn btn-primary" style="padding: 0.85rem 1.5rem;">Search</button>
            @if(!empty($search))
                <a href="{{ route('scholarships.index') }}" class="btn btn-secondary" style="padding: 0.85rem 1.5rem;">Clear</a>
            @endif
        </form>

        @if(!empty($search))
            <p style="margin: 0; color: #4B5563;">Showing results for "<strong>{{ e($search) }}</strong>" — {{ $scholarships->count() }} scholarship{{ $scholarships->count() === 1 ? '' : 's' }} found.</p>
        @endif
    </div>

    @if($scholarships->count() > 0)
        <div class="grid grid-3">
            @foreach($scholarships as $scholarship)
                <div class="scholarship-card">
                    <div class="scholarship-card-header {{ $scholarship->photo ? 'has-photo' : '' }}" @if($scholarship->photo) style="background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.80)), url('{{ asset('storage/' . $scholarship->photo) }}'); background-size: cover; background-position: center;" @endif>
                        <h2 class="scholarship-card-title">{{ $scholarship->title }}</h2>
                        <p class="scholarship-card-provider">{{ $scholarship->provider }}</p>
                    </div>
                    <div class="scholarship-card-body">
                        <p style="margin-bottom: 1rem;">{{ Str::limit($scholarship->description, 150) }}</p>
                        <div style="margin-bottom: 1rem;">
                            <strong style="color: var(--sky-blue); font-size: 1.25rem;">₱ {{ number_format($scholarship->amount, 2) }}</strong>
                        </div>
                        @php
                            $avgRating = $scholarship->getAverageRating();
                            $reviewCount = $scholarship->getReviewCount();
                        @endphp
                        @if($reviewCount > 0)
                            <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #E5E7EB;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                    <div style="display: flex; gap: 0.15rem; font-size: 0.9rem;">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span style="color: {{ $i <= round($avgRating) ? '#FCD34D' : '#E5E7EB' }};">★</span>
                                        @endfor
                                    </div>
                                    <span style="font-weight: 600; font-size: 0.9rem; color: #1F2937;">{{ number_format($avgRating, 1) }}</span>
                                </div>
                                <span style="font-size: 0.85rem; color: #6B7280;">({{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }})</span>
                            </div>
                        @endif
                        <div style="margin-bottom: 1rem;">
                            <span class="badge badge-active">Active</span>
                            @if($scholarship->url)
                                <span class="badge" style="background-color: #10B981; color: white; margin-left: 0.5rem;">🌐 External Link</span>
                            @endif
                            <span class="text-muted" style="margin-left: 1rem;">Deadline: {{ $scholarship->application_deadline->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <div class="scholarship-card-footer">
                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            <a href="{{ route('scholarships.show', $scholarship) }}" class="btn btn-primary" style="width: 100%; text-align: center; padding: 0.85rem 1rem; text-decoration: none; display: block; border-radius: 6px;">📖 View Details</a>
                            @auth
                                <a href="{{ route('scholarships.dashboard', $scholarship) }}" class="btn btn-secondary" style="width: 100%; text-align: center; padding: 0.85rem 1rem; text-decoration: none; display: block; border-radius: 6px;">📊 My Dashboard</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card" style="text-align: center; padding: 3rem;">
            <p style="font-size: 1.1rem; color: #6B7280; margin-bottom: 1rem;">No scholarships available at the moment.</p>
            <p class="text-muted">Please check back later for more opportunities.</p>
        </div>
    @endif
@endsection
