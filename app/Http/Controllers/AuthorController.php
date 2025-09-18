<?php


namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $author = AuthorController::with('books')->latest()->get();
        return view('authors.index', compact('authors'));
    }

}
    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'bio' => 'required',
        ]);
    }

