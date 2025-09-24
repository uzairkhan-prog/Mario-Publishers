<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Display a listing of the services
    public function index()
    {
        // Use pagination (e.g., 10 items per page)
        $services = Service::whereNull('parent_id')->orderBy('created_at', 'desc')->paginate(6);
        return view('admin.services.index', compact('services'));
    }

    // Show the form for creating a new service
    public function create()
    {
        return view('admin.services.create');
    }

    // Store a newly created service in the database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'service_type' => 'required|string',
            'summary' => 'nullable|string',
            'description' => 'required|string',
            'parent_id' => 'nullable|exists:services,id', // Validate that parent_id exists in services table
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fileName = null; // Initialize $fileName to store the original name

        if ($request->hasFile('image')) {
            $fileName = $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/services'), $fileName);
        }

        $requestData = $request->all();
        $requestData['image'] = $fileName;

        // Store the new service, including its parent_id if provided
        Service::create($requestData);

        return redirect()->route('services.index')->with('success', 'Service created successfully.');
    }

    // Show the form for editing the specified service
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    // Update the specified service in the database
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'feature_icon' => 'nullable|string|max:255', // Icon can be optional
            'service_type' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:500', // Summary can be optional
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fileName = null; // Initialize $fileName to store the original name

        if ($request->hasFile('image')) {
            // Delete the old image if it exists in the public/assets/blogs directory
            if ($service->image && file_exists(public_path('assets/services/' . $service->image))) {
                unlink(public_path('assets/services/' . $service->image));
            }

            // Store the new file in the public/assets/blogs directory and get the file name
            $fileName = $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/services'), $fileName);
        }

        // Update the blog with the new data
        $requestData = $request->all();
        if ($fileName) {
            $requestData['image'] = $fileName; // Assign the new file name if it was uploaded
        }

        $service->update($requestData);
        return redirect()->route('services.index')->with('success', 'Service updated successfully.');
    }

    // Remove the specified service from the database
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->input('ids');

        // Validate the IDs
        if (is_array($ids) && !empty($ids)) {
            Service::whereIn('id', $ids)->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    public function UploadEditorImage(Request $request)
    {
        // Define allowed extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // Validate the incoming request for file upload
        $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048', // Example validation
        ]);

        // Get the uploaded file
        $file = $request->file('file');

        // Get the extension of the uploaded file
        $extension = $file->getClientOriginalExtension();

        // Check if the file is an allowed type
        if (in_array($extension, $allowedExts)) {
            // Generate a new random name for the file
            $name = sha1(microtime()) . "." . $extension;

            // Define the path where you want to store the image
            $filePath = public_path('assets/services/' . $name);

            // Move the file to the desired location in public/assets/services
            $file->move(public_path('assets/services'), $name);

            // Generate the URL for the stored image
            $url = asset('assets/services/' . $name);

            // Return the response with the URL
            $response = new \stdClass();
            $response->link = $url;

            return response()->json($response);
        } else {
            // Handle invalid file type
            return response()->json(['error' => 'Invalid file type.'], 400);
        }
    }

    // Display a listing of the services
    public function allChilds($id)
    {
        $parentService = Service::findOrFail($id);
        $childServices = Service::where('parent_id', $id)->orderBy('created_at', 'desc')->paginate(6);
        return view('admin.services.child-service.index', compact('parentService', 'childServices'));
    }

    // Show the form for creating a child service
    public function createChild($parent_id)
    {
        $parentService = Service::findOrFail($parent_id);
        return view('admin.services.child-service.create', compact('parentService'));
    }

    // Store the new child service in the database
    public function storeChild(Request $request, $parent_id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'service_type' => 'required|string',
            'summary' => 'nullable|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fileName = null;
        if ($request->hasFile('image')) {
            $fileName = $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/services'), $fileName);
        }

        $requestData = $request->all();
        $requestData['parent_id'] = $parent_id;
        $requestData['image'] = $fileName;

        Service::create($requestData);

        return redirect()->route('services.allChilds', $parent_id)->with('success', 'Child Service created successfully.');
    }

    // Show the form for editing a child service
    public function editChild($id)
    {
        $childService = Service::findOrFail($id);
        $parentService = Service::findOrFail($childService->parent_id);
        return view('admin.services.child-service.edit', compact('childService', 'parentService'));
    }

    // Update the child service in the database
    public function updateChild(Request $request, $id)
    {
        $childService = Service::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'service_type' => 'required|string',
            'summary' => 'nullable|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fileName = $childService->image; // Keep old image
        if ($request->hasFile('image')) {
            if ($fileName && file_exists(public_path('assets/services/' . $fileName))) {
                unlink(public_path('assets/services/' . $fileName));
            }
            $fileName = $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/services'), $fileName);
        }

        $requestData = $request->all();
        $requestData['image'] = $fileName;

        $childService->update($requestData);

        return redirect()->route('services.allChilds', $childService->parent_id)->with('success', 'Child Service updated successfully.');
    }
}
