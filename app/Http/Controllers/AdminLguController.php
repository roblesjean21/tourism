<?php

namespace App\Http\Controllers;

use App\ArrivalRecord;
use App\Destination;
use App\Reservation;
use App\SafetyAlert;
use App\TourismReport;
use App\User;
use App\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLguController extends Controller
{
    public function dashboard()
    {
        $destinations = Destination::with(['timeSlots', 'images', 'reservations'])->get();
        $totalActiveReservations = Reservation::whereIn('reservation_status', ['pending', 'confirmed'])->count();
        $totalBookedVisitors = (int) Reservation::whereIn('reservation_status', ['pending', 'confirmed'])->sum('visitor_count');
        $totalCheckedInToday = (int) ArrivalRecord::where('arrival_status', 'checked_in')->sum('actual_visitors');
        $approvedVendorsCount = Vendor::where('status', 'approved')->count();
        $pendingVendors = Vendor::with(['user', 'destination'])->where('status', 'pending')->latest()->get();
        $activeAlertsCount = SafetyAlert::where('status', 'active')->count();
        $recentReservations = Reservation::with(['user', 'destination', 'timeSlot'])
            ->orderByDesc('booking_date')
            ->take(8)
            ->get();

        $highCrowdDestinations = $destinations->filter(function ($d) {
            return $d->utilization_percent >= 70;
        });

        return view('lgu.dashboard', compact(
            'destinations',
            'totalActiveReservations',
            'totalBookedVisitors',
            'totalCheckedInToday',
            'approvedVendorsCount',
            'pendingVendors',
            'activeAlertsCount',
            'recentReservations',
            'highCrowdDestinations'
        ));
    }

    public function users()
    {
        $users = User::with('touristProfile')->orderBy('user_id')->get();
        $roles = User::ROLES;

        return view('lgu.users', compact('users', 'roles'));
    }

    public function updateUserRole(Request $request, $id)
    {
        $data = $request->validate([
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)),
        ]);

        $user = User::findOrFail($id);
        $user->role = $data['role'];
        $user->save();

        return back()->with('success', 'Updated role for ' . $user->full_name . ' to ' . $user->role_label . '.');
    }

    public function vendors()
    {
        $vendors = Vendor::with(['user', 'destination'])->latest()->get();
        return view('lgu.vendors', compact('vendors'));
    }

    public function updateVendorStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,approved,suspended',
        ]);

        $vendor = Vendor::findOrFail($id);
        $vendor->status = $data['status'];
        $vendor->save();

        return back()->with('success', $vendor->business_name . ' is now ' . ucfirst($vendor->status) . '.');
    }

    public function reports()
    {
        $reports = TourismReport::with('generator')->latest()->get();
        return view('lgu.reports', compact('reports'));
    }

    public function generateReport(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:160',
            'report_type' => 'required|string|max:60',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'notes' => 'nullable|string|max:500',
        ]);

        $reservations = Reservation::whereBetween('booking_date', [
            $data['period_start'] . ' 00:00:00',
            $data['period_end'] . ' 23:59:59',
        ])->get();

        $arrivals = ArrivalRecord::whereBetween('arrival_time', [
            $data['period_start'] . ' 00:00:00',
            $data['period_end'] . ' 23:59:59',
        ])->get();

        $topDest = Destination::withCount('reservations')
            ->orderByDesc('reservations_count')
            ->first();

        $summary = [
            'total_reservations' => $reservations->count(),
            'confirmed_visitors' => (int) $reservations->whereIn('reservation_status', ['confirmed', 'completed'])->sum('visitor_count'),
            'checked_in_visitors' => (int) $arrivals->sum('actual_visitors'),
            'total_revenue' => (float) $reservations->where('reservation_status', '!=', 'cancelled')->sum('total_amount'),
            'top_destination' => $topDest ? $topDest->destination_name : 'N/A',
            'approved_vendors' => Vendor::where('status', 'approved')->count(),
            'active_alerts' => SafetyAlert::where('status', 'active')->count(),
        ];

        TourismReport::create([
            'generated_by' => Auth::id(),
            'report_type' => $data['report_type'],
            'title' => $data['title'],
            'period_start' => $data['period_start'],
            'period_end' => $data['period_end'],
            'summary_json' => $summary,
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Tourism report generated and stored in D6 Tourism Reports.');
    }

    public function exportReportCsv($id)
    {
        $report = TourismReport::with('generator')->findOrFail($id);
        $summary = $report->summary_json ?? [];

        $filename = 'tourism_report_' . $report->report_id . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($report, $summary) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Report ID', 'Title', 'Type', 'Period Start', 'Period End', 'Generated By']);
            fputcsv($handle, [
                $report->report_id,
                $report->title,
                $report->report_type,
                optional($report->period_start)->format('Y-m-d'),
                optional($report->period_end)->format('Y-m-d'),
                optional($report->generator)->full_name,
            ]);
            fputcsv($handle, []);
            fputcsv($handle, ['Metric', 'Value']);
            foreach ($summary as $key => $val) {
                fputcsv($handle, [ucwords(str_replace('_', ' ', $key)), $val]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
