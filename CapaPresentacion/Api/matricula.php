<?php
require_once __DIR__.'/../../CapaNegocio/MatriculaNegocio.php';
session_start();
header("Access-Control-Allow-Origin: http://localhost:5173"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$negocio = new MatriculaNegocio();
$data = json_decode(file_get_contents('php://input'), true);

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if($method==='GET'){
        if(isset($_GET['id'])) echo json_encode($negocio->obtenerPorId($_GET['id']));
        elseif(isset($_GET['estudiante_id'])) echo json_encode($negocio->listarPorEstudiante($_GET['estudiante_id']));
        else echo json_encode($negocio->listar());
    } elseif($method==='POST'){
        $res = $negocio->crear($data['estudiante_id'],$data['curso_id']);
        echo json_encode(['success'=>$res]);
    } elseif($method==='PUT'){
        $res = $negocio->actualizar($data['id'],$data['estudiante_id'],$data['curso_id']);
        echo json_encode(['success'=>$res]);
    } elseif($method==='DELETE'){
        $res = $negocio->eliminar($_GET['id'] ?? null);
        echo json_encode(['success'=>$res]);
    } else throw new Exception("Método no permitido");
} catch(Exception $e){
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
