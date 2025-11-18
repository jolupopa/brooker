<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
     public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            'cliente' => Inertia::render('dashboard/cliente-dashboard'),
            'transportista' => Inertia::render('dashboard/transporter-dashboard'),
            'admin' => Inertia::render('dashboard/admin-dashboard'),
            default => abort(403),
        };
    }
}
