<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobVacancy;
use App\Exports\ApplicationsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applications = Application::with(['user', 'job'])->get();
        return view('applications.index', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:job_vacancies,id',
            'cv' => 'required|file|mimes:pdf|max:2048'
        ]);

        // Check if user already applied
        $existing = Application::where('user_id', auth()->id())
            ->where('job_id', $request->job_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah melamar lowongan ini sebelumnya!');
        }

        $cvPath = $request->file('cv')->store('cvs', 'public');

        Application::create([
            'user_id' => auth()->id(),
            'job_id' => $request->job_id,
            'cv' => $cvPath,
            'status' => 'pending'
        ]);

        return redirect()->route('jobs.index')->with('success', 'Lamaran berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $application = Application::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected'
        ]);

        $application->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status lamaran berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function applicants($jobId)
    {
        $job = JobVacancy::findOrFail($jobId);
        $applications = Application::with('user')
            ->where('job_id', $jobId)
            ->get();
        
        return view('applications.index', compact('applications', 'job'));
    }

    public function export(Request $request)
    {
        $jobId = $request->get('job_id');
        return Excel::download(new ApplicationsExport($jobId), 'applications.xlsx');
    }
}
