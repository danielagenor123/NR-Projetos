<?php
class AreaController
{
    public function listar(): void
    {
        $areas = Area::todas();
        require __DIR__ . '/../views/areas.php';
    }

    
    public function ver(): void
    {
        $area = Area::buscar((int) ($_GET['id'] ?? 0));
        if ($area === null) {
            http_response_code(404);
            exit('404 - Área não encontrada');
        }

        $projetos = Projeto::visiveisPara(AuthMiddleware::usuarioLogado(), (int) $area['area_id']);
        require __DIR__ . '/../views/area.php';
    }
}
