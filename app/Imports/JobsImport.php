<?php

namespace App\Imports;

use App\Models\JobVacancy;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class JobsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new JobVacancy([
            'title' => $row['title'] ?? $row['judul'],
            'company' => $row['company'] ?? $row['perusahaan'],
            'location' => $row['location'] ?? $row['lokasi'],
            'salary' => $row['salary'] ?? $row['gaji'],
            'description' => $row['description'] ?? $row['deskripsi'] ?? null,
        ]);
    }
}
