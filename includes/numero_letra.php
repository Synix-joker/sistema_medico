<?php

function unidades($n) {
    $u = [
        "", "uno", "dos", "tres", "cuatro", "cinco", "seis", "siete", "ocho", "nueve",
        "diez", "once", "doce", "trece", "catorce", "quince", "dieciséis", "diecisiete",
        "dieciocho", "diecinueve", "veinte"
    ];
    return $u[$n];
}

function decenas($n) {
    if ($n <= 20) return unidades($n);

    $d = [
        2 => "veinti",
        3 => "treinta",
        4 => "cuarenta",
        5 => "cincuenta",
        6 => "sesenta",
        7 => "setenta",
        8 => "ochenta",
        9 => "noventa"
    ];

    $dec = intdiv($n, 10);
    $uni = $n % 10;

    if ($dec == 2) {
        return $uni == 0 ? "veinte" : $d[$dec] . unidades($uni);
    }

    return $uni == 0 ? $d[$dec] : $d[$dec] . " y " . unidades($uni);
}

function centenas($n) {
    if ($n < 100) return decenas($n);

    $c = [
        1 => "ciento",
        2 => "doscientos",
        3 => "trescientos",
        4 => "cuatrocientos",
        5 => "quinientos",
        6 => "seiscientos",
        7 => "setecientos",
        8 => "ochocientos",
        9 => "novecientos"
    ];

    if ($n == 100) return "cien";

    $cen = intdiv($n, 100);
    $resto = $n % 100;

    return $resto == 0 ? $c[$cen] : $c[$cen] . " " . decenas($resto);
}

function miles($n) {
    if ($n < 1000) return centenas($n);

    $mil = intdiv($n, 1000);
    $resto = $n % 1000;

    $textoMil = $mil == 1 ? "mil" : centenas($mil) . " mil";

    return $resto == 0 ? $textoMil : $textoMil . " " . centenas($resto);
}

function numeroALetras($numero) {
    $partes = explode(".", number_format($numero, 2, ".", ""));
    $entero = (int)$partes[0];
    $decimal = $partes[1];

    if ($entero == 0) {
        $texto = "cero";
    } elseif ($entero < 1000000) {
        $texto = miles($entero);
    } else {
        $texto = "monto demasiado grande";
    }

    return ucfirst($texto) . " pesos " . $decimal . "/100";
}