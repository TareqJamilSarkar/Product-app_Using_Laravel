<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        $message = session('success', 'You have been logged out successfully.');

        // Return 401 response to clear HTTP Basic Auth credentials from browser
        return response()
            ->view('admin.logout', ['message' => $message], 401)
            ->header('WWW-Authenticate', 'Basic realm="Admin Area"');
    }
}
