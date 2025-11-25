<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController
{
    public function __invoke(Tag $tag){
        // Jobs for this tag
        return view('results', ['jobs' => $tag->jobs]);
    }
}
