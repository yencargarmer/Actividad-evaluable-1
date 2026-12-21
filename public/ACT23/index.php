<?php
require_once 'autoload.php';

$plantilla = [
    new Desarrollador("Ana", 1800.0, "12345678A", "PHP", 350.0),
    new Desarrollador("Luis", 1950.0, "23456789B", "JavaScript", 450.0),
    new Comercial("Marta", 1400.0, "34567890C", 15000.0, 4.0),
    new Comercial("Diego", 1350.0, "45678901D", 9000.0, 6.5),
];
$totalNominas = 0.0;
$numDev = 0;
$sumDev = 0.0;
$numCom = 0;
$sumCom = 0.0;
foreach ($plantilla as $empleado) {
    $salario = $empleado->calcularSalario();
    $totalNominas += $salario;

    if ($empleado instanceof Desarrollador) {
        $puesto = 'Desarrollador';
        $numDev++;
        $sumDev += $salario;
    } elseif ($empleado instanceof Comercial) {
        $puesto = 'Comercial';
        $numCom++;
        $sumCom += $salario;
    } else {
        $puesto = 'Empleado';
    }

    echo "{$empleado->getNombre()} | {$puesto} | {$salario} €\n <br>";
}

$mediaDev = $numDev > 0 ? $sumDev / $numDev : 0.0;
$mediaCom = $numCom > 0 ? $sumCom / $numCom : 0.0;

echo "\nCoste total: {$totalNominas} €\n <br>";
echo "Media desarrolladores ({$numDev}): {$mediaDev} €\n <br>";
echo "Media comerciales ({$numCom}): {$mediaCom} €\n <br>";
