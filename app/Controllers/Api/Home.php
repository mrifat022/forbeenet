<?php

namespace App\Controllers\Api;

use App\Models\PaketModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\RESTful\ResourceController;

class Home extends ResourceController
{
    use ResponseTrait;

    public function show($paket_id = null)
    {
        $model = new PaketModel();
        $data = $model->find($paket_id);

        return $this->respond($data);
    }
}
