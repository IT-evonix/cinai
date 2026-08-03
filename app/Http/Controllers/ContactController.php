<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'not_regex:/\\d/'],
            'company' => ['required', 'string', 'max:255', 'not_regex:/\\d/'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'digits:10'],
            'product' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactInquiry::create($data);

        return redirect()->route('contact')->with('success', 'Your enquiry has been received. We will get back to you shortly.');
    }
}
