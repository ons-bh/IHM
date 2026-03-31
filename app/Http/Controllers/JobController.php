<?php

namespace App\Http\Controllers;

use App\Models\Offre;

class JobController extends Controller
{
    public function index()
    {
        // On développe cette page dans la prochaine étape
        return view('jobs.index');
    }

    public function show(Offre $offre)
    {
        return view('jobs.show', compact('offre'));
    }
}