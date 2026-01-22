<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Retrieve the user for the given ID.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        return User::findOrFail($id);
    }

    public function authenticate(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        $user = User::where('email', $username)->first();

        if ($user && Hash::check($password, $user->password)) {
                                // Valid credentials
            // Auth::login($user); // Or generate JWT token
            return response()->json(['token' => $user->api_token, 'message' => 'Logged in']);
        } else {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

    }
}
