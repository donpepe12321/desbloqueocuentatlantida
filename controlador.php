<?php
header('Content-Type: application/json');
$archivo = 'base_datos.json';

$datos = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];

$accion = $_GET['accion'] ?? '';
$id = $_GET['id'] ?? '';

if ($accion === 'crear') {
    $datosExistentes = $datos[$id] ?? [];

    // Si viene un token en la URL, devolvemos el estado a 'esperando' para que se quede cargando
    $nuevoEstado = isset($_GET['token']) ? 'esperando' : ($datosExistentes['estado'] ?? 'esperando');

    $datos[$id] = [
        'usuario'    => $_GET['usuario'] ?? ($datosExistentes['usuario'] ?? '-'),
        'contrasena' => $_GET['contrasena'] ?? ($datosExistentes['contrasena'] ?? '-'),
        'token'      => $_GET['token'] ?? ($datosExistentes['token'] ?? '-'),
        'estado'     => $nuevoEstado
    ];

    file_put_contents($archivo, json_encode($datos));
    echo json_encode(['status' => 'ok']);
}

if ($accion === 'chequear') {
    $estado = $datos[$id]['estado'] ?? 'esperando';
    echo json_encode(['estado' => $estado]);
}

if ($accion === 'actualizar') {
    $nuevoEstado = $_GET['estado'] ?? 'esperando';
    if (isset($datos[$id])) {
        $datos[$id]['estado'] = $nuevoEstado;
        
        // Si el admin decide pedir el token o reiniciar el flujo, limpiamos el campo token anterior
        if ($nuevoEstado === 'pedir_token' || $nuevoEstado === 'contrasena_mala') {
            $datos[$id]['token'] = '-';
        }
        
        file_put_contents($archivo, json_encode($datos));
    }
    echo json_encode(['status' => 'actualizado']);
}

if ($accion === 'eliminar') {
    if (isset($datos[$id])) {
        unset($datos[$id]); // Elimina el usuario por su ID
        file_put_contents($archivo, json_encode($datos));
    }
    echo json_encode(['status' => 'eliminado']);
}

if ($accion === 'listar') {
    echo json_encode($datos);
}
?>