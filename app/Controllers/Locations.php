<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Locations extends Controller
{
    public function getAreasByTaluk($talukId)
    {
        $db = \Config\Database::connect();
        $areas = $db->table('areas')->where('taluk_id', $talukId)->get()->getResultArray();
        return $this->response->setJSON($areas);
    }

    public function getPincodeByArea($areaId)
    {
        $db = \Config\Database::connect();
        $area = $db->table('areas')->where('id', $areaId)->get()->getRowArray();
        return $this->response->setJSON($area);
    }
}
