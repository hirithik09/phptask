<?php

namespace App\Models;

use CodeIgniter\Model;

class CsvModel extends Model
{
    protected $table = 'csv';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'status'];

    public function getFilteredData($start, $length, $search)
    {
        $builder = $this->builder();

        if (!empty($search)) {
            $builder->like('user_name', $search);
            $builder->orLike('email', $search);
        }

        $builder->limit($length, $start);
        return $builder->get()->getResultArray();
    }

    public function getTotalCount()
    {
        return $this->countAll();
    }

    public function getFilteredCount($search)
    {
        $builder = $this->builder();

        if (!empty($search)) {
            $builder->like('user_name', $search);
            $builder->orLike('email', $search);
        }

        return $builder->countAllResults();
    }
}
