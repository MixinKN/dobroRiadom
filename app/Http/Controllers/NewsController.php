<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function show($id) {
        return view('news.show'); // демо-данные уже в blade
    }
}
