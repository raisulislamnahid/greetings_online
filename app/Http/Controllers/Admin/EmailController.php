<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function verification(){
        return view('emails.adminverify');
    }
    public function setpass(){
        $mailData = [

            'title' => 'Mail from ItSolutionStuff.com',

            'body' => 'This is for testing email using smtp.'

        ];

         

        Mail::to('raisulislamnahid@gmail.com')->send(new DemoMail($mailData));

           

        dd("Email is sent successfully.");
    }












































}
