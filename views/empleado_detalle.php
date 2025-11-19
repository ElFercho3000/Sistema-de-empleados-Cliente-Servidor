<h2>Detalle del Empleado</h2>
<p>Empleado: <?= $empleado->nombre ?>, Cargo: <?= $empleado->cargo ?></p>
<?php foreach($turnos as $t): ?>
    <?php if($t->idEmpleado == $empleado->id): ?>
        <p>Turno: <?= $t->fecha_inicio ?> a <?= $t->fecha_fin ?></p>
    <?php endif; ?>
<?php endforeach; ?>
