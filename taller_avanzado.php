<?php

$usuarios = [
    ['nombre' => 'Ana', 'edad' => 25, 'activo' => true],
    ['nombre' => 'Juan', 'edad' => 17, 'activo' => true],
    ['nombre' => 'Pedro', 'edad' => 35, 'activo' => false],
    ['nombre' => 'Sofía', 'edad' => 22, 'activo' => true]
];

echo calcularDescuento(100, "electronica");
echo "<br>";
echo fizzBuzz(15);
echo "<br>";
echo validarContraseña("Password123");
echo "<br>";
echo encontrarMaximo([3, 5, 7, 2, 8, 1, 2, 4, 8, 5, 2, 12, 3, 1]);
echo "<br>";
filtrarUsuarios($usuarios, true);

function calcularDescuento($precio, $categoria) {
    if ($categoria == "electronica") {
        $precio = $precio * 0.85;
    } elseif ($categoria == "ropa") {
        $precio = $precio * 0.9;
    } elseif ($categoria == "alimentacion") {
        $precio = $precio * 0.95;
    }
    return $precio;
}
function fizzBuzz($numero) {
    if ($numero % 3 == 0 && $numero % 5 == 0) {
        return "FizzBuzz";
    } elseif ($numero % 3 == 0) {
        return "Fizz";
    } elseif ($numero % 5 == 0) {
        return "Buzz";
    }
    return $numero;
}

function validarContraseña($pass) {
    if (strlen($pass) > 8 && preg_match('/[A-Z]/', $pass) && preg_match('/[0-9]/', $pass)) {
        return "FUERTE";
    } elseif (strlen($pass) > 8 && preg_match('/[A-Z]/', $pass) || preg_match('/[0-9]/', $pass)) {
        return "MEDIA";
    } elseif (strlen($pass) <= 8) {
        return "DEBIL";
    }
    return "INVÁLIDA";
}

function encontrarMaximo($array) {
    $max = 0;
    foreach ($array as $num) {
        if ($num > $max) {
            $max = $num;
        }
    }
    return $max;
}

function filtrarUsuarios($usuarios, $criterio) {
    $encontrados = [];
    if (is_bool($criterio)) {
        foreach ($usuarios as $user) {
            if ($user['activo'] === $criterio) {
                array_push($encontrados, $user);
            }
        }
    }
    if (is_numeric($criterio)) {
        foreach ($usuarios as $user) {
            if ($user['edad'] == $criterio) {
                array_push($encontrados, $user);
            }
        }
    }
    if (is_string($criterio)) {
        foreach ($usuarios as $user) {
            if ($user['nombre'] == $criterio) {
                array_push($encontrados, $user);
            }
        }
    }

    foreach ($encontrados as $persona) {
        echo $persona['nombre'] . " -- " . $persona['edad'] . " -- " . ($persona['activo'] ? "true":"false") . "<br>";
    }

    
    return $encontrados;
}

?>