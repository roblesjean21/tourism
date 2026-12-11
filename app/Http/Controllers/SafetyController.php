<?php

namespace App\Http\Controllers;

use App\Destination;
use App\SafetyAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SafetyController extends Controller
{
    public function publicIndex()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->role, ['safety_personnel', 'admin_lgu'], true)) {
                return redirect()->route('safety.dashboard');
            }
            if (in_array($user->role, ['tourist', 'vendor'], true)) {
                return redirect()->route('workspace.safety');
            }
            return redirect($user->dashboardRoute());
        }

        $alerts = SafetyAlert::with(['destination', 'user'])
            ->where('status', 'active')
            ->latest()
            ->get();

        $destinations = Destination::with('timeSlots')->orderBy('destination_id')->get();

        return view('public.safety', compact('alerts', 'destinations'));
    }

    public function workspaceIndex()
    {
        $alerts = SafetyAlert::with(['destination', 'user'])
            ->where('status', 'active')
            ->latest()
            ->get();

        $destinations = Destination::with('timeSlots')->orderBy('destination_id')->get();

        return view('workspace.safety', compact('alerts', 'destinations'));
    }

    public function dashboard()
    {
        $destinations = Destination::with('timeSlots')->orderBy('destination_id')->get();
        $alerts = SafetyAlert::with(['destination', 'user'])->latest()->get();

        return view('safety.dashboard', compact('destinations', 'alerts'));
    }

    public function storeAlert(Request $request)
    {
        $data = $request->validate([
            'destination_id' => 'nullable|exists:destinations,destination_id',
            'title' => 'required|string|max:160',
            'severity' => 'required|in:info,advisory,warning,emergency',
            'message' => 'required|string|max:1000',
            'policy_update' => 'nullable|string|max:600',
        ]);

        SafetyAlert::create([
            'user_id' => Auth::id(),
            'destination_id' => $data['destination_id'] ?? null,
            'title' => $data['title'],
            'severity' => $data['severity'],
            'message' => $data['message'],
            'policy_update' => $data['policy_update'] ?? null,
            'status' => 'active',
        ]);

        return back()->with('success', 'Safety alert and policy broadcast published.');
    }

    public function toggleAlertStatus($id)
    {
        $alert = SafetyAlert::findOrFail($id);
        $alert->status = $alert->status === 'active' ? 'resolved' : 'active';
        $alert->save();

        return back()->with('success', 'Alert "' . $alert->title . '" marked as ' . ucfirst($alert->status) . '.');
    }
}
