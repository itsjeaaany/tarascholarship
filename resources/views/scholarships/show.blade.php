@extends('layouts.app')

@section('title', $scholarship->title)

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
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('scholarships.index') }}" style="color: var(--sky-blue); text-decoration: none; margin-bottom: 1rem; display: inline-block;">← Back to Scholarships</a>
        <div style="background: linear-gradient(135deg, var(--sky-blue) 0%, var(--dark-sky) 100%); color: white; padding: 2rem; border-radius: 8px; position: relative; min-height: 200px; display: flex; flex-direction: column; justify-content: center;" @if($scholarship->photo) class="has-photo" style="background: linear-gradient(135deg, rgba(2, 132, 199, 0.9) 0%, rgba(3, 105, 161, 0.9) 100%), url('{{ asset('storage/' . $scholarship->photo) }}'); background-size: cover; background-position: center;" @endif>
            @if($scholarship->photo)
                <style>
                    .has-photo::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        bottom: 0;
                        background: inherit;
                        background-size: cover;
                        background-position: center;
                        filter: blur(1.5px);
                        z-index: 1;
                        border-radius: 8px;
                    }
                    .has-photo > * {
                        position: relative;
                        z-index: 2;
                    }
                </style>
            @endif
            <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">{{ $scholarship->title }}</h1>
            <p style="font-size: 1.1rem; opacity: 0.9;">{{ $scholarship->provider }}</p>
        </div>
    </div>

    @if(Auth::check())
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('scholarships.dashboard', $scholarship) }}" style="color: white; text-decoration: none; background-color: var(--sky-blue); padding: 0.75rem 1.5rem; border-radius: 6px; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='var(--dark-sky)'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(2, 132, 199, 0.3)'" onmouseout="this.style.backgroundColor='var(--sky-blue)'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                📊 View My Dashboard
            </a>
        </div>
    @endif

    <div class="grid grid-2">
        <div>
            <div class="card">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--dark-sky);">Scholarship Details</h2>
                
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Amount</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--sky-blue);">₱ {{ number_format($scholarship->amount, 2) }}</p>
                </div>



                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Application Deadline</h3>
                    <p style="font-size: 1.1rem; font-weight: 500;">{{ $scholarship->application_deadline->format('F d, Y') }}</p>
                </div>

                <div>
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Status</h3>
                    <span class="badge badge-active">{{ ucfirst($scholarship->status) }}</span>
                </div>

                @if($scholarship->url)
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #E5E7EB;">
                    <h3 style="color: #6B7280; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Official Application Link</h3>
                    <a href="{{ route('scholarships.visit', $scholarship) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        🌐 Apply on Official Website
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                            <polyline points="15,3 21,3 21,9"></polyline>
                            <line x1="10" y1="14" x2="21" y2="3"></line>
                        </svg>
                    </a>
                    <p style="margin-top: 0.5rem; color: #6B7280; font-size: 0.9rem;">Apply directly on the official website while also recording your view in the scholarship applications.</p>
                </div>
                @endif
            </div>

            @auth
                <form action="{{ route('scholarships.review', $scholarship) }}" method="POST" class="card">
                    @csrf
                    <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--dark-sky);">📝 Share Your Review</h2>
                    <p style="color: #6B7280; margin-bottom: 1.5rem;">Share your insights and experiences about this scholarship opportunity.</p>
                    
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 1rem; font-weight: 600; color: #374151;">Rate this Scholarship (1-5 stars)</label>
                        <div style="display: flex; gap: 0.75rem; font-size: 2rem;">
                            @for ($i = 1; $i <= 5; $i++)
                                <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" style="display: none;" />
                                <label for="star{{ $i }}" style="cursor: pointer; color: #E5E7EB; transition: color 0.2s;" onmouseover="this.style.color='#FCD34D'" onmouseout="updateStarColor()">★</label>
                            @endfor
                        </div>
                        <script>
                            function updateStarColor() {
                                const checked = document.querySelector('input[name="rating"]:checked');
                                const stars = document.querySelectorAll('label[for^="star"]');
                                stars.forEach((star, idx) => {
                                    if (checked && idx < checked.value) {
                                        star.style.color = '#FCD34D';
                                    } else {
                                        star.style.color = '#E5E7EB';
                                    }
                                });
                            }
                            document.querySelectorAll('input[name="rating"]').forEach(input => {
                                input.addEventListener('change', updateStarColor);
                            });
                        </script>
                        @error('rating')
                            <span style="color: #EF4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="review_text" style="display: block; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Your Review (Optional)</label>
                        <textarea name="review_text" id="review_text" placeholder="Share your story, rants, or insights about this scholarship..." style="width: 100%; padding: 0.75rem; border: 1px solid #D1D5DB; border-radius: 6px; font-family: inherit; resize: vertical; min-height: 120px;" @error('review_text') style="border-color: #EF4444;" @enderror></textarea>
                        @error('review_text')
                            <span style="color: #EF4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 1rem;">Submit Review</button>
                </form>
            @endauth

            @guest
                <div class="card" style="background-color: var(--light-sky); border-top: 4px solid var(--sky-blue);">
                    <p style="margin-bottom: 1rem;">You must be logged in to submit a review.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary">Login to Review</a>
                    <p style="margin-top: 1rem; color: #6B7280;">Don't have an account? <a href="{{ route('register') }}" style="color: var(--sky-blue); text-decoration: none; font-weight: 500;">Register here</a></p>
                </div>
            @endguest

            <!-- Reviews Section -->
            <div class="card">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--dark-sky);"> ★ Student Reviews</h2>
                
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
                        <div style="padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid #E5E7EB;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                                <div>
                                    <p style="font-weight: 600; color: #1F2937;">{{ $review->user->name }}</p>
                                    <p style="font-size: 0.9rem; color: #6B7280;">{{ $review->created_at->format('F d, Y') }}</p>
                                </div>
                                <div style="display: flex; gap: 0.25rem; font-size: 1.25rem;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span style="color: {{ $i <= $review->rating ? '#FCD34D' : '#E5E7EB' }};">★</span>
                                    @endfor
                                </div>
                            </div>
                            @if($review->review_text)
                                <p style="line-height: 1.6; color: #374151;">{{ $review->review_text }}</p>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p style="color: #6B7280; text-align: center; padding: 2rem;">No reviews yet. Be the first to share your thoughts!</p>
                @endif
            </div>
        </div>

        <div>
            <div class="card">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--dark-sky);">Description</h2>
                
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
                    <p style="line-height: 1.6; margin-bottom: 1.5rem;">{{ $scholarship->description }}</p>
                @endif

                <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--dark-sky); margin-top: 2rem;">Requirements</h2>
                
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
                    <div style="line-height: 1.8;">
                        {!! nl2br(e($scholarship->requirements)) !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
