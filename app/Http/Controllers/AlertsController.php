<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AlertsController extends Controller
{
    public function index(): Response
    {
        $alerts = Alert::query()
            ->with('device')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return Inertia::render('Alerts', [
            'alerts' => $alerts,
        ]);
    }

    public function toggleStatus(Alert $alert): RedirectResponse
    {
        $alert->update([
            'is_resolved' => !$alert->is_resolved,
        ]);

        return redirect()->back();
    }

    public function resolveAll(): RedirectResponse
    {
        Alert::query()
            ->where('is_resolved', false)
            ->update(['is_resolved' => true]);

        return redirect()->back();
    }
}
