<?php

namespace App\Services;

use App\Models\ApplicationStatus;
use App\Models\Board;
use App\Models\Category;
use App\Models\ClassMaster;
use App\Models\District;
use App\Models\Gender;
use App\Models\Relationship;
use App\Models\Religion;

class MasterService
{
  public function getApplicationStatus()
  {
    return ApplicationStatus::all();
  }

  // ------------------

  public function getReligions()
  {
    return Religion::all();
  }

  // ------------------

  public function getRelationships()
  {
    return Relationship::all();
  }

  // ------------------

  public function getGenders()
  {
    return Gender::all();
  }

  // ------------------

  public function getCategories()
  {
    return Category::all();
  }

  // ------------------

  public function getBoards()
  {
    return Board::where('active_status', true)
      ->orderBy('brief_description')
      ->get();
  }

  // ------------------

  public function getDistricts()
  {
    return District::all();
  }

  // ------------------

  public function getClassMasters()
  {
    return ClassMaster::all();
  }

  // ------------------

  public function getFormMasterData()
  {
    return [
      'religions' => $this->getReligions(),
      'relationships' => $this->getRelationships(),
      'genders' => $this->getGenders(),
      'categories' => $this->getCategories(),
      'boards' => $this->getBoards(),
      'classMasters' => $this->getClassMasters(),
    ];
  }
}
