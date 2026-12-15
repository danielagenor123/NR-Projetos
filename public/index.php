<?php
// Toda requisição entra por aqui.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/../config/database.php';

require __DIR__ . '/../models/area.php';
require __DIR__ . '/../models/usuario.php';
require __DIR__ . '/../models/projeto.php';
require __DIR__ . '/../models/participante.php';

require __DIR__ . '/../middleware/authmiddleware.php';
require __DIR__ . '/../middleware/permissionmiddleware.php';

require __DIR__ . '/../services/projetoservice.php';

require __DIR__ . '/../controllers/areacontroller.php';
require __DIR__ . '/../controllers/authcontroller.php';
require __DIR__ . '/../controllers/painelcontroller.php';
require __DIR__ . '/../controllers/projetocontroller.php';
require __DIR__ . '/../controllers/usuariocontroller.php';

require __DIR__ . '/../router/web.php';
