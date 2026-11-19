<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\District;
use App\Models\Subdivision;
use App\Services\MasterService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class MasterController extends Controller
{
    protected MasterService $masterService;

    public function __construct(MasterService $masterService)
    {
        $this->masterService = $masterService;
    }

    // -----------------

    public function applicationStatus()
    {
        $data = $this->masterService->getApplicationStatus();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function religions()
    {
        $data = $this->masterService->getReligions();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function relationships()
    {
        $data = $this->masterService->getRelationships();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function genders()
    {
        $data = $this->masterService->getGenders();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function categories()
    {
        $data = $this->masterService->getCategories();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function boards()
    {
        $data = $this->masterService->getBoards();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function classMasters()
    {
        $data = $this->masterService->getClassMasters();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function districts()
    {
        $data = District::orderBy('dist_name')
            ->get();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function subDivisions(String $district)
    {
        $data = Subdivision::where('dist_id_fk', $district)
            ->all();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function blocks()
    {
        $data = Block::where('dist_id_fk', request()->district)
            ->get();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }
}
