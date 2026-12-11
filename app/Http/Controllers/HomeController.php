<?php

namespace App\Http\Controllers;

use App\Destination;
use App\Feedback;
use App\SafetyAlert;
use App\Vendor;

class HomeController extends Controller
{
    public function index()
    {
        $destinations = Destination::with(['images', 'facilities', 'timeSlots', 'feedbacks'])
            ->orderBy('destination_id')
            ->get();

        $featuredHero = $destinations->take(3);
        $categories = Destination::select('category')->distinct()->whereNotNull('category')->pluck('category');
        $activeAlerts = SafetyAlert::with('destination')
            ->where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        $approvedVendors = Vendor::with('destination')
            ->where('status', 'approved')
            ->latest()
            ->take(4)
            ->get();

        $feedbacks = Feedback::with(['user', 'destination'])
            ->latest()
            ->take(3)
            ->get();

        return view('public.home', compact(
            'destinations',
            'featuredHero',
            'categories',
            'activeAlerts',
            'approvedVendors',
            'feedbacks'
        ));
    }
}
