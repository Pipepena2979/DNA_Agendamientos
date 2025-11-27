<?php
// src/api_agendamientos.php
// Punto 3: Consumo de API, guardado en BD y front en MVC con Bootstrap + paginación en SQL.

require_once __DIR__ . '/config.php';

/**
 * Retorna una conexión PDO a MySQL.
 */
function getConnection(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    return new PDO($dsn, DB_USER, DB_PASS, $options);
}

/**
 * Crea la tabla donde se guardará la información de la API si no existe.
 */
function ensureUsersTable(PDO $pdo): void
{
    $sql = "
        CREATE TABLE IF NOT EXISTS users_api (
            id INT PRIMARY KEY,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            city VARCHAR(100) NULL,
            university VARCHAR(150) NULL
        )
        ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $pdo->exec($sql);
}

/**
 * Consume la API externa y guarda/actualiza los usuarios en la base de datos.
 * URL: https://dummyjson.com/users
 */
function fetchAndStoreUsers(PDO $pdo): void
{
    $json = @file_get_contents('https://dummyjson.com/users');
    if ($json === false) {
        return; // En producción iría un log adecuado.
    }

    $data = json_decode($json, true);
    if (!isset($data['users']) || !is_array($data['users'])) {
        return;
    }

    ensureUsersTable($pdo);

    $sql = "
        INSERT INTO users_api (id, first_name, last_name, email, city, university)
        VALUES (:id, :first_name, :last_name, :email, :city, :university)
        ON DUPLICATE KEY UPDATE
            first_name = VALUES(first_name),
            last_name = VALUES(last_name),
            email = VALUES(email),
            city = VALUES(city),
            university = VALUES(university)
    ";
    $stmt = $pdo->prepare($sql);

    foreach ($data['users'] as $user) {
        $stmt->execute([
            ':id'         => $user['id'],
            ':first_name' => $user['firstName'] ?? '',
            ':last_name'  => $user['lastName'] ?? '',
            ':email'      => $user['email'] ?? '',
            ':city'       => $user['address']['city'] ?? null,
            ':university' => $user['university'] ?? null,
        ]);
    }
}

/**
 * Retorna el total de registros que coinciden con el filtro (si aplica).
 */
function countUsers(PDO $pdo, ?string $filter = null): int
{
    if ($filter) {
        $sql = "
            SELECT COUNT(*) as cnt FROM users_api
            WHERE
                first_name LIKE :f
                OR last_name LIKE :f
                OR email LIKE :f
                OR city LIKE :f
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':f' => '%' . $filter . '%']);
        $r = $stmt->fetch();
        return (int) ($r['cnt'] ?? 0);
    } else {
        $sql = "SELECT COUNT(*) as cnt FROM users_api";
        $r = $pdo->query($sql)->fetch();
        return (int) ($r['cnt'] ?? 0);
    }
}

/**
 * Obtiene los usuarios para una página específica usando LIMIT/OFFSET.
 *
 * @param PDO $pdo
 * @param string|null $filter
 * @param int $page  Página actual (1-based)
 * @param int $perPage Registros por página
 * @return array ['users' => array, 'totalPages' => int, 'currentPage' => int]
 */
function getUsersPaginated(PDO $pdo, ?string $filter = null, int $page = 1, int $perPage = 10): array
{
    $page = max(1, $page);
    $perPage = max(1, $perPage);

    $totalItems = countUsers($pdo, $filter);
    $totalPages = (int) max(1, ceil($totalItems / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;

    if ($filter) {
        $sql = "
            SELECT * FROM users_api
            WHERE
                first_name LIKE :f
                OR last_name LIKE :f
                OR email LIKE :f
                OR city LIKE :f
            ORDER BY id ASC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $pdo->prepare($sql);
        // Para tipos integer con PDO necesitamos bindValue con PDO::PARAM_INT
        $stmt->bindValue(':f', '%' . $filter . '%', PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int) $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll();
    } else {
        $sql = "SELECT * FROM users_api ORDER BY id ASC LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', (int) $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll();
    }

    return [
        'users'       => $users,
        'totalPages'  => $totalPages,
        'currentPage' => $page,
    ];
}


// ---------- CONTROLADOR PRINCIPAL ----------
try {
    $pdo = getConnection();

    // 1. Consumir la API y guardar/actualizar los datos.
    fetchAndStoreUsers($pdo);

    // 2. Definir filtro y página ACTUAL SIEMPRE
    $filter = isset($_GET['q']) ? trim($_GET['q']) : null;
    $currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $perPage = 10;

    // 3. Obtener paginación
    $pagination = getUsersPaginated($pdo, $filter, $currentPage, $perPage);

    // 4. Extraer variables para la vista
    $usersPaginated = $pagination['users'];
    $totalPages     = $pagination['totalPages'];
    $currentPage    = $pagination['currentPage'];

    // 5. Cargar vista
    require __DIR__ . '/views/users_list.php';

} catch (PDOException $e) {
    http_response_code(500);
    echo '<h1>Error de conexión a la base de datos</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    exit;
}
