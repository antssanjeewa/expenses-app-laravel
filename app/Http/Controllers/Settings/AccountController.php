<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AccountController extends Controller
{
    public function index()
    {
        return Inertia::render('settings/Accounts', [
            'accounts' => Account::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'color' => 'nullable|string',
            'balance' => 'required|numeric',
        ]);

        Account::create($validated);

        return back();
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'color' => 'nullable|string',
            'balance' => 'required|numeric',
        ]);

        $account->update($validated);

        return back();
    }

    public function destroy(Account $account)
    {
        $account->delete();

        return back();
    }
}
