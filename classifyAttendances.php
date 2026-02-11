<?php

function classifyAttendances($concepts, $attendanceIn, $attendanceOut) {
    list($he, $me) = explode(':', $attendanceIn);
    list($hs, $ms) = explode(':', $attendanceOut);
    $entrada = $he * 60 + $me;
    $salida  = $hs * 60 + $ms;
    
    $hasta2359 = 23 * 60 + 59;

    $horas = [];
    foreach ($concepts as $concepto) {
        $id = $concepto['id'];
        $horas[$id] = 0;

        list($hi, $mi) = explode(':', $concepto['start']);
        list($hf, $mf) = explode(':', $concepto['end']);
        $inicio = $hi * 60 + $mi;
        $fin    = $hf * 60 + $mf;

        if ($fin < $inicio) {
            $tramos = [[$inicio, $hasta2359], [0, $fin]];
        } else {
            $tramos = [[$inicio, $fin]];
        }

        if ($salida < $entrada) {
            $turno = [[$entrada, $hasta2359], [0, $salida]];
        } else {
            $turno = [[$entrada, $salida]];
        }

        foreach ($tramos as $tramo) {
            foreach ($turno as $t) {
                $desde = max($t[0], $tramo[0]);
                $hasta = min($t[1], $tramo[1]);
                if ($desde <= $hasta) {
                    $horas[$id] += ($hasta - $desde + 1);
                }
            }
        }
    }

    $resultado = [];
    foreach (['HO', 'HED', 'HEN'] as $id) {
        if ($horas[$id] > 0) {
            $resultado[$id] = round($horas[$id] / 60, 1);
        }
    }
    return json_encode($resultado);
}

$concepts = [
    ['id' => 'HO',  'start' => '08:00', 'end' => '17:59'],
    ['id' => 'HED', 'start' => '18:00', 'end' => '20:59'],
    ['id' => 'HEN', 'start' => '21:00', 'end' => '05:59'],
];
echo classifyAttendances($concepts, '08:00', '11:30') . "\n";
echo classifyAttendances($concepts, '14:00', '21:30') . "\n";
