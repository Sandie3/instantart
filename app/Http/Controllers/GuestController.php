<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Posts;

class GuestController extends Controller
{
	public function index()
	{
		$userCount = User::count();
		$postCount = Posts::count();
		$earningsCount = 0;
		return view('layouts.guest', compact('userCount', 'postCount', 'earningsCount'));
	}
}
