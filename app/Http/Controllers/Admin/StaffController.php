<?php

namespace App\Http\Controllers\Admin;


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\PlanLimitService;

class StaffController extends Controller
{
    private function restaurant(): Restaurant
    {
        return Restaurant::firstOrFail();
    }

    public function index()
    {
        $staff = $this->restaurant()
            ->staff()
            ->latest()
            ->paginate(10);

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

   
public function store(Request $request)
{
    $restaurant = $this->restaurant();

    try {

        app(PlanLimitService::class)->check($restaurant, 'staff');

    } catch (\Throwable $e) {

        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }

    $validated = $request->validate([
        'name' => 'required|string|max:100',

        'email' => [
            'required',
            'email',
            'max:150',
            Rule::unique('staff', 'email')
                ->where('restaurant_id', $restaurant->id),
        ],

        'phone' => 'nullable|string|max:20',
        'password' => 'required|string|min:8|confirmed',

        'role' => [
            'required',
            Rule::in(['manager', 'kitchen', 'waiter']),
        ],
    ]);

    $restaurant->staff()->create($validated);

    return redirect()
        ->route('admin.staff.index')
        ->with('success', 'Staff member created successfully.');
}


    public function edit($id)
    {
        $staffMember = $this->restaurant()
            ->staff()
            ->findOrFail($id);

        return view('admin.staff.edit', compact('staffMember'));
    }

    public function update(Request $request, $id)
    {
        $restaurant = $this->restaurant();

        $staffMember = $restaurant->staff()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('staff', 'email')
                    ->where('restaurant_id', $restaurant->id)
                    ->ignore($staffMember->id),
            ],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => [
                'required',
                Rule::in(['manager', 'kitchen', 'waiter']),
            ],
            'status' => 'required|boolean',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $staffMember->update($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    public function destroy($id)
    {
        $staffMember = $this->restaurant()
            ->staff()
            ->findOrFail($id);

        $staffMember->delete();

        return back()->with('success', 'Staff member deleted successfully.');
    }
}
