<?php

namespace App\Http\Repository;

use App\Http\Repository\BaseRepository;
use App\Models\Attendance;


use App\Models\ShifKerja;
use App\Models\TerlambatKerja;
use Illuminate\Support\Carbon;

class TerlambatRepo extends BaseRepository
{

    public $model;
    public function __construct(TerlambatKerja $model)
    {
        $this->model = $model;
    }



}
