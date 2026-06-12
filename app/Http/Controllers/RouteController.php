<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::orderBy('id', 'desc')->get();

        return view('routes.index', compact('routes'));
    }

    public function create()
    {
        return view('routes.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'route_code' => 'required|unique:routes',
        'route_name' => 'required|max:255',
        'start_location' => 'required|max:255',
        'end_location' => 'required|max:255',
        'distance' => 'required|numeric',
        'google_map_link' => 'nullable',
        'status' => 'required',
    ]);

    try {

        $route = Route::create($validated);

       return redirect()
    ->route('routes.index')
    ->with('success', 'Route created successfully.');

    } catch (\Exception $e) {

        dd($e->getMessage());

    }
}

    public function edit(Route $route)
    {
        return view('routes.edit', compact('route'));
    }

    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
            'route_code' => 'required|unique:routes,route_code,' . $route->id,
            'route_name' => 'required|max:255',
            'start_location' => 'required|max:255',
            'end_location' => 'required|max:255',
            'distance' => 'required|numeric',
            'google_map_link' => 'nullable',
            'status' => 'required',
        ]);

        $route->update($validated);

        return redirect()
            ->route('routes.index')
            ->with('success', 'Route updated successfully.');
    }

    public function destroy(Route $route)
    {
        $route->delete();

        return redirect()
            ->route('routes.index')
            ->with('success', 'Route deleted successfully.');
    }
}
