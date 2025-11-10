<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function reviews_list(){
        $reviews = Review::orderby('created_at', 'desc')->get();
        return view('admin.reviews.list',compact('reviews'));
    }

  public function reviews_update($id)
{
    $review = Review::find($id);
    if (!$review) {
        return response()->json(['success' => false, 'message' => 'Review not found']);
    }

    $review->status = $review->status === 'inactive' ? 'active' : 'inactive';
    $review->save();

    return response()->json(['success' => true, 'status' => $review->status]);
}
  public function review_delete($id)
{
    $review = Review::find($id);
    if (!$review) {
        return response()->json(['success' => false, 'message' => 'Review not found']);
    }
    $review->delete();

    return back()->with('success', 'Review deleted success!');
}



}
