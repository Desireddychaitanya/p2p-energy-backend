<?php

namespace App\Http\Controllers;

use App\Models\Prosumer;
use Illuminate\Http\Request;

class ProsumerController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'state' => 'required|string',
            'city' => 'required|string',
            'discom' => 'required|string',
            'locality' => 'required|string',
            'pinCode' => 'required|digits:6',
            'meterNumber' => 'required|string',
            'connectionNumber' => 'required|string',
            'meteringCategory' => 'required|string',
            'solarCapacity' => 'required|numeric|min:0',
        ]);

        $prosumer = Prosumer::create($validated);

        return response()->json([
            'message' => 'Prosumer registered successfully!',
            'data' => $prosumer
        ], 201);
    }
}
