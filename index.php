<?php
// Configurazione DB
const DB_HOST = "localhost";
const DB_NAME = "my_bosco";//"5cit_appContatti";
const DB_USER = "bosco";
const DB_PWD  = "";
const DEBUG   = true;

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Connessione PDO
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PWD
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['error' => DEBUG ? $ex->getMessage() : 'Errore di connessione al database']);
    exit;
}

// Helper: converte array in XML
function arrayToXml(array $data, SimpleXMLElement $xml): void {
    foreach ($data as $key => $value) {
        $tag = is_numeric($key) ? 'item' : $key;
        if (is_array($value)) {
            $child = $xml->addChild($tag);
            arrayToXml($value, $child);
        } else {
            $xml->addChild($tag, htmlspecialchars((string)$value));
        }
    }
}

// Helper: risposta JSON o XML in base a ?mode= (0=xml, 1=json, default=json)
function respond(int $code, $data): void {
    $mode = isset($_GET['mode']) ? (int)$_GET['mode'] : 1;
    http_response_code($code);

    if ($mode === 0) {
        header('Content-Type: application/xml; charset=utf-8');
        $xml = new SimpleXMLElement('<response/>');
        arrayToXml((array)$data, $xml);
        echo $xml->asXML();
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    exit;
}

// Helper: legge il body JSON della richiesta
function getBody(): array {
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?? [];
}

// Routing base tramite query string: ?action=...
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'help';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;


// -------------------------------------------------------
// ROUTE: GET ?action=help  →  documentazione HTML
// -------------------------------------------------------
if ($method === 'GET' && $action === 'help') {
    include __DIR__ . '/doc.php';
    exit;
}

// -------------------------------------------------------
// ROUTE: GET ?action=list  →  tutti i contatti
// -------------------------------------------------------
if ($method === 'GET' && $action === 'list') {
    $sql = "SELECT id, nome, cognome, telefono, email
            FROM contatti
            ORDER BY cognome, nome";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
    respond(200, ['data' => $rows, 'count' => count($rows)]);
}

// -------------------------------------------------------
// ROUTE: GET ?action=get&id=N  →  singolo contatto
// -------------------------------------------------------
if ($method === 'GET' && $action === 'get') {
    if (!$id) respond(400, ['error' => 'Parametro id mancante']);

    $stmt = $pdo->prepare("SELECT * FROM contatti WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    if (!$row) respond(404, ['error' => 'Contatto non trovato']);
    respond(200, $row);
}

// -------------------------------------------------------
// ROUTE: GET ?action=search&q=...  →  ricerca per nome/cognome
// -------------------------------------------------------
if ($method === 'GET' && $action === 'search') {
    $q = '%' . trim($_GET['q'] ?? '') . '%';
    $stmt = $pdo->prepare(
        "SELECT id, nome, cognome, telefono, email
         FROM contatti
         WHERE nome LIKE :q OR cognome LIKE :q
         ORDER BY cognome, nome"
    );
    $stmt->execute([':q' => $q]);
    $rows = $stmt->fetchAll();
    respond(200, ['data' => $rows, 'count' => count($rows)]);
}

// -------------------------------------------------------
// ROUTE: POST ?action=create  →  nuovo contatto
// -------------------------------------------------------
if ($method === 'POST' && $action === 'create') {
    $body = getBody();
    $nome    = trim($body['nome']    ?? '');
    $cognome = trim($body['cognome'] ?? '');
    $tel     = trim($body['telefono'] ?? '');
    $email   = trim($body['email']   ?? '');

    if (!$nome || !$cognome) respond(400, ['error' => 'nome e cognome sono obbligatori']);

    $stmt = $pdo->prepare(
        "INSERT INTO contatti (nome, cognome, telefono, email)
         VALUES (:nome, :cognome, :telefono, :email)"
    );
    $stmt->execute([
        ':nome'     => $nome,
        ':cognome'  => $cognome,
        ':telefono' => $tel,
        ':email'    => $email,
    ]);
    respond(201, ['message' => 'Contatto creato', 'id' => (int)$pdo->lastInsertId()]);
}

// -------------------------------------------------------
// ROUTE: PUT ?action=update&id=N  →  modifica contatto
// -------------------------------------------------------
if ($method === 'PUT' && $action === 'update') {
    if (!$id) respond(400, ['error' => 'Parametro id mancante']);

    $body = getBody();
    $fields = [];
    $params = [':id' => $id];

    foreach (['nome', 'cognome', 'telefono', 'email'] as $col) {
        if (isset($body[$col])) {
            $fields[] = "$col = :$col";
            $params[":$col"] = trim($body[$col]);
        }
    }
    if (!$fields) respond(400, ['error' => 'Nessun campo da aggiornare']);

    $stmt = $pdo->prepare("UPDATE contatti SET " . implode(', ', $fields) . " WHERE id = :id");
    $stmt->execute($params);

    if ($stmt->rowCount() === 0) respond(404, ['error' => 'Contatto non trovato o nessuna modifica']);
    respond(200, ['message' => 'Contatto aggiornato']);
}

// -------------------------------------------------------
// ROUTE: DELETE ?action=delete&id=N  →  elimina contatto
// -------------------------------------------------------
if ($method === 'DELETE' && $action === 'delete') {
    if (!$id) respond(400, ['error' => 'Parametro id mancante']);

    $stmt = $pdo->prepare("DELETE FROM contatti WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) respond(404, ['error' => 'Contatto non trovato']);
    respond(200, ['message' => 'Contatto eliminato']);
}

// -------------------------------------------------------
// Fallback: azione non riconosciuta
// -------------------------------------------------------
respond(400, [
    'error'   => 'Azione non valida',
    'actions' => ['list', 'get', 'search', 'create', 'update', 'delete'],
]);
