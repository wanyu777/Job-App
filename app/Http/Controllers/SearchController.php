<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class SearchController
{
    public function __invoke(){
        $jobs = Job::with(['employer', 'tags'])->where('title', 'LIKE', '%'.request('q').'%')->get();
        return view('results', ['jobs' => $jobs]);
    }
}
