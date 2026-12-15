<?php
class PainelController
{
    public function index(): void
    {
        $usuario = AuthMiddleware::usuarioLogado();

        
        $projetos = Projeto::visiveisPara($usuario);
        $totais   = ProjetoService::totais($projetos);

        
        $equipe  = in_array($usuario['tipo'], ['administrador', 'funcionario'], true);
        $atencao = $equipe ? ProjetoService::precisamAtencao($projetos) : [];

        $permissoes = [
            'administrador' => ['Criar projetos', 'Editar projetos e alterar status', 'Registrar funcionários', 'Ver dashboard geral'],
            'funcionario'   => ['Editar projetos em que trabalha', 'Alterar status dos seus projetos', 'Ver dashboard geral'],
            'cliente'       => ['Ver seus projetos', 'Ver status e datas de início e fim'],
            'patrocinador'  => ['Ver projetos dos quais participa', 'Ver status e prazos'],
        ];
        $lista = $permissoes[$usuario['tipo']] ?? [];

        require __DIR__ . '/../views/painel.php';
    }
}
