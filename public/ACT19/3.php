<?php
$usuario= ['nombre' => 'Santos',
'rol' => 'Ser tonto',
'actividad' => 'Nada'
];
echo "hola Carlos esto son los inutildatos de santos: <br>";
foreach($usuario as $clave => $valor){
        
      echo"$clave: $valor <br>";
}