<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        Tag::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Tag creato con successo!');
    }
}