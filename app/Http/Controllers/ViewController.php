<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViewController extends Controller
{
    public function homeView(Request $request)
    {
        return view('home.index');
    }

    public function aboutView(Request $request)
    {
        return view('about.index');
    }

    public function contactView(Request $request)
    {
        return view('contact.index');
    }

    public function restaurantView(Request $request)
    {
        return view('restaurant.index');
    }

    public function restaurantBarView(Request $request)
    {
        return view('restaurant-bar.index');
    }

    public function eventView(Request $request)
    {
        return view('event.index');
    }

    public function roomsList(Request $request)
    {
        return view('rooms.list.index');
    }

    public function roomsView(Request $request, $display)
    {
        return view('rooms.view.index', [
            'slug' => $display
        ]);
    }

    public function checkoutView(Request $request)
    {
        return view('checkout.index');
    }

    // public function bookView(Request $request)
    // {
    //     return view('book.index');
    // }
}
