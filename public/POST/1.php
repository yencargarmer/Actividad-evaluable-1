<!DOCTYPE html>
<html>
<head>
    <title>Ejemplo Post</title>
</head>
<body>
    <h1>Ejemplo post</h1>

    <form method="POST" action="">
        <label for="nom_user">Introduce un número:</label>
        <input type="text" id="nom_user" name="nombre" >
        <input type="submit" value="Submit">
    </form>
</body>
</html>
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST ['nombre'])){
            echo "Hola " . $_POST['nombre'] . "¿como estas?<br>";
        }else{
            "No esta aun definida la edad"
        }
    
    }
