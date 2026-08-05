<?php

namespace Drupal\employee\Controller;

use Drupal\Core\Controller\ControllerBase;

class EmployeeController extends ControllerBase
{

  public function index()
  {
    return [
      "#theme" => "employee_page",
      "#name" => "Faiyaz",
      "#attached" => [
        "library" => [
          "employee/employee"  // module_name/library_name
        ]
      ]
    ];
  }
}
