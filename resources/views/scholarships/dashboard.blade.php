@extends('layouts.app')

@section('title', $scholarship->title . ' - Dashboard')

@section('content')
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('scholarships.index') }}" style="color: var(--sky-blue); text-decoration: none; margin-bottom: 1rem; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500;">
            ← Back to Scholarships
        </a>
        <div style="background: linear-gradient(135deg, var(--sky-blue) 0%, var(--dark-sky) 100%); color: white; padding: 2rem; border-radius: 8px; position: relative; min-height: 200px; display: flex; flex-direction: column; justify-content: center;" @if($scholarship->photo) class="has-photo" style="background: linear-gradient(135deg, rgba(2, 132, 199, 0.9) 0%, rgba(3, 105, 161, 0.9) 100%), url('{{ asset('storage/' . $scholarship->photo) }}'); background-size: cover; background-position: center;" @endif>
            <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">{{ $scholarship->title }}</h1>
            <p style="font-size: 1.1rem; opacity: 0.9;">{{ $scholarship->provider }}</p>
        </div>
    </div>

    <div class="grid grid-2">
        <!-- Left Column: Dashboard Stats and Details -->
        <div>
            <!-- Stats Card -->
            <div class="card" style="background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 100%); border-left: 5px solid var(--sky-blue);">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--dark-sky); display: flex; align-items: center; gap: 0.5rem;">
                    📊 Your Scholarship Dashboard
                </h2>
                
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
                    <!-- View Status Only -->
                    <div style="background: white; padding: 1rem; border-radius: 8px; text-align: center; border: 1px solid #E0E7FF;">
                        <div style="font-size: 0.9rem; color: #6B7280; margin-bottom: 0.5rem; text-transform: uppercase;">View Status</div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: var(--sky-blue);">✓ Viewed</div>
                        <div style="font-size: 0.85rem; color: #6B7280; margin-top: 0.5rem;">{{ $application->created_at->format('M d, Y') }}</div>
                    </div>
                </div>



                <!-- Scholarship Statistics: Only Views -->
                <div style="padding-top: 1.5rem; border-top: 1px solid #E0E7FF;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--dark-sky);">📈 Scholarship Statistics</h3>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0;">
                        <span style="color: #6B7280;">Total Views:</span>
                        <span style="font-size: 1.2rem; font-weight: 700; color: var(--sky-blue);">{{ $viewCount }}</span>
                    </div>
                </div>
            </div>

            <!-- No Action Buttons: Only navigation back -->
            <div class="card">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--dark-sky);">📋 Actions</h2>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <a href="{{ route('scholarships.index') }}" class="btn btn-light" style="padding: 0.85rem 1.5rem; text-align: center; font-weight: 600; border-radius: 6px; cursor: pointer; text-decoration: none; display: block; background-color: #F3F4F6; color: #374151; border: 1px solid #E5E7EB;">
                        🔙 Browse Other Scholarships
                    </a>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="card">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--dark-sky);">⭐ Student Reviews</h2>
                
                @php
                    $avgRating = $scholarship->getAverageRating();
                    $reviewCount = $scholarship->getReviewCount();
                @endphp

                @if($reviewCount > 0)
                    <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #E5E7EB;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div>
                                <div style="font-size: 2.5rem; font-weight: 700; color: var(--sky-blue);">{{ number_format($avgRating, 1) }}</div>
                                <div style="color: #6B7280; font-size: 0.9rem;">out of 5 stars</div>
                            </div>
                            <div>
                                <div style="display: flex; gap: 0.25rem; font-size: 1.5rem; margin-bottom: 0.5rem;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span style="color: {{ $i <= round($avgRating) ? '#FCD34D' : '#E5E7EB' }};">★</span>
                                    @endfor
                                </div>
                                <div style="color: #6B7280; font-size: 0.9rem;">Based on {{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }}</div>
                            </div>
                        </div>
                    </div>

                    @foreach($scholarship->reviews()->latest()->get() as $review)
                        <div style="padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 1px solid #E5E7EB;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                <div>
                                    <p style="font-weight: 600; color: #1F2937; margin: 0;">{{ $review->user->name }}</p>
                                    <p style="font-size: 0.85rem; color: #6B7280; margin: 0; margin-top: 0.25rem;">{{ $review->created_at->format('F d, Y') }}</p>
                                </div>
                                <div style="display: flex; gap: 0.25rem; font-size: 1rem;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span style="color: {{ $i <= $review->rating ? '#FCD34D' : '#E5E7EB' }};">★</span>
                                    @endfor
                                </div>
                            </div>
                            @if($review->review_text)
                                <p style="line-height: 1.6; color: #374151; margin: 0; margin-top: 0.5rem;">{{ $review->review_text }}</p>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p style="color: #6B7280; text-align: center; padding: 2rem; margin: 0;">No reviews yet. Be the first to share your experience!</p>
                @endif
            </div>
        </div>

        <!-- Right Column: Scholarship Information -->
        <div>
            <!-- Scholarship Details Card -->
            <div class="card">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--dark-sky);">💰 Scholarship Details</h2>
                
                <!-- Amount -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #6B7280; font-size: 0.85rem; text-transform: uppercase; font-weight: 600; margin-bottom: 0.5rem;">Award Amount</h3>
                    <p style="font-size: 1.8rem; font-weight: 700; color: var(--sky-blue); margin: 0;">₱ {{ number_format($scholarship->amount, 2) }}</p>
                </div>

                <!-- Deadline -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #6B7280; font-size: 0.85rem; text-transform: uppercase; font-weight: 600; margin-bottom: 0.5rem;">Application Deadline</h3>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 1.1rem; font-weight: 600; color: #1F2937;">{{ $scholarship->application_deadline->format('F d, Y') }}</span>
                        @if($scholarship->application_deadline->isFuture())
                            <span style="font-size: 0.85rem; background-color: #DBEAFE; color: #0369A1; padding: 0.25rem 0.75rem; border-radius: 20px; font-weight: 500;">⏳ {{ $scholarship->application_deadline->diffInDays() }} days left</span>
                        @else
                            <span style="font-size: 0.85rem; background-color: #FEE2E2; color: #991B1B; padding: 0.25rem 0.75rem; border-radius: 20px; font-weight: 500;">Deadline Passed</span>
                        @endif
                    </div>
                </div>

                <!-- Status -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #6B7280; font-size: 0.85rem; text-transform: uppercase; font-weight: 600; margin-bottom: 0.5rem;">Status</h3>
                    <span class="badge badge-active" style="background-color: #10B981; color: white; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">✓ Active</span>
                </div>

                <!-- Provider -->
                <div>
                    <h3 style="color: #6B7280; font-size: 0.85rem; text-transform: uppercase; font-weight: 600; margin-bottom: 0.5rem;">Provider</h3>
                    <p style="font-size: 1rem; font-weight: 500; color: #1F2937; margin: 0;">{{ $scholarship->provider }}</p>
                </div>
            </div>

            <!-- Description Card -->
            <div class="card">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--dark-sky);">📋 Description</h2>
                
                @php
                    $lines = array_filter(
                        array_map('trim', explode("\n", $scholarship->description)),
                        fn($line) => !empty($line)
                    );
                @endphp

                @if(count($lines) > 0)
                    <ul style="list-style-position: inside; line-height: 1.8; color: #374151; padding: 0; margin: 0;">
                        @foreach($lines as $line)
                            <li style="margin-bottom: 0.75rem; color: #374151;">{{ $line }}</li>
                        @endforeach
                    </ul>
                @else
                    <p style="line-height: 1.6; color: #6B7280; margin: 0;">{{ $scholarship->description }}</p>
                @endif
            </div>

            <!-- Requirements Card -->
            <div class="card">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--dark-sky);">✅ Requirements</h2>
                
                @php
                    $requirements = array_filter(
                        array_map('trim', explode("\n", $scholarship->requirements)),
                        fn($line) => !empty($line)
                    );
                @endphp

                @if(count($requirements) > 0)
                    <ul style="list-style-position: inside; line-height: 1.8; color: #374151; padding: 0; margin: 0;">
                        @foreach($requirements as $requirement)
                            <li style="margin-bottom: 0.75rem; color: #374151;">{{ $requirement }}</li>
                        @endforeach
                    </ul>
                @else
                    <p style="line-height: 1.6; color: #6B7280; margin: 0;">{{ $scholarship->requirements }}</p>
                @endif
            </div>
        </div>
    </div>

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

        .btn-light {
            background-color: #F3F4F6;
            color: #374151;
        }

        .btn-light:hover {
            background-color: #E5E7EB;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(229, 231, 235, 0.5);
        }

        .badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-active {
            background-color: #10B981;
            color: white;
        }

        .badge-success {
            background-color: #10B981;
            color: white;
        }

        .badge-danger {
            background-color: #EF4444;
            color: white;
        }

        .grid {
            display: grid;
            gap: 2rem;
        }

        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            border: 1px solid #E5E7EB;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
