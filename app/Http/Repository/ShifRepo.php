<?php

namespace App\Http\Repository;

use App\Http\Repository\BaseRepository;
use App\Models\Attendance;


use App\Models\ShifKerja;
use Illuminate\Support\Carbon;

class ShifRepo extends BaseRepository
{

    public $model;
    public function __construct(ShifKerja $model)
    {
        $this->model = $model;
    }



}
