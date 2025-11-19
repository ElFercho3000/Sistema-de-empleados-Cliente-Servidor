<?php
require_once "controllers/EmpleadoController.php";

// Agregamos empleados array
agregarEmpleado(1, "Juan", "Cocinero");
agregarEmpleado(2, "Ana", "Mesera");
agregarEmpleado(3, "Luis", "Repartidor");

// Asignamos turnos array
asignarTurno(1, "2025-11-20 09:00", "2025-11-20 17:00");
asignarTurno(2, "2025-11-20 10:00", "2025-11-20 18:00");
asignarTurno(3, "2025-11-20 12:00", "2025-11-20 20:00");

// Listamos todos los empleados con turnos
listarEmpleadosConTurnos();

// Buscamos un empleado en particular
echo "<hr>";
buscarEmpleado(2);
?>
