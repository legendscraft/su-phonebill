<?php

namespace App\Http\Controllers;

use App\Models\Directory;
use Illuminate\Http\Request;

class PublicDirectoryController extends Controller
{
    public function index()
    {
        $extensions = Directory::orderBy('directory_name')
            ->orderBy('directory_extension')
            ->get();
        return view('public-directory',compact('extensions'));
    }

    public function show($id)
    {
        $extensions = Directory::orderBy('directory_name')
            ->orderBy('directory_extension')
            ->get();
        return $id;
    }
}
