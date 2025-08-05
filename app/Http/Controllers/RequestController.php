<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request as HttpRequest;

class RequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $requests = Request::all();
        return view('request_item.index', ['requests' => $requests]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(HttpRequest $req)
    {

       $storeRequest = Request::create([
        'purpose' => $req->purpose
       ]);

       return redirect()->back();
    }

    public function view($id){

        $decrypt = decrypt($id);
        $items = Item::all();
        $req = Request::findOrFail($decrypt);

        return view('request_item.view', ['items' => $items, 'req' => $req]);

    }

}
