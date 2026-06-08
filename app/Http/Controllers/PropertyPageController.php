<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class PropertyPageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Properties/Index');
    }
}
