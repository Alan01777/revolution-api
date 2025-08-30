<?php

namespace App\Http\Controllers;

use App\Models\Instance;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstanceController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instances = Instance::latest()->get();
        return view('instances.index', compact('instances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('instances.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'initial_schedule' => 'nullable|date_format:H:i',
            'final_schedule' => 'nullable|date_format:H:i',
            'timezone' => 'nullable|string|max:64',
            'allowed_days' => 'nullable', // array or bitmask; normalized below
            'min_interval_seconds' => 'nullable|integer|min:0|max:86400',
            'max_messages_per_day' => 'nullable|integer|min:0|max:50000',
            'jitter_seconds' => 'nullable|integer|min:0|max:3600',
            'priority' => 'nullable|integer|min:-1000|max:1000',
        ]);

        // Normalize allowed_days (accepts array of bit values or integer bitmask)
        $allowedDays = 127; // default: all days
        if ($request->has('allowed_days')) {
            $val = $request->input('allowed_days');
            if (is_array($val)) {
                $allowedDays = 0;
                foreach ($val as $bit) {
                    $allowedDays |= (int) $bit;
                }
            } else {
                $allowedDays = (int) $val;
            }
        }

        $data = array_merge($validated, [
            'allowed_days' => $allowedDays
        ]);
        $instance = Instance::create($data);

        return redirect()->route('instances.index')->with('success', 'Instance created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Instance $instance)
    {
        return redirect()->route('instances.edit', $instance);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Instance $instance)
    {
        $this->authorize('update', $instance);
        return view('instances.edit', compact('instance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Instance $instance)
    {
        $this->authorize('update', $instance);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'initial_schedule' => 'nullable|date_format:H:i',
            'final_schedule' => 'nullable|date_format:H:i',
            'timezone' => 'nullable|string|max:64',
            'allowed_days' => 'nullable',
            'min_interval_seconds' => 'nullable|integer|min:0|max:86400',
            'max_messages_per_day' => 'nullable|integer|min:0|max:50000',
            'jitter_seconds' => 'nullable|integer|min:0|max:3600',
            'priority' => 'nullable|integer|min:-1000|max:1000',
        ]);


        $allowedDays = $instance->allowed_days ?? 127;
        if ($request->has('allowed_days')) {
            $val = $request->input('allowed_days');
            if (is_array($val)) {
                $allowedDays = 0;
                foreach ($val as $bit) {
                    $allowedDays |= (int) $bit;
                }
            } else {
                $allowedDays = (int) $val;
            }
        }

        $data = array_merge($validated, ['allowed_days' => $allowedDays]);
        $instance->update($data);

        return redirect()->route('instances.index')->with('success', 'Instance updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Instance $instance)
    {
        $this->authorize('delete', $instance);
        $instance->delete();
        return redirect()->route('instances.index')->with('success', 'Instance deleted successfully.');
    }
}
