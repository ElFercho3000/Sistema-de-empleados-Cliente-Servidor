<h2>Lista de Empleados con Turnos</h2>
<?php foreach($empleados as $e): ?>
    <p>Empleado: <?= $e->nombre ?>, Cargo: <?= $e->cargo ?></p>
    <?php foreach($turnos as $t): ?>
        <?php if($t->idEmpleado == $e->id): ?>
            <p style="margin-left:20px;">Turno: <?= $t->fecha_inicio ?> a <?= $t->fecha_fin ?></p>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endforeach; ?>
