<?php

namespace App\Http\Controllers;

use App\Models\Sport;

class LandingController extends Controller
{
  /**
   * Show the welcome page.
   */
  public function welcome()
  {
    $sports = Sport::orderBy('name')->get();
    return view('welcome', [
      'sports' => $sports
    ]);
  }

  /**
   * Show the services page.
   */
  public function services()
  {
    $sports = Sport::orderBy('name')->get();
    return view('services', [
      'sports' => $sports
    ]);
  }
}
