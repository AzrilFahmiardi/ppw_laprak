<?php

namespace App\Exports;

use App\Models\Application;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ApplicationsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $jobId;

    public function __construct($jobId = null)
    {
        $this->jobId = $jobId;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Application::with(['user', 'job']);
        
        if ($this->jobId) {
            $query->where('job_id', $this->jobId);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pelamar',
            'Email',
            'Lowongan',
            'Perusahaan',
            'Status',
            'Tanggal Melamar'
        ];
    }

    public function map($application): array
    {
        return [
            $application->id,
            $application->user->name,
            $application->user->email,
            $application->job->title,
            $application->job->company,
            ucfirst($application->status),
            $application->created_at->format('Y-m-d H:i:s')
        ];
    }
}
