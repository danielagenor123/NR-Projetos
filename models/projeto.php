<?php
class Projeto
{
    // "atrasado" não é guardado: é calculado pela data.
    private const STATUS_EXIBIDO =
        "CASE WHEN p.data_fim < CURDATE() AND p.status <> 'concluido' THEN 'atrasado' ELSE p.status END";

    private const SELECT_BASE =
        'SELECT p.*, c.nome AS cliente_nome, r.nome AS responsavel_nome, '
        . self::STATUS_EXIBIDO . ' AS status_exibido
         FROM projetos p
         JOIN usuarios c ON c.usuario_id = p.cliente_id
         JOIN usuarios r ON r.usuario_id = p.responsavel_id';

    public static function buscar(int $id): ?array
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare(self::SELECT_BASE . ' WHERE p.projeto_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    
    public static function visiveisPara(array $usuario, ?int $areaId = null): array
    {
        $where  = [];
        $params = [];

        if ($usuario['tipo'] === 'cliente') {
            $where[]  = 'p.cliente_id = ?';
            $params[] = $usuario['usuario_id'];
        } elseif ($usuario['tipo'] === 'patrocinador') {
            $where[]  = 'EXISTS (SELECT 1 FROM participantes pa WHERE pa.projeto_id = p.projeto_id AND pa.usuario_id = ?)';
            $params[] = $usuario['usuario_id'];
        }

        if ($areaId !== null) {
            $where[]  = 'EXISTS (SELECT 1 FROM projetos_areas pr WHERE pr.projeto_id = p.projeto_id AND pr.area_id = ?)';
            $params[] = $areaId;
        }

        $sql = self::SELECT_BASE;
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY p.data_fim ASC';

        $stmt = conectar()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function areasDoProjeto(int $projetoId): array
    {
        $pdo  = conectar();
        $stmt = $pdo->prepare(
            'SELECT a.area_id, a.nome FROM areas a
             JOIN projetos_areas pr ON pr.area_id = a.area_id
             WHERE pr.projeto_id = ? ORDER BY a.nome'
        );
        $stmt->execute([$projetoId]);
        return $stmt->fetchAll();
    }

    public static function criar(array $d, array $areas): int
    {
        $pdo = conectar();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO projetos (nome, descricao, responsavel_id, cliente_id, orcamento, data_inicio, data_fim, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $d['nome'], $d['descricao'], $d['responsavel_id'], $d['cliente_id'],
                $d['orcamento'], $d['data_inicio'], $d['data_fim'], $d['status'],
            ]);
            $id = (int) $pdo->lastInsertId();
            self::salvarAreas($pdo, $id, $areas);
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function atualizar(int $id, array $d, array $areas): void
    {
        $pdo = conectar();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'UPDATE projetos
                 SET nome = ?, descricao = ?, responsavel_id = ?, cliente_id = ?, orcamento = ?, data_inicio = ?, data_fim = ?
                 WHERE projeto_id = ?'
            );
            $stmt->execute([
                $d['nome'], $d['descricao'], $d['responsavel_id'], $d['cliente_id'],
                $d['orcamento'], $d['data_inicio'], $d['data_fim'], $id,
            ]);
            $pdo->prepare('DELETE FROM projetos_areas WHERE projeto_id = ?')->execute([$id]);
            self::salvarAreas($pdo, $id, $areas);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function atualizarStatus(int $id, string $status): void
    {
        $stmt = conectar()->prepare('UPDATE projetos SET status = ? WHERE projeto_id = ?');
        $stmt->execute([$status, $id]);
    }

    public static function excluir(int $id): void
    {
        $stmt = conectar()->prepare('DELETE FROM projetos WHERE projeto_id = ?');
        $stmt->execute([$id]);
    }

    private static function salvarAreas(PDO $pdo, int $projetoId, array $areas): void
    {
        $stmt = $pdo->prepare('INSERT INTO projetos_areas (projeto_id, area_id) VALUES (?, ?)');
        foreach ($areas as $areaId) {
            $stmt->execute([$projetoId, $areaId]);
        }
    }
}
