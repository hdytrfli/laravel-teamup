<?php

namespace App\Http\Controllers;

use App\Models\Sport;

class ArticleController extends Controller
{
  /**
   * Display the specified resource.
   */
  public function show(Sport $sport)
  {
    $sport->load([
      'contents'
    ]);

    return view('public.articles.show', [
      'sport' => $sport,
    ]);
  }
}
