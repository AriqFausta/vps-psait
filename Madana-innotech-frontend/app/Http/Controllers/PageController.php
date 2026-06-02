<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function portfolio()
    {
        return view('pages.portfolio');
    }

    public function portfolioDetail($id)
    {
        return view('pages.portfolio-detail', ['id' => $id]);
    }

    public function services()
    {
        return view('pages.services');
    }

    public function technologies()
    {
        return view('pages.technologies');
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        // TODO: Save to database or send email
        // For now, just return success

        return back()->with('success', 'Message sent successfully!');
    }
}
