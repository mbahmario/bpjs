<?php

require_once __DIR__.'/../vendor/autoload.php';



$config_vclaim = [
    'cons_id' =>  'consdev',
    'secret_key' => 'secretdev  ',
    'user_key' =>  'userdev',
    'base_url' => 'https://apijkn-dev.bpjs-kesehatan.go.id',
    'service_name' => 'vclaim-rest-dev'
];

//use referensi serivce
$referensi = new \Mbahmario\Bpjs\VClaim\Sep($config_vclaim);
$keyword_1 = 'ANA';
$keyword_2 = '2025-11-05';
$keyword_3 = 'Amlodipin';
$function_1 = 'insertSEPV2';
$data = [
            "request"=> [
                "t_sep"=>[
                    "noKartu"=>"0000001212",
                    "tglSep"=>"2025-11-06",
                    "ppkPelayanan"=>"10213333",
                    "jnsPelayanan"=>"2",
                    "klsRawat"=>[
                        "klsRawatHak"=>"3",
                        "klsRawatNaik"=>"",
                        "pembiayaan"=>"",
                        "penanggungJawab"=>""
                    ],
                    "noMR"=>"0034560",
                    "rujukan"=>[
                        "asalRujukan"=>"2",
                        "tglRujukan"=>"2025-11-06",
                        "noRujukan"=>"",
                        "ppkRujukan"=>""
                    ],
                    "catatan"=>"Kolik Renal",
                    "diagAwal"=>"N23",
                    "poli"=>[
                        "tujuan"=>"IGD",
                        "eksekutif"=>"0"
                    ],
                    "cob"=>[
                        "cob"=>"0"
                    ],
                    "katarak"=>[
                        "katarak"=>"0"
                    ],
                    "jaminan"=>[
                        "lakaLantas"=>"0",
                        "noLP"=>"",
                        "penjamin"=>[
                            "tglKejadian"=>"",
                            "keterangan"=>"",
                            "suplesi"=>[
                                "suplesi"=>"0",
                                "noSepSuplesi"=>"",
                                "lokasiLaka"=>[
                                    "kdPropinsi"=>"",
                                    "kdKabupaten"=>"",
                                    "kdKecamatan"=>""
                                ]
                            ],
                        ],
                    ],
                    "tujuanKunj"=>"0",
                    "flagProcedure"=>"",
                    "kdPenunjang"=>"",
                    "assesmentPel"=>"",
                    "skdp"=>[
                        "noSurat"=>"",
                        "kodeDPJP"=>""
                    ],
                    "dpjpLayan"=>"123456",
                    "noTelp"=>"0123456789",
                    //  "noTelp"=>'082000000000',
                    "user"=>"TESTINGVCLAIM"
                ]
            ]
        ];

$query = $referensi->$function_1($data);

if (isset($query['response']) && is_string($query['response'])) {
    $query['response'] = json_decode($query['response'], true);
}

// output JSON
echo json_encode($query, JSON_PRETTY_PRINT);


