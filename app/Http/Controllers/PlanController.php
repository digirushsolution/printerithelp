<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function plans_list(){
        $packages = Package::latest()->get();
        return view('admin.plans.index',compact('packages'));
    }

    public function plans_create(){
        return view('admin.plans.create');
    }

    public function plans_store(Request $request){
        $data = $request->validate([
            'package_name' => 'required|string|max:255',
            'price' => 'required',
            'short_description' => 'required|string',
            'description' => 'nullable|string',
            'amenities' => 'nullable|string',
            'reviews' => 'nullable|string',
            'subscriptions' => 'nullable|string',
            'status' => 'required|boolean',
            'package_type' => 'required',
        ]);
        
        $data['slug'] = Str::slug($request->package_name);
        
        $data['subscriptions'] = $request->subscriptions ? explode(',', $request->subscriptions) : [];

        Package::create($data);
        return redirect()->route('plans.list')->with('success', 'Package created.');
    }

    public function plans_delete($id){
        Package::find($id)->delete();
        return redirect()->back()->with('success','Package Deleted Successfully.');
    }

    public function plans_edit($id){
        $package = Package::find($id);
        return view('admin.plans.edit',compact('package'));
    }

    public function plans_update(Request $request,$id) {
        $package = Package::find($id);

        $data = $request->validate([
            'package_name' => 'required|string|max:255',
            'price' => 'required',
            'short_description' => 'required|string',
            'description' => 'nullable|string',
            'amenities' => 'nullable|string',
            'reviews' => 'nullable|string',
            'subscriptions' => 'nullable|string',
            'status' => 'required|boolean',
            'package_type' => 'required',
        ]);

        $data['slug'] = Str::slug($request->package_name);
        $data['subscriptions'] = $request->subscriptions ? explode(',', $request->subscriptions) : [];

        $package->update($data);

        return redirect()->route('plans.list')->with('success', 'Package updated.');
    }
}
