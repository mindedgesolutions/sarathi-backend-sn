<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Models\SaMaster;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class MasterController extends BaseController
{
    public function index()
    {
        $data = DB::table('sa_masters as s')
            ->leftJoin('sa_masters as p', 's.parent_id', '=', 'p.id')
            ->select('s.*', 'p.name as parent_name')
            ->orderByRaw('COALESCE(p.name, s.name) ASC')
            ->orderByRaw('COALESCE(p.id, s.id) ASC')
            ->orderByRaw('CASE WHEN p.id IS NULL THEN 0 ELSE 1 END ASC')
            ->orderBy('s.name', 'asc')
            ->orderBy('s.id', 'asc')
            ->paginate(10);

        return $this->paginatedResponse($data);
    }

    // ----------------

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'parent' => Rule::requiredIf($request->isParent === 'no'),
            'name' => 'required|min:2|max:250'
        ], [
            'parent.required' => 'Parent is required',
            'name.required' => 'Name is required',
            'name.min' => 'Name cannot be less than 2 characters',
            'name.max' => 'Name cannot be more than 250 characters',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        SaMaster::create([
            'is_parent' => $request->isParent === 'no' ? false : true,
            'name' => trim($request->name),
            'slug' => Str::slug($request->name),
            'parent_id' => $request->isParent === 'no' ? $request->parent : null,
            'board_name' => $request->boardName ?? null,
            'board_code' => $request->boardCode ?? null
        ]);
        return $this->successResponse(Response::HTTP_CREATED);
    }

    // ----------------

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'parent' => Rule::requiredIf($request->isParent === 'no'),
            'name' => 'required|min:2|max:250'
        ], [
            'parent.required' => 'Parent is required',
            'name.required' => 'Name is required',
            'name.min' => 'Name cannot be less than 2 characters',
            'name.max' => 'Name cannot be more than 250 characters',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        SaMaster::whereId($id)->update([
            'is_parent' => $request->isParent === 'no' ? false : true,
            'name' => trim($request->name),
            'slug' => Str::slug($request->name),
            'parent_id' => $request->isParent === 'no' ? $request->parent : null,
            'board_name' => $request->boardName ?? null,
            'board_code' => $request->boardCode ?? null
        ]);
        return $this->successResponse(Response::HTTP_OK);
    }

    // ----------------

    public function toggle(Request $request, string $id)
    {
        SaMaster::whereId($id)->update(['active' => $request->checked]);
        return $this->successResponse(Response::HTTP_OK);
    }

    // ----------------

    public function parents()
    {
        $data = SaMaster::where('is_parent', true)
            ->orderBy('name')
            ->get();
        return response()->json(['data' => $data], Response::HTTP_OK);
    }
}
