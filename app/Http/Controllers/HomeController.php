<?php

namespace app\Http\Controllers;
use App\Http\Controllers\Controller;

use app\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $users = User::all();

        // compact digunakan melempar data ke view
        return view('welcome', compact('users'));
    }

    public function show($id) {
        // findorfail digunakan untuk mencari data berdasarak id
        $user = User::findOrfail($id);

        return view('user-detail', compact('user'));
    }
}
