<?php

namespace App\Models;

use CodeIgniter\Model;

class OrangModel extends Model
{
    protected $table = 'orang';
    // dibawah ini mengikuti pak sandika
    protected $useTimestamps = true;
    // protected $createdField = 'created_at';
    // protected $updatedField = 'updated_at';
    protected $allowedFields = ['nama', 'alamat'];

    public function search($keyword)
    {
        return $this->table($this->table)
            ->groupStart()
            ->where("nama ILIKE '%{$keyword}%'", null, false)
            ->orWhere("alamat ILIKE '%{$keyword}%'", null, false)
            ->groupEnd();
    }
}
