<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class BookingPageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Bookings/Index');
    }
}
