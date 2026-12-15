<?php if (!$projetos): ?>
    <p class="vazio">Nenhum projeto encontrado.</p>
<?php else: ?>
    <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Projeto</th>
                    <th>Cliente</th>
                    <th>Responsável</th>
                    <th>Início</th>
                    <th>Prazo final</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projetos as $p): ?>
                    <?php $rel = ProjetoService::prazo($p['data_fim'], $p['status']); ?>
                    <tr class="st-<?= htmlspecialchars($p['status_exibido']) ?>">
                        <td><a href="/projetos/ver?id=<?= (int) $p['projeto_id'] ?>"><?= htmlspecialchars($p['nome']) ?></a></td>
                        <td><?= htmlspecialchars($p['cliente_nome']) ?></td>
                        <td><?= htmlspecialchars($p['responsavel_nome']) ?></td>
                        <td class="col-data"><?= ProjetoService::data($p['data_inicio']) ?></td>
                        <td class="col-data">
                            <?= ProjetoService::data($p['data_fim']) ?>
                            <?php if ($rel !== ''): ?><span class="prazo-rel"><?= htmlspecialchars($rel) ?></span><?php endif; ?>
                        </td>
                        <td>
                            <span class="selo selo-<?= htmlspecialchars($p['status_exibido']) ?>">
                                <?= htmlspecialchars(ProjetoService::rotuloStatus($p['status_exibido'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
