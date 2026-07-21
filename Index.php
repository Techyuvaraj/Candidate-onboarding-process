
<?php

require_once __DIR__ ."/controllers/EmployeeController.php";
require_once  __DIR__."/controllers/CandidateController.php";
require_once  __DIR__."/routes/Router.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE");

$candidate = new CandidateController();
$employee = new EmployeeController();

$router = new Router();

$method = $_SERVER['REQUEST_METHOD'];

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove index.php from URL
//$path = str_replace("/Index.php", "", $path);

if ($path == "") {
    $path = "/";
}

/* ---------------- Candidate Routes ---------------- */

$router->add("GET", "/candidates", [$candidate, "index"]);
$router->add("GET", "/candidates/{id}", [$candidate, "show"]);
$router->add("POST", "/candidates", [$candidate, "store"]);
$router->add("PUT", "/candidates/{id}", [$candidate, "update"]);
//$router->add("DELETE", "/candidates/{id}", [$candidate, "destroy"]);
$router->add("DELETE","/candidates/{id}",[$candidate,"softDelete"]);

/* ---------------- Employee Routes ---------------- */

$router->add("GET", "/employees", [EmployeeController::class, "getEmployes"]);
$router->add("GET", "/employees/{id}", [EmployeeController::class, "getEmployee"]);
$router->add("POST", "/employees", [EmployeeController::class, "createEmployee"]);
$router->add("PUT", "/employees/{id}", [EmployeeController::class, "updateEmployee"]);
//$router->add("DELETE", "/employees/{id}", [EmployeeController::class, "deleteEmployee"]);
$router->add("DELETE","/employees/{id}",[EmployeeController::class,"softDelete"]);

$router->dispatch($method, $path);