<?php

namespace App\Console\Commands;

use App\Imports\MasterDesaImport;
use App\Imports\MasterKecamatanImport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ImportMasterWilayah extends Command
{
    protected $signature = 'master-wilayah:import';
    protected $description = 'Import master kecamatan dan desa Wonogiri';

    public function handle(): int
    {
        $pathKecamatan = base_path('database/master/master_kecamatan.xlsx');
        $pathDesa = base_path('database/master/master_desa.xlsx');

        if (!file_exists($pathKecamatan)) {
            $this->error('File master_kecamatan.xlsx tidak ditemukan.');
            return self::FAILURE;
        }

        if (!file_exists($pathDesa)) {
            $this->error('File master_desa.xlsx tidak ditemukan.');
            return self::FAILURE;
        }

        $this->info('Import master kecamatan...');
        Excel::import(new MasterKecamatanImport, $pathKecamatan);

        $this->info('Import master desa...');
        Excel::import(new MasterDesaImport, $pathDesa);

        $this->info('Import master wilayah selesai.');

        return self::SUCCESS;
    }
}