<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('SelectUserType')->only('selectUserType');
    }

    public function selectUserType(Request $request)
    {
        $validatedData = $request->validate([
            'role' => 'required|in:patient,nurse,doctor,admin',
        ]);
    
        return response()->json(['role' => $validatedData['role']]);
    }
}
