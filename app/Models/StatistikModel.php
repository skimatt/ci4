<?php

namespace App\Models;

use CodeIgniter\Model;

class StatistikModel extends Model
{
    protected $table            = 'statistik';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['tanggal', 'total_pengguna', 'total_produk', 'total_transaksi', 'total_pendapatan'];
    
    protected $useTimestamps    = false;
}