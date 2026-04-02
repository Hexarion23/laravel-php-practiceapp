<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobApplication;

class JobApplicationController extends Controller
{
    // Show form
    public function create()
    {
        return view('job-app');
    }

    // Save new application
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|max:100',
            'email' => 'required|email|max:100',
            'position_applied' => 'required|max:50',
        ]);

        JobApplication::create($request->all());

        return redirect()->route('job-app.create')->with('success', 'Application submitted successfully!');
    }

    // List all applications
    public function index()
    {
        $applications = JobApplication::orderBy('submitted_at', 'desc')->get();
        return view('view-job-apps', compact('applications'));
    }

    // Show edit form
    public function edit($id)
    {
        $application = JobApplication::findOrFail($id);
        return view('job-app', compact('application'));
    }

    // Update application
    public function update(Request $request, $id)
    {
        $application = JobApplication::findOrFail($id);

        $request->validate([
            'full_name' => 'required|max:100',
            'email' => 'required|email|max:100',
            'position_applied' => 'required|max:50',
        ]);

        $application->update($request->all());

        return redirect()->route('job-app.index')->with('success', 'Application updated successfully!');
    }

    // Delete application
    public function destroy($id)
    {
        $application = JobApplication::findOrFail($id);
        $application->delete();

        return redirect()->route('job-app.index')->with('success', 'Application deleted successfully!');
    }
}