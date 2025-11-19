<?php
require_once __DIR__ . "/../models/Empleado.php";
require_once __DIR__ . "/../models/Turno.php";

// Arrays simulando base de datos
$empleados = [];
$turnos = [];

// Crear empleados
function agregarEmpleado($id, $nombre, $cargo) {
    global $empleados;
    $e = new Empleado();
    $e->id = $id;
    $e->nombre = $nombre;
    $e->cargo = $cargo;
    $empleados[] = $e;
}

// Asignar turno
function asignarTurno($idEmpleado, $inicio, $fin) {
    global $turnos;
    $t = new Turno();
    $t->id = count($turnos) + 1;
    $t->idEmpleado = $idEmpleado;
    $t->fecha_inicio = $inicio;
    $t->fecha_fin = $fin;
    $turnos[] = $t;
}

// Listar todos con turnos
function listarEmpleadosConTurnos() {
    global $empleados, $turnos;
    include __DIR__ . "/../views/lista_empleados.php";
}

// Buscar empleado por ID
function buscarEmpleado($id) {
    global $empleados, $turnos;
    $empleado = null;
    foreach($empleados as $e){
        if($e->id == $id){
            $empleado = $e;
            break;
        }
    }
    include __DIR__ . "/../views/empleado_detalle.php";
}
?>
