<?php

namespace App\Http\Controllers;

use App\Models\Response;
use Illuminate\Http\Request;

class DetailsController extends Controller
{
    public function __invoke(Response $response)
    {
        return view('details',["response" => $response]);
    }
}
