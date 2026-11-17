<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApplicationStatus;
use App\Models\Block;
use App\Models\Board;
use App\Models\Category;
use App\Models\ClassMaster;
use App\Models\District;
use App\Models\Gender;
use App\Models\Relationship;
use App\Models\Religion;
use App\Models\Subdivision;
use Illuminate\Http\Response;

class MasterController extends Controller
{
    public function applicationStatus()
    {
        $data = ApplicationStatus::all();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function religions()
    {
        $data = Religion::all();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function relationships()
    {
        $data = Relationship::all();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function genders()
    {
        $data = Gender::all();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function categories()
    {
        $data = Category::all();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function boards()
    {
        $data = Board::where('active_status', true)
            ->orderBy('brief_description')
            ->get();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    // -----------------

    public function classMasters()
    {
        $data = ClassMaster::all();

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
