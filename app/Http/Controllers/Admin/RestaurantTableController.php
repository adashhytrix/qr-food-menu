<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\PlanLimitService;

class RestaurantTableController extends Controller
{
    private function restaurant()
    {
        // Temporary: first restaurant for MVP.
        // Replace with authenticated restaurant membership later.
        return Restaurant::firstOrFail();
    }

    public function index()
    {
        $restaurant = $this->restaurant();

        $tables = $restaurant->tables()
            ->latest()
            ->paginate(10);

        return view('admin.tables.index', compact(
            'restaurant',
            'tables'
        ));
    }

    public function store(Request $request)
    {
        $restaurant = $this->restaurant();
        
app(PlanLimitService::class)->check($restaurant, 'tables');

        $validated = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9_-]+$/',
            ],
        ]);

        $exists = $restaurant->tables()
            ->where('table_number', $validated['table_number'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'table_number' => 'This table already exists.',
                ])
                ->withInput();
        }

        $restaurant->tables()->create([
            'table_number' => $validated['table_number'],
            'qr_token' => Str::random(40),
            'status' => true,
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Table added successfully.');
    }

    public function destroy(RestaurantTable $table)
    {
        abort_unless(
            $table->restaurant_id === $this->restaurant()->id,
            404
        );

        $table->delete();

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Table deleted successfully.');
    }
}