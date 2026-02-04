<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssignmentController extends Controller
{
public function show(){
    $status = "";
    $age = 65;
    if($age >= 70){
        $status = "pota";
    } else {
        $status = "ka";
    }
    return view('welcome', compact('status') );
} 

public function delete(){

$message = "Deleted Message";
return view('welcome', compact('message'));
}
    //
}
