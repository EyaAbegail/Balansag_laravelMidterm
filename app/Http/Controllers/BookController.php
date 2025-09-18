<?php


namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $BookController = BookController::with('author_id')->latest()->get();
        return view('author_id.index', compact('author_id'));
    }

}
