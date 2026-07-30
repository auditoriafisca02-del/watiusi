<?php
// public/index.php - login + dashboard
session_start();
require_once __DIR__ . '/../src/db.php';

$pdo = pdo();
$action = $_GET['action'] ?? '';
if ($action === 'logout'){
    session_destroy();
    header('Location: /index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $s = $pdo->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
    $s->execute([$email]);
    $u = $s->fetch(PDO::FETCH_ASSOC);
    if ($u && password_verify($pass, $u['password_hash'])){
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_email'] = $u['email'];
        header('Location: /index.php');
        exit;
    } else {
        $error = 'Credenciales inválidas';
    }
}

if (empty($_SESSION['user_id'])){
    // show login
    ?>
    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>WatiUsi - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">WatiUsi - Iniciar sesión</h4>
              <?php if (!empty($error)): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
              <form method="post">
                <div class="mb-3">
                  <label>Email</label>
                  <input name="email" class="form-control" required />
                </div>
                <div class="mb-3">
                  <label>Contraseña</label>
                  <input name="password" type="password" class="form-control" required />
                </div>
                <button class="btn btn-primary">Entrar</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// Dashboard (simple two-column WhatsApp-like UI)
$user = $pdo->prepare('SELECT * FROM users WHERE id=?');
$user->execute([$_SESSION['user_id']]);
$user = $user->fetch(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>WatiUsi - Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body, html, #app { height: 100%; }
  .left-col { width: 320px; border-right: 1px solid #ddd; }
  .chat { height: calc(100vh - 60px); overflow-y: auto; padding: 15px; background: #f7f7f7; }
  .conversation-list { height: calc(100vh - 120px); overflow-y:auto }
</style>
</head>
<body>
<nav class="navbar navbar-light bg-white border-bottom">
  <div class="container-fluid">
    <span class="navbar-brand">WatiUsi</span>
    <div>
      <span class="me-3"><?php echo htmlspecialchars($user['email']); ?></span>
      <a href="/index.php?action=logout" class="btn btn-outline-secondary btn-sm">Salir</a>
    </div>
  </div>
</nav>
<div class="d-flex">
  <div class="left-col p-3">
    <div class="mb-3">
      <button id="btn-upload" class="btn btn-sm btn-primary">Cargar contactos (CSV)</button>
      <button id="btn-new-campaign" class="btn btn-sm btn-success">Nueva campaña</button>
    </div>
    <div class="mb-3">
      <h6>Contactos</h6>
      <div id="contacts-list" class="list-group conversation-list"></div>
    </div>
  </div>
  <div class="flex-fill p-3">
    <div id="chat-area">
      <div class="chat" id="messages"></div>
      <div class="mt-2 d-flex">
        <input id="message-input" class="form-control me-2" placeholder="Mensaje (solo para pruebas, recuerda usar plantillas fuera de sesión)">
        <button id="send-btn" class="btn btn-primary">Enviar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modals -->
<div class="modal" tabindex="-1" id="uploadModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="uploadForm" enctype="multipart/form-data">
        <div class="modal-header"><h5 class="modal-title">Cargar CSV de contactos</h5></div>
        <div class="modal-body">
          <div class="mb-3">
            <input type="file" name="csv" accept=".csv" class="form-control" required>
            <small class="text-muted">Formato: phone,name,opt_in (1 o 0)</small>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
          <button class="btn btn-primary">Subir</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal" tabindex="-1" id="campaignModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="campaignForm">
        <div class="modal-header"><h5 class="modal-title">Crear campaña</h5></div>
        <div class="modal-body">
          <div class="mb-3"><input name="name" class="form-control" placeholder="Nombre campaña" required></div>
          <div class="mb-3">
            <label>Plantilla (aprobada)</label>
            <select name="template_id" class="form-select" required id="template_select"></select>
          </div>
          <div class="mb-3">
            <label>Seleccionar contactos</label>
            <select name="contacts[]" class="form-select" id="contacts_select" multiple size="6"></select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
          <button class="btn btn-success">Crear y Encolar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/app.js"></script>
</body>
</html>
