<?php

namespace App\Http\Controllers;

use App\Models\BrandSeries;
use Illuminate\Http\Request;

class BrandSeriesController extends Controller
{
    public function index() {
        $series = BrandSeries::latest()->get();
        return view('admin.brand_series.list', compact('series'));
    }

    public function create() {
        return view('admin.brand_series.create');
    }

    public function store(Request $request) {
        $request->validate([
            'brand_name' => 'required',
            'series_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive'
        ]);

        BrandSeries::create($request->all());

        return redirect()->route('brand_series.index')->with('success', 'Brand Series created successfully!');
    }

    public function edit($id) {
        $series = BrandSeries::findOrFail($id);
        return view('admin.brand_series.edit', compact('series'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'brand_name' => 'required',
            'series_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive'
        ]);

        $series = BrandSeries::findOrFail($id);
        $series->update($request->all());
        return redirect()->route('brand_series.index')->with('success', 'Brand Series updated successfully!');
    }

    public function destroy($id) {
        $series = BrandSeries::findOrFail($id);
        $series->delete();
        return redirect()->route('brand_series.index')->with('success', 'Brand Series deleted successfully!');
    }
}
