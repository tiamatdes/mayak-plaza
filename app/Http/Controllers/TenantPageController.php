<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Inertia\Inertia;
use Inertia\Response;

class TenantPageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Tenants/Index');
    }

    public function show(Tenant $tenant): Response
    {
        return Inertia::render('Tenants/Show', [
            'tenantId' => $tenant->id,
        ]);
    }
}
