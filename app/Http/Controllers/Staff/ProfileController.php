<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $staff = $user?->staff;

        if (! $staff) {
            $staff = $user->staff()->create([
                'employee_id' => 'EMP' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'department' => 'Operations',
                'hire_date' => now(),
                'phone' => null,
            ]);
        }

        return view('staff.profile.edit', compact('user', 'staff'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $staff = $user?->staff;

        if (! $staff) {
            $staff = $user->staff()->create([
                'employee_id' => 'EMP' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'department' => 'Operations',
                'hire_date' => now(),
                'phone' => null,
            ]);
        }

        $userData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
        ]);

        $staffData = $request->validate([
            'phone' => ['nullable', 'string', 'max:20'],
            'department' => ['nullable', 'string', 'max:100'],
            'hire_date' => ['nullable', 'date'],
            'employee_id' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($userData);
        $staff->update($staffData);

        return redirect()->route('staff.profile.edit')->with('success', 'Profile updated successfully.');
    }
}

