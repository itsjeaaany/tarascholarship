<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $query = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now());

        if ($search) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('provider', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('requirements', 'like', "%{$search}%");
            });
        }

        $scholarships = $query->orderBy('application_deadline')->get();

        return view('scholarships.index', compact('scholarships', 'search'));
    }

    public function show(Scholarship $scholarship)
    {
        $user = Auth::user();
        $hasApplied = false;
        $application = null;

        if ($user) {
            // Record the view with applicant information
            $application = ScholarshipApplication::where('user_id', $user->id)
                ->where('scholarship_id', $scholarship->id)
                ->first();

            if ($application) {
                // Update existing application with latest applicant info
                if (!in_array($application->status, ['approved', 'rejected'])) {
                    $application->update([
                        'status' => 'viewed',
                        'applicant_name' => $user->name,
                        'applicant_email' => $user->email,
                        'applicant_phone' => $user->phone,
                        'applicant_address' => $user->address,
                    ]);
                }
            } else {
                // Create new record when first viewing the scholarship
                $application = ScholarshipApplication::create([
                    'user_id' => $user->id,
                    'scholarship_id' => $scholarship->id,
                    'status' => 'viewed',
                    'applicant_name' => $user->name,
                    'applicant_email' => $user->email,
                    'applicant_phone' => $user->phone,
                    'applicant_address' => $user->address,
                ]);
            }

            $hasApplied = $application !== null && filled($application->application_letter);
        }

        return view('scholarships.show', compact('scholarship', 'hasApplied', 'application'));
    }

    public function apply(Request $request, Scholarship $scholarship)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'application_letter' => 'nullable|string|max:5000',
        ]);

        $application = ScholarshipApplication::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->first();

        if ($application) {
            if (in_array($application->status, ['approved', 'rejected'], true)) {
                return redirect()->back()->with('error', 'This application has already been reviewed.');
            }

            $application->update([
                'status' => 'viewed',
                'application_letter' => $validated['application_letter'] ?? $application->application_letter,
                'applicant_name' => $user->name,
                'applicant_email' => $user->email,
                'applicant_phone' => $user->phone,
                'applicant_address' => $user->address,
            ]);

            $message = filled($validated['application_letter']) ? 'Application letter updated successfully!' : 'Application recorded successfully!';
            return redirect()->route('scholarships.show', $scholarship)->with('success', $message);
        }

        ScholarshipApplication::create([
            'user_id' => $user->id,
            'scholarship_id' => $scholarship->id,
            'status' => 'viewed',
            'application_letter' => $validated['application_letter'] ?? null,
            'applicant_name' => $user->name,
            'applicant_email' => $user->email,
            'applicant_phone' => $user->phone,
            'applicant_address' => $user->address,
        ]);

        return redirect()->route('scholarships.show', $scholarship)->with('success', 'Application submitted successfully!');
    }

    public function visit(Scholarship $scholarship)
    {
        $user = Auth::user();

        $application = ScholarshipApplication::firstOrNew([
            'user_id' => $user->id,
            'scholarship_id' => $scholarship->id,
        ]);

        $application->status = 'viewed';
        $application->applicant_name = $user->name;
        $application->applicant_email = $user->email;
        $application->applicant_phone = $user->phone;
        $application->applicant_address = $user->address;
        $application->save();

        return redirect()->away($scholarship->url);
    }

    public function myApplications()
    {
        $user = Auth::user();
        $applications = $user->applications()
            ->with('scholarship')
            ->latest()
            ->paginate(10);

        return view('scholarships.my-applications', compact('applications'));
    }

    public function submitReview(Request $request, Scholarship $scholarship)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:5000',
        ]);

        // Check if user already has a review for this scholarship
        $existingReview = Review::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->first();

        if ($existingReview) {
            // Update existing review
            $existingReview->update([
                'rating' => $validated['rating'],
                'review_text' => $validated['review_text'] ?? $existingReview->review_text,
            ]);
            $message = 'Review updated successfully!';
        } else {
            // Create new review
            Review::create([
                'user_id' => $user->id,
                'scholarship_id' => $scholarship->id,
                'rating' => $validated['rating'],
                'review_text' => $validated['review_text'] ?? null,
            ]);
            $message = 'Review submitted successfully!';
        }

        return redirect()->route('scholarships.show', $scholarship)->with('success', $message);
    }

    public function dashboard(Scholarship $scholarship)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('info', 'Please log in to view your scholarship dashboard.');
        }

        // Get the user's application for this scholarship
        $application = ScholarshipApplication::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->first();

        // If no application exists, create a viewed record
        if (!$application) {
            $application = ScholarshipApplication::create([
                'user_id' => $user->id,
                'scholarship_id' => $scholarship->id,
                'status' => 'viewed',
                'applicant_name' => $user->name,
                'applicant_email' => $user->email,
                'applicant_phone' => $user->phone,
                'applicant_address' => $user->address,
            ]);
        } else {
            // Update view record
            $application->update([
                'applicant_name' => $user->name,
                'applicant_email' => $user->email,
                'applicant_phone' => $user->phone,
                'applicant_address' => $user->address,
            ]);
        }

        // Get all view records for this scholarship
        $viewCount = ScholarshipApplication::where('scholarship_id', $scholarship->id)->count();
        $appliedCount = ScholarshipApplication::where('scholarship_id', $scholarship->id)
            ->whereNotNull('application_letter')
            ->count();

        return view('scholarships.dashboard', compact('scholarship', 'application', 'viewCount', 'appliedCount'));
    }

}
