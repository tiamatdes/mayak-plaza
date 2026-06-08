<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ContractPageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Contracts/Index');
    }
}
