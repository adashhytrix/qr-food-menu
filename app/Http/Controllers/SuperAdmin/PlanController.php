<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::withCount('subscriptions')
            ->latest()
            ->paginate(10);

        return view('super-admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('super-admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['required', 'numeric', 'min:0'],
            'max_products' => ['required', 'integer', 'min:1'],
            'max_tables' => ['required', 'integer', 'min:1'],
            'max_staff' => ['required', 'integer', 'min:1'],
            'features' => ['nullable', 'array'],
            'features.*' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);

        if (Plan::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(5));
        }

        Plan::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'monthly_price' => $validated['monthly_price'],
            'yearly_price' => $validated['yearly_price'],
            'max_products' => $validated['max_products'],
            'max_tables' => $validated['max_tables'],
            'max_staff' => $validated['max_staff'],
            'features' => collect($validated['features'] ?? [])
                ->map(fn ($feature) => trim($feature))
                ->filter()
                ->unique()
                ->values()
                ->all(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('super-admin.plans.index')
            ->with('success', 'Plan created successfully.');
    }

    public function edit(Plan $plan)
    {
        return view('super-admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['required', 'numeric', 'min:0'],
            'max_products' => ['required', 'integer', 'min:1'],
            'max_tables' => ['required', 'integer', 'min:1'],
            'max_staff' => ['required', 'integer', 'min:1'],
            'features' => ['nullable', 'array'],
            'features.*' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $plan->update([
            'name' => $validated['name'],
            'monthly_price' => $validated['monthly_price'],
            'yearly_price' => $validated['yearly_price'],
            'max_products' => $validated['max_products'],
            'max_tables' => $validated['max_tables'],
            'max_staff' => $validated['max_staff'],
            'features' => collect($validated['features'] ?? [])
                ->map(fn ($feature) => trim($feature))
                ->filter()
                ->unique()
                ->values()
                ->all(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('super-admin.plans.index')
            ->with('success', 'Plan updated successfully.');
    }

    public function updateStatus(Plan $plan)
    {
        $plan->update([
            'is_active' => !$plan->is_active,
        ]);

        return back()->with('success', 'Plan status updated successfully.');
    }
}
