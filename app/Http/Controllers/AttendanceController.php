<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $history = $user->attendances()->latest()->take(5)->get();
        $status = $user->isWorking() ? 'active' : 'offline';

        return view('dashboard', compact('history', 'status'));
    }

    public function checkIn()
    {
        $user = Auth::user();

        // Prevent double check-in
        if ($user->isWorking()) {
            return back(); 
        }

        Attendance::create([
            'user_id' => $user->id,
            'check_in' => Carbon::now(),
        ]);

        return to_route('dashboard');
    }

    public function checkOut()
    {
        $user = Auth::user();
        
        // Find the record that has no check_out time yet
        $attendance = $user->attendances()->whereNull('check_out')->latest()->first();

        if ($attendance) {
            $attendance->update(['check_out' => Carbon::now()]);
        }

        return to_route('dashboard');
    }
}