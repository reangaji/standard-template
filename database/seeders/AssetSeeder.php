<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asset\AssetCategory;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori: Barang
        $barang = AssetCategory::create(['name' => 'Barang']);
        $barang->attributes()->createMany([
            ['name'=>'Serial Number','code'=>'serial_number','type'=>'text'],
            ['name'=>'Masa Garansi','code'=>'masa_garansi','type'=>'date'],
            ['name'=>'Nama Pemilik','code'=>'nama_pemilik','type'=>'text'],
            ['name'=>'NIP Pemilik','code'=>'nip_pemilik','type'=>'text','is_encrypted'=>true,'is_masked'=>true,'classification'=>'rahasia'],
            ['name'=>'Nama Barang','code'=>'nama_barang','type'=>'text'],
            ['name'=>'Klasifikasi Data','code'=>'klasifikasi_data','type'=>'dropdown','options'=>['biasa','terbatas','rahasia']],
        ]);

        // Kategori: Aplikasi
        $app = AssetCategory::create(['name' => 'Aplikasi']);
        $app->attributes()->createMany([
            ['name'=>'Nama Aplikasi','code'=>'nama_aplikasi','type'=>'text'],
            ['name'=>'Tanggal Pembuatan','code'=>'tanggal_pembuatan','type'=>'date'],
            ['name'=>'Pemilik Aplikasi','code'=>'pemilik_aplikasi','type'=>'text'],
            ['name'=>'IP Server','code'=>'ip_server','type'=>'text','is_encrypted'=>true,'is_masked'=>true,'classification'=>'rahasia'],
            ['name'=>'Teknologi Aplikasi','code'=>'teknologi_aplikasi','type'=>'text'],
            ['name'=>'Klasifikasi Data','code'=>'klasifikasi_data','type'=>'dropdown','options'=>['biasa','terbatas','rahasia']],
        ]);

        // Kategori: Dokumen (punya file)
        $doc = AssetCategory::create(['name' => 'Dokumen']);
        $doc->attributes()->createMany([
            ['name'=>'Nama Dokumen','code'=>'nama_dokumen','type'=>'text'],
            ['name'=>'Tanggal Pembuatan','code'=>'tanggal_pembuatan','type'=>'date'],
            ['name'=>'Nomor Dokumen','code'=>'nomor_dokumen','type'=>'text','classification'=>'terbatas'],
            ['name'=>'File Dokumen','code'=>'file_dokumen','type'=>'file','classification'=>'terbatas'],
            ['name'=>'Pemilik Dokumen','code'=>'pemilik_dokumen','type'=>'text'],
            ['name'=>'Klasifikasi Data','code'=>'klasifikasi_data','type'=>'dropdown','options'=>['biasa','terbatas','rahasia']],
        ]);
    }
}
