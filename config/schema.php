<?php
/*
 * Definisi halaman dan kolom disesuaikan dengan db_sim_tani.sql.
 * Field id utama tidak ditampilkan karena menggunakan AUTO_INCREMENT.
 */
return [
    'petani' => [
        'table'=>'petani','title'=>'Data Petani','pk'=>'id_Petani',
        'fields'=>[
            'nama_Petani'=>['label'=>'Nama Petani','type'=>'text','required'=>true],
            'no_Hp'=>['label'=>'Nomor HP','type'=>'tel','required'=>true],
            'alamat'=>['label'=>'Alamat','type'=>'textarea','required'=>true],
        ]
    ],
    'lahan' => [
        'table'=>'lahan','title'=>'Data Lahan','pk'=>'id_Lahan',
        'fields'=>[
            'id_Petani'=>['label'=>'Pemilik / Petani','type'=>'select','ref'=>'petani','refpk'=>'id_Petani','refname'=>'nama_Petani','required'=>true],
            'nama_Lahan'=>['label'=>'Nama Lahan','type'=>'text','required'=>true],
            'luas_Hektar'=>['label'=>'Luas (Hektar)','type'=>'number','step'=>'0.01','min'=>'0','required'=>true],
            'alamat_Lahan'=>['label'=>'Alamat Lahan','type'=>'textarea','required'=>true],
        ]
    ],
    'supplier' => [
        'table'=>'supplier','title'=>'Data Supplier','pk'=>'id_Supplier',
        'fields'=>[
            'nama_Supplier'=>['label'=>'Nama Supplier','type'=>'text','required'=>true],
            'no_Hp'=>['label'=>'Nomor HP','type'=>'tel','required'=>true],
            'alamat'=>['label'=>'Alamat','type'=>'textarea','required'=>true],
        ]
    ],
    'pembeli' => [
        'table'=>'pembeli','title'=>'Data Pembeli','pk'=>'id_Pembeli',
        'fields'=>[
            'nama_Pembeli'=>['label'=>'Nama Pembeli','type'=>'text','required'=>true],
            'no_Hp'=>['label'=>'Nomor HP','type'=>'tel','required'=>true],
            'alamat'=>['label'=>'Alamat','type'=>'textarea','required'=>true],
        ]
    ],
    'kategori_barang' => [
        'table'=>'kategori_barang','title'=>'Kategori Barang','pk'=>'id_Kategori',
        'fields'=>[
            'nama_Kategori'=>['label'=>'Nama Kategori','type'=>'text','required'=>true],
        ]
    ],
    'barang' => [
        'table'=>'barang','title'=>'Data Barang','pk'=>'id_Barang',
        'fields'=>[
            'id_Kategori'=>['label'=>'Kategori','type'=>'select','ref'=>'kategori_barang','refpk'=>'id_Kategori','refname'=>'nama_Kategori','required'=>true],
            'nama_Barang'=>['label'=>'Nama Barang','type'=>'text','required'=>true],
            'satuan'=>['label'=>'Satuan','type'=>'text','required'=>true,'placeholder'=>'Contoh: kg, karung, liter'],
            'harga_Referensi'=>['label'=>'Harga Referensi (Rp)','type'=>'number','step'=>'0.01','min'=>'0','required'=>true],
        ]
    ],
    'gudang' => [
        'table'=>'gudang','title'=>'Data Gudang','pk'=>'id_Gudang',
        'fields'=>[
            'nama_Gudang'=>['label'=>'Nama Gudang','type'=>'text','required'=>true],
            'lokasi'=>['label'=>'Lokasi','type'=>'textarea','required'=>true],
        ]
    ],
    'stok_gudang' => [
        'table'=>'stok_gudang','title'=>'Stok Gudang','pk'=>'id_Stok_Gudang',
        'fields'=>[
            'id_Gudang'=>['label'=>'Gudang','type'=>'select','ref'=>'gudang','refpk'=>'id_Gudang','refname'=>'nama_Gudang','required'=>true],
            'id_barang'=>['label'=>'Barang','type'=>'select','ref'=>'barang','refpk'=>'id_Barang','refname'=>'nama_Barang','required'=>true],
            'jumlah_stok'=>['label'=>'Jumlah Stok','type'=>'number','step'=>'1','min'=>'0','required'=>true],
            'updated_at'=>['label'=>'Terakhir Diperbarui','type'=>'datetime-local','required'=>true],
        ]
    ],
    'penerimaan' => [
        'table'=>'penerimaan','title'=>'Penerimaan Barang','pk'=>'id_Penerimaan',
        'fields'=>[
            'id_Supplier'=>['label'=>'Supplier','type'=>'select','ref'=>'supplier','refpk'=>'id_Supplier','refname'=>'nama_Supplier','required'=>true],
            'id_Gudang'=>['label'=>'Gudang Tujuan','type'=>'select','ref'=>'gudang','refpk'=>'id_Gudang','refname'=>'nama_Gudang','required'=>true],
            'no_dokumen'=>['label'=>'Nomor Dokumen','type'=>'text','required'=>true],
            'tanggal_terima'=>['label'=>'Tanggal Penerimaan','type'=>'datetime-local','required'=>true],
        ]
    ],
    'detail_penerimaan' => [
        'table'=>'detail_penerimaan','title'=>'Detail Penerimaan','pk'=>'id_Detail_Penerimaan',
        'fields'=>[
            'id_Penerimaan'=>['label'=>'Transaksi Penerimaan','type'=>'select','ref'=>'penerimaan','refpk'=>'id_Penerimaan','refname'=>'no_dokumen','required'=>true],
            'id_Barang'=>['label'=>'Barang','type'=>'select','ref'=>'barang','refpk'=>'id_Barang','refname'=>'nama_Barang','required'=>true],
            'jumlah'=>['label'=>'Jumlah','type'=>'number','step'=>'1','min'=>'1','required'=>true],
            'harga_satuan'=>['label'=>'Harga Satuan (Rp)','type'=>'number','step'=>'0.01','min'=>'0','required'=>true],
        ]
    ],
    'distribusi' => [
        'table'=>'distribusi_pupuk','title'=>'Distribusi Pupuk','pk'=>'id_Distribusi',
        'fields'=>[
            'id_Petani'=>['label'=>'Petani Penerima','type'=>'select','ref'=>'petani','refpk'=>'id_Petani','refname'=>'nama_Petani','required'=>true],
            'id_Gudang'=>['label'=>'Gudang Asal','type'=>'select','ref'=>'gudang','refpk'=>'id_Gudang','refname'=>'nama_Gudang','required'=>true],
            'no_dokumen'=>['label'=>'Nomor Dokumen','type'=>'text','required'=>true],
            'tanggal_distribusi'=>['label'=>'Tanggal Distribusi','type'=>'datetime-local','required'=>true],
        ]
    ],
    'detail_distribusi_pupuk' => [
        'table'=>'detail_distribusi_pupuk','title'=>'Detail Distribusi Pupuk','pk'=>'id_Detail_Distribusi_Pupuk',
        'fields'=>[
            'id_Distribusi'=>['label'=>'Transaksi Distribusi','type'=>'select','ref'=>'distribusi_pupuk','refpk'=>'id_Distribusi','refname'=>'no_dokumen','required'=>true],
            'id_Barang'=>['label'=>'Barang','type'=>'select','ref'=>'barang','refpk'=>'id_Barang','refname'=>'nama_Barang','required'=>true],
            'jumlah'=>['label'=>'Jumlah','type'=>'number','step'=>'0.01','min'=>'0.01','required'=>true],
        ]
    ],
    'panen' => [
        'table'=>'panen','title'=>'Data Panen','pk'=>'id_Panen',
        'fields'=>[
            'id_Lahan'=>['label'=>'Lahan','type'=>'select','ref'=>'lahan','refpk'=>'id_Lahan','refname'=>'nama_Lahan','required'=>true],
            'id_Barang'=>['label'=>'Komoditas / Barang','type'=>'select','ref'=>'barang','refpk'=>'id_Barang','refname'=>'nama_Barang','required'=>true],
            'id_Gudang'=>['label'=>'Gudang Penyimpanan','type'=>'select','ref'=>'gudang','refpk'=>'id_Gudang','refname'=>'nama_Gudang','required'=>true],
            'tanggal_Panen'=>['label'=>'Tanggal Panen','type'=>'date','required'=>true],
            'berat_kg'=>['label'=>'Berat (kg)','type'=>'number','step'=>'0.01','min'=>'0.01','required'=>true],
            'grade'=>['label'=>'Grade / Kualitas','type'=>'text','required'=>true],
            'harga_per_kg'=>['label'=>'Harga per Kg (Rp)','type'=>'number','step'=>'1','min'=>'0','required'=>true],
        ]
    ],
    'penjualan' => [
        'table'=>'penjualan','title'=>'Penjualan','pk'=>'id_Penjualan',
        'fields'=>[
            'id_Pembeli'=>['label'=>'Pembeli','type'=>'select','ref'=>'pembeli','refpk'=>'id_Pembeli','refname'=>'nama_Pembeli','required'=>true],
            'id_Gudang'=>['label'=>'Gudang','type'=>'select','ref'=>'gudang','refpk'=>'id_Gudang','refname'=>'nama_Gudang','required'=>true],
            'no_nota'=>['label'=>'Nomor Nota','type'=>'text','required'=>true],
            'tanggal_jual'=>['label'=>'Tanggal Penjualan','type'=>'datetime-local','required'=>true],
        ]
    ],
    'detail_penjualan' => [
        'table'=>'detail_penjualan','title'=>'Detail Penjualan','pk'=>'id_Detail_Penjualan',
        'fields'=>[
            'id_Penjualan'=>['label'=>'Transaksi Penjualan','type'=>'select','ref'=>'penjualan','refpk'=>'id_Penjualan','refname'=>'no_nota','required'=>true],
            'id_Barang'=>['label'=>'Barang','type'=>'select','ref'=>'barang','refpk'=>'id_Barang','refname'=>'nama_Barang','required'=>true],
            'jumlah'=>['label'=>'Jumlah','type'=>'number','step'=>'1','min'=>'1','required'=>true],
            'harga_satuan'=>['label'=>'Harga Satuan (Rp)','type'=>'number','step'=>'0.01','min'=>'0','required'=>true],
        ]
    ],
];
