<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Trip;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {
        $this->authorize('view', $trip);

        $validated = $request->validate([
            'category' => 'required|string|in:flights,accommodation,food,activities,transportation,shopping,other',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $trip->expenses()->create($validated);

        return redirect()->back()
            ->with('success', 'Expense added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip, Expense $expense)
    {
        $this->authorize('view', $trip);

        if ($expense->trip_id !== $trip->id) {
            abort(403);
        }

        $validated = $request->validate([
            'category' => 'required|string|in:flights,accommodation,food,activities,transportation,shopping,other',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->back()
            ->with('success', 'Expense updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip, Expense $expense)
    {
        $this->authorize('view', $trip);

        if ($expense->trip_id !== $trip->id) {
            abort(403);
        }

        $expense->delete();

        return redirect()->back()
            ->with('success', 'Expense deleted successfully!');
    }
}
