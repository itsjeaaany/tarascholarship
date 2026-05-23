@extends('layouts.app')

@section('title', 'Welcome - Tara Scholar System')

@section('content')
    <style>
        .home-background {
            position: relative;
            overflow: hidden;
            padding: 4rem 2rem 6rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 100%;
        }

        .home-background::before {
            content: '';
            position: absolute;
            inset: 0;
            min-height: 100%;
            background-image: url('/images/home-bg.jpg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            filter: blur(10px) brightness(0.65);
            transform: scale(1.05);
            z-index: 0;
        }

        .home-background::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.50);
            z-index: 1;
        }

        .home-background > * {
            position: relative;
            z-index: 2;
        }

        @media (max-width: 768px) {
            .home-background {
                padding: 2rem 1rem 4rem;
                min-height: 80vh;
            }

            h1 {
                font-size: 2rem !important;
            }

            p {
                font-size: 1rem !important;
            }
        }

        @media (max-width: 480px) {
            .home-background {
                padding: 1.5rem 1rem 3rem;
                min-height: 70vh;
            }

            .home-background div[style*="display: inline-flex"] {
                flex-direction: column;
                gap: 0.5rem !important;
            }

            .home-background div[style*="display: inline-flex"] img {
                width: 64px !important;
            }

            h1 {
                font-size: 1.5rem !important;
            }

            p {
                font-size: 0.9rem !important;
                margin-bottom: 1rem !important;
            }
        }
    </style>

    <div class="home-background">
        <div style="text-align: center; padding: 3rem 0;">
            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1rem;">
                <img src="/images/logo.png" alt="Tara Scholar logo" style="width: 150px; height: auto; display: block;" />
                <h1 style="font-size: 3rem; font-weight: 700; color: #0284C7; margin: 0;">Tara Scholar</h1>
            </div>
            <p style="font-size: 1.25rem; color: #6B7280; margin-bottom: .2rem;"> Find your scholarship here in Tara Scholar!</p>
            <p style="font-size: 1.1rem; color: #4B5563; margin-bottom: 3rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Your gateway to scholarship opportunities in Davao City. Find, apply, and view your scholarships all in one place.

            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('scholarships.index') }}" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                    Explore Scholarships
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                        Register Now
                    </a>
                @endguest
            </div>
        </div>

        <div class="grid grid-3" style="margin-top: 4rem;">
        <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--dark-sky);"> For Students</h2>
                <p style="line-height: 1.6; margin-bottom: 1rem;">
                    Browse your scholarship opportunities, view applications with ease, and find your dream scholarship.
                </p>
            </div>
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary" style="width: 100%; margin-top: auto;">Get Started</a>
            @else
                <a href="{{ route('scholarships.index') }}" class="btn btn-primary" style="width: 100%; margin-top: auto;">View Scholarships</a>
            @endguest
        </div>

        <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--dark-sky);"> Available Now</h2>
                <p style="line-height: 1.6; margin-bottom: 1rem;">
                    Multiple scholarships from Davao City's Government, schools, organizations and institutions. Ranging from ₱15,000 to ₱270,000 in financial support.
                </p>
            </div>
            <a href="{{ route('scholarships.index') }}" class="btn btn-primary" style="width: 100%; margin-top: auto;">Browse All</a>
        </div>

        <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--dark-sky);"> Easy Process</h2>
                <p style="line-height: 1.6; margin-bottom: 1rem;">
                    Register → Browse Scholarships → View Scholarship Details → View Application → Apply. It's that simple!
                </p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary" style="width: 100%; margin-top: auto;">Login</a>
            @else
                <a href="{{ route('scholarships.my-applications') }}" class="btn btn-primary" style="width: 100%; margin-top: auto;">My Applications</a>
            @endguest
        </div>
    </div>

    <div style="margin-top: 4rem; padding: 2rem; background: linear-gradient(135deg, var(--sky-blue) 0%, var(--dark-sky) 100%); color: white; border-radius: 8px; text-align: center;">
        <h2 style="font-size: 1.75rem; margin-bottom: 1rem;">Ready to Change Your Life?</h2>
        <p style="margin-bottom: 2rem; opacity: 0.9; max-width: 600px; margin-left: auto; margin-right: auto;">
            Join thousands of students who have found life-changing scholarship opportunities through our platform.
        </p>
        @guest
            <a href="{{ route('register') }}" class="btn" style="background-color: white; color: var(--sky-blue); font-weight: 700; font-size: 1.1rem; padding: 1rem 2rem;">
                Start Your Journey Today
            </a>
        @endguest
    </div>
</div>
@endsection
