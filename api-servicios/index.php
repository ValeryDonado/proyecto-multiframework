<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

// Entrega los archivos estáticos de la carpeta /vista (css, js, img)
if (PHP_SAPI === 'cli-server') {
    $ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (str_starts_with($ruta, '/vista/') && is_file(__DIR__.$ruta)) {
        return false;
    }
}

require __DIR__ . '/vendor/autoload.php';
require 'conexion.php';

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

$app->get('/api/prueba', function (Request $request, Response $response) {
    $response->getBody()->write(json_encode(['mensaje' => 'La API funciona']));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/api/productos', function (Request $request, Response $response) {
    $pdo = conectar();

    $sql = 'SELECT p.id, p.nombre, p.precio, p.stock, p.ruta_imagen, c.nombre AS categoria
            FROM productos p
            INNER JOIN categorias c ON c.id = p.id_categoria
            ORDER BY p.nombre';

    $productos = $pdo->query($sql)->fetchAll();

    $response->getBody()->write(json_encode($productos, JSON_UNESCAPED_UNICODE));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->post('/api/productos/descontar', function (Request $request, Response $response) {
    $datos = $request->getParsedBody();
    $id = (int) ($datos['id'] ?? 0);
    $cantidad = (int) ($datos['cantidad'] ?? 1);

    $respuesta = $response->withHeader('Content-Type', 'application/json');

    if ($id <= 0 || $cantidad <= 0) {
        $respuesta->getBody()->write(json_encode(['error' => 'Datos inválidos']));
        return $respuesta->withStatus(400);
    }

    $pdo = conectar();

    $actualizar = $pdo->prepare(
        'UPDATE productos SET stock = stock - :cantidad, updated_at = NOW()
        WHERE id = :id AND stock >= :minimo'
    );
    $actualizar->execute(['cantidad' => $cantidad, 'id' => $id, 'minimo' => $cantidad]);

    $consulta = $pdo->prepare('SELECT stock FROM productos WHERE id = :id');
    $consulta->execute(['id' => $id]);
    $fila = $consulta->fetch();

    if (!$fila) {
        $respuesta->getBody()->write(json_encode(['error' => 'Producto no encontrado']));
        return $respuesta->withStatus(404);
    }

    if ($actualizar->rowCount() === 0) {
        $respuesta->getBody()->write(json_encode(['error' => 'Stock insuficiente', 'stock' => (int) $fila['stock']]));
        return $respuesta->withStatus(409);
    }

    $respuesta->getBody()->write(json_encode(['mensaje' => 'Compra simulada', 'id' => $id, 'stock' => (int) $fila['stock']]));
    return $respuesta;
});

$app->get('/tienda', function (Request $request, Response $response) {
    $response->getBody()->write(file_get_contents('vista/tienda.html'));
    return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
});

$app->post('/api/productos/descontar-varios', function (Request $request, Response $response) {
    $datos = $request->getParsedBody();
    $items = $datos['items'] ?? [];

    $respuesta = $response->withHeader('Content-Type', 'application/json');

    if (!is_array($items) || count($items) === 0) {
        $respuesta->getBody()->write(json_encode(['error' => 'El carrito está vacío'], JSON_UNESCAPED_UNICODE));
        return $respuesta->withStatus(400);
    }

    // Junta las cantidades si un mismo producto viene repetido
    $agrupados = [];
    foreach ($items as $item) {
        $id = (int) ($item['id'] ?? 0);
        $cantidad = (int) ($item['cantidad'] ?? 0);

        if ($id <= 0 || $cantidad <= 0) {
            $respuesta->getBody()->write(json_encode(['error' => 'Datos inválidos'], JSON_UNESCAPED_UNICODE));
            return $respuesta->withStatus(400);
        }
        $agrupados[$id] = ($agrupados[$id] ?? 0) + $cantidad;
    }

    $pdo = conectar();

    try {
        $pdo->beginTransaction();

        $buscar = $pdo->prepare('SELECT id, nombre, stock FROM productos WHERE id = :id FOR UPDATE');
        $descontar = $pdo->prepare('UPDATE productos SET stock = stock - :cantidad, updated_at = NOW() WHERE id = :id');

        foreach ($agrupados as $id => $cantidad) {
            $buscar->execute(['id' => $id]);
            $producto = $buscar->fetch();

            if (!$producto) {
                throw new RuntimeException('Un producto del carrito ya no existe', 404);
            }
            if ($producto['stock'] < $cantidad) {
                throw new RuntimeException('Stock insuficiente de ' . $producto['nombre'] . ': quedan ' . $producto['stock'], 409);
            }

            $descontar->execute(['cantidad' => $cantidad, 'id' => $id]);
        }

        $pdo->commit();
    } catch (RuntimeException $e) {
        $pdo->rollBack();
        $respuesta->getBody()->write(json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE));
        return $respuesta->withStatus($e->getCode());
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    $respuesta->getBody()->write(json_encode(['mensaje' => 'Compra simulada'], JSON_UNESCAPED_UNICODE));
    return $respuesta;
});

$app->run();