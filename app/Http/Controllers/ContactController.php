<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:3000'],
            'privacy' => ['accepted'],
        ]);

        Log::info('New website contact request', $data);

        return back()->with('success', 'Bedankt! Je bericht is ontvangen. We nemen snel contact met je op.');
    }
}
