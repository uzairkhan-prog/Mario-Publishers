<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Client;
use App\Models\Portfolio;

class ContactPageController extends Controller
{
    // Method to show the main page with services
    public function index()
    {
        $services = Service::whereNull('parent_id')->get();
        $portfolios = Portfolio::all();
        return view('contact', compact('services', 'portfolios')); // Adjust this to your actual view name
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:clients,email',
    //         'subject' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20',
    //         'service' => 'required|string|max:255',
    //         'message' => 'required|string',
    //         'document' => 'required|file|mimes:pdf,doc,docx|max:2048', // Validate the file
    //     ]);

    //     $fileName = null; // Initialize $fileName to store the original name

    //     // Store the uploaded document
    //     if ($request->hasFile('document')) {
    //         // Get the original file name
    //         $fileName = $request->file('document')->getClientOriginalName();
    //         // Move the file to the specified directory
    //         $request->file('document')->move(public_path('assets/client-document'), $fileName);
    //     }

    //     // Create a new client record
    //     $clientData = $request->all();
    //     $clientData['document_path'] = $fileName; // Store the document file name in the database

    //     Client::create($clientData);

    //     return response()->json(['success' => true, 'message' => 'Your message has been sent successfully.']);
    // }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|string|max:20',
        ]);

        $fileName = null;

        if ($request->hasFile('document')) {
            $fileName = $request->file('document')->getClientOriginalName();
            $request->file('document')->move(public_path('assets/client-document'), $fileName);
        }

        $clientData = $request->all();
        $clientData['document_path'] = $fileName;
        $clientData['service'] = isset($request->service) ? implode(', ', $request->service) : null;

        Client::create($clientData);

        return response()->json(['success' => true, 'message' => 'Your message has been sent successfully.']);
    }
}
