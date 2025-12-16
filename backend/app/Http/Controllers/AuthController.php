<?php

namespace App\Http\Controllers;

use App\Models\PersonalAccessToken;
use App\Models\Society;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            "id_card_number" => "required",
            "password" => "required"
        ]);

        $society = Society::with('regional')->where('id_card_number', $validated['id_card_number'])->first();
        if (!$society) {
            return response()->json([
                "message" => "ID Card Number or Password incorrect"
            ], 401);
        }

        if ($validated['password'] !== $society->password) {
            return response()->json([
                "message" => "ID Card Number or Password incorrect"
            ], 401);
        }

        $token = md5($society->id_card_number);

        $society->update([
            "login_tokens" => $token
        ]);

        return response()->json([
            "name" => $society->name,
            "born_date" => $society->born_date,
            "gander" => $society->gander,
            "address" => $society->address,
            "token" => $token,
            "regional" => $society->regional
        ], 200);
    }

    public function logout(Request $request)
    {
        $society = $request->get('society');

        $society->update(['login_tokens'=> null]);

        return response()->json([
            "message" => "Logout success",
        ], 200);
    }
}
