<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ApiTokenController extends Controller
{
    /**
     * Create a new API token for the user.
     * The previous token is deleted and the new one is shown only once.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->tokens()->delete();

        $token = $user->createToken('api-token');

        return redirect()
            ->route('profile.edit')
            ->with('api_token', $token->plainTextToken);
    }
}
