<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
         $tags = Tag::orderByDesc('id')->paginate(10);
        return view('admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|array|min:1',
            'name.*' => 'required|string|max:255',
        ]);

       Tag::create([
            'name' => json_encode($request->name),
        ]);
        return redirect()->route('tags.index')->with('success', 'Tags created successfully!');
    }

    public function edit($id)
    {
        $tag = Tag::findOrFail($id);

        // JSON ko array banado
        $tag->name = json_decode($tag->name, true);

        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|array|min:1',
            'name.*' => 'required|string|max:255',
        ]);

        $tag = Tag::findOrFail($id);
        $tag->update([
            'name' => $request->name, // JSON cast auto handle karega
        ]);

        return redirect()->route('tags.index')->with('success', 'Tags updated successfully!');
    }

     public function tagsBulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return redirect()->back()->with('error', 'No records selected.');
        }

        Tag::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Selected tags deleted successfully!');
    }

    public function destroy(Tag $tag)
    {
    $tag->delete();
    return redirect()->route('tags.index')->with('success', 'Tag deleted successfully.');
    }

}
