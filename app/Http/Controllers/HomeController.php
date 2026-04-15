<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $role = session('role');

        if ($role === 'admin') {
            return redirect('/admin/dashboard');
        }

        $featuredTreatments = Treatment::query()
            ->where('status', 'available')
            ->orderBy('price')
            ->limit(4)
            ->get();

        $reviews = Review::query()
            ->where('is_visible', true)
            ->latest()
            ->limit(6)
            ->get();

        $ratingCount = Review::query()->where('is_visible', true)->count();
        $ratingAverage = Review::query()->where('is_visible', true)->avg('rating');

        $carouselServices = [
            [
                'name' => 'Zirconia Veneers',
                'summary' => 'Premium cosmetic restoration for natural, durable, and confident smiles.',
                'image' => '/images/services/zirconia-veneers.svg',
                'link' => '/treatments',
            ],
            [
                'name' => 'Airflow Cleaning',
                'summary' => 'Advanced guided biofilm therapy for deep but gentle cleaning comfort.',
                'image' => '/images/services/airflow-cleaning.svg',
                'link' => '/treatments',
            ],
            [
                'name' => 'Braces Care',
                'summary' => 'Orthodontic planning and maintenance for better alignment and bite.',
                'image' => '/images/services/braces-care.svg',
                'link' => '/treatments',
            ],
            [
                'name' => 'Root Canal Treatment',
                'summary' => 'Tooth-saving treatment with modern methods focused on comfort and precision.',
                'image' => '/images/services/root-canal.svg',
                'link' => '/treatments',
            ],
            [
                'name' => 'Dental Filling',
                'summary' => 'Fast restorative treatment for cavities using durable modern filling materials.',
                'image' => '/images/services/dental-filling.svg',
                'link' => '/treatments',
            ],
            [
                'name' => 'Teeth Cleaning',
                'summary' => 'Routine prophylaxis to remove plaque and keep gums and teeth healthy.',
                'image' => '/images/services/teeth-cleaning.svg',
                'link' => '/treatments',
            ],
            [
                'name' => 'Tooth Whitening',
                'summary' => 'Professional whitening session to improve shade and smile brightness safely.',
                'image' => '/images/services/tooth-whitening.svg',
                'link' => '/treatments',
            ],
            [
                'name' => 'Extraction',
                'summary' => 'Careful tooth extraction for problematic teeth with post-procedure guidance.',
                'image' => '/images/services/extraction.svg',
                'link' => '/treatments',
            ],
        ];

        return view('home', compact('featuredTreatments', 'reviews', 'ratingCount', 'ratingAverage', 'carouselServices'));
    }

    public function submitReview(Request $request)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:8|max:800',
            'reviewer_name' => 'nullable|string|max:120',
        ]);

        $userId = session('user_id');
        $storedName = null;

        if ($userId) {
            $storedName = User::find($userId)?->name;
        }

        Review::create([
            'user_id' => $userId,
            'reviewer_name' => $storedName ?: ($data['reviewer_name'] ?: 'Guest User'),
            'rating' => $data['rating'],
            'comment' => trim($data['comment']),
            'is_visible' => true,
        ]);

        return redirect('/home#reviews')->with('success', 'Thank you. Your clinic rating was submitted.');
    }

    public function members()
    {
        $team = [
            [
                'name' => 'Dr. Maria Santos',
                'role' => 'Lead Dentist',
                'focus' => 'General & restorative care',
                'experience' => '12 years clinical practice',
            ],
            [
                'name' => 'Dr. Paolo Reyes',
                'role' => 'Orthodontic Consultant',
                'focus' => 'Braces and bite alignment',
                'experience' => '9 years orthodontic planning',
            ],
            [
                'name' => 'Dr. Anne Dela Cruz',
                'role' => 'Endodontic Dentist',
                'focus' => 'Root canal and infection control',
                'experience' => '10 years endodontic cases',
            ],
            [
                'name' => 'Ms. Carla Mendoza',
                'role' => 'Patient Care Coordinator',
                'focus' => 'Booking and treatment coordination',
                'experience' => '7 years patient support',
            ],
        ];

        return view('members', compact('team'));
    }
}
