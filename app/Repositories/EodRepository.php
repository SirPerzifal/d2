<?php 
namespace App\Repositories; 

use App\Models\EodModel;

interface EodRepositoryInterface 
{
    public function getAllDatas();
}

class EodRepository implements EodRepositoryInterface 
{
    public function getAllDatas()
    {
        return EodModel::all();
    }
}