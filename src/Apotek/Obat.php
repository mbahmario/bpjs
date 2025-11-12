<?php
namespace Mbahmario\Bpjs\Apotek;

use Mbahmario\Bpjs\BpjsService;

class Obat extends BpjsService
{
    //add new methods for handling non-racikan and racikan obat
    public function tambahObatNonRacikan($data=[])
    {
        $response = $this->post('obatnonracikan/v3/insert', $data);
        return json_decode($response, true);
    }
    public function tambahObatRacikan($data=[])
    {
        $response = $this->post('obatracikan/v3/insert', $data);
        return json_decode($response, true);
    }
   
}