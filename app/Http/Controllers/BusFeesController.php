<?php

namespace App\Http\Controllers;

use App\Models\BusFees;
use Illuminate\Http\Request;
use App\Models\Student;

class BusFeesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buses = BusFees::all();
        return view('bus-fees.index',compact('buses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // get all routes that already have fees
        $existingRoutes = BusFees::pluck('route');

        $routes = Student::select('address')
            ->where('is_bus', 1)
            ->whereNotNull('address')
            ->where('address', '!=', '')
            ->whereNotIn('address', $existingRoutes) // 🔥 exclude
            ->distinct()
            ->get();

        return view('bus-fees.create', compact('routes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'routes' => 'required|array',
            'routes.*' => 'required|string',
            'amounts' => 'required|array',
            'amounts.*' => 'nullable|numeric|min:0'
        ]);

        foreach ($request->routes as $index => $route) {

            $amount = $request->amounts[$index] ?? null;

            // ❌ skip empty amount (optional)
            if ($amount === null || $amount === '') {
                continue;
            }

           BusFees::updateOrCreate(
                ['route' => $route],
                ['amount' => $amount]
            );
        }

        return redirect()->route('bus-fees.index')
            ->with('success', 'Bus fees saved successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BusFees $bus_fee)
    {
        return view('bus-fees.show',compact('bus_fee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BusFees $bus_fee)
    {
        return view('bus-fees.edit',compact('bus_fee'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, BusFees $bus_fee)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0'
        ]);

        $bus_fee->update([
            'amount' => $request->amount
        ]);

        return redirect()->route('bus-fees.index')
            ->with('success','Bus Fees Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BusFees $bus_fee)
    {
        $bus_fee->delete();
        return back()->with('success','Bus Fees Deleted Successfully');
    }
}
