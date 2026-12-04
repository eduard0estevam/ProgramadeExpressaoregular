<?php

$padrao = '/^[A-Z]{3}-\d{4}$/';

$lista_testes = [
    // Corretos
    ["valor" => "ABC-1234", "descricao" => "Nenhum (Válido)"],
    ["valor" => "XYZ-9876", "descricao" => "Nenhum (Válido)"],
    ["valor" => "PRO-2026", "descricao" => "Nenhum (Válido)"],
    ["valor" => "TST-0001", "descricao" => "Nenhum (Válido)"],
    // Incorretos
    ["valor" => "AB-1234",   "descricao" => "Falta 1 letra maiúscula"],
    ["valor" => "ABCD-1234", "descricao" => "Excesso de letras (4 em vez de 3)"],
    ["valor" => "ABC-123",   "descricao" => "Falta 1 dígito numérico"],
    ["valor" => "abc-1234",   "descricao" => "Uso de letras minúsculas"]
];


$resultados_processados = [];

foreach ($lista_testes as $teste) {
    $string_analisada = $teste["valor"];
    $motivo_erro = $teste["descricao"];

    $resultado_match = preg_match($padrao, $string_analisada);
    $status_aprovado = ($resultado_match === 1);

    $resultados_processados[] = [
        "valor" => $string_analisada,
        "descricao" => $motivo_erro,
        "retorno_pcre" => $resultado_match,
        "aprovado" => $status_aprovado
    ];
}

$teste_manual_valor = "";
$teste_manual_resultado = null;
if (isset($_POST['entrada_usuario']) && trim($_POST['entrada_usuario']) !== '') {
    $teste_manual_valor = trim($_POST['entrada_usuario']);
    $teste_manual_resultado = preg_match($padrao, $teste_manual_valor);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validador Regex PHP & HTML Interativo</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #0f172a; color: #f8fafc; padding: 30px; display: flex; justify-content: center; }
        .container { display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px; width: 100%; max-width: 950px; }
        @media (max-width: 768px) { .container { grid-template-columns: 1fr; } }
        
        .card { background: #1e293b; padding: 22px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05); }
        h2 { color: #38bdf8; margin-bottom: 8px; font-size: 1.2rem; }
        .subtitle { font-size: 0.85rem; color: #94a3b8; margin-bottom: 18px; }
        code { background: #0f172a; padding: 3px 8px; border-radius: 4px; color: #38bdf8; font-family: monospace; }

        /* Itens da lista clicáveis */
        .item { display: flex; justify-content: space-between; padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 8px; align-items: center; cursor: pointer; transition: all 0.2s; background: rgba(255,255,255,0.01); }
        .item:hover { background: #26354a; transform: translateX(4px); }
        .item.active { background: #0369a1; border-color: #38bdf8; }
        
        .val { font-family: monospace; font-size: 1.1rem; color: #fbbf24; font-weight: bold; }
        .ok { color: #34d399; font-weight: bold; font-size: 0.85rem; background: rgba(52, 211, 153, 0.15); padding: 4px 8px; border-radius: 4px; }
        .fail { color: #f87171; font-weight: bold; font-size: 0.85rem; background: rgba(248, 113, 113, 0.15); padding: 4px 8px; border-radius: 4px; }
        .desc { font-size: 0.8rem; color: #cbd5e1; margin-top: 3px; }

        /* Painel de Inspeção Interativa */
        .inspector-box { background: #0b0f19; border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 18px; min-height: 200px; display: flex; flex-direction: column; justify-content: space-between; }
        .inspector-label { font-size: 0.75rem; text-transform: uppercase; color: #64748b; letter-spacing: 1px; margin-bottom: 8px; }
        .inspector-code { font-family: monospace; background: #1e293b; padding: 10px; border-radius: 6px; font-size: 0.9rem; color: #e2e8f0; margin: 10px 0; border-left: 3px solid #38bdf8; }
        .inspector-status { padding: 10px; border-radius: 6px; font-weight: bold; text-align: center; margin-top: 10px; }

        /* Formulário de teste live via PHP */
        .form-box { margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.08); }
        .input-group { display: flex; gap: 8px; margin-top: 10px; }
        input[type="text"] { flex: 1; padding: 10px; border-radius: 6px; border: 1px solid #334155; background: #0f172a; color: #fff; font-family: monospace; font-size: 1rem; }
        button { padding: 10px 16px; border: none; border-radius: 6px; background: #0284c7; color: #fff; font-weight: bold; cursor: pointer; transition: 0.2s; }
        button:hover { background: #0369a1; }
    </style>
</head>
<body>

<div class="container">
    <!-- Coluna 1: Lista dos 8 testes processados pelo PHP -->
    <div class="card">
        <h2>Validação com PCRE (preg_match) em PHP</h2>
        <p class="subtitle">Padrão: <code><?php echo htmlspecialchars($padrao); ?></code> • Clique em um item para inspecionar</p>

        <?php foreach ($resultados_processados as $index => $res): ?>
            <div class="item" 
                 onclick="inspecionarTeste(this)"
                 data-valor="<?php echo htmlspecialchars($res['valor']); ?>"
                 data-descricao="<?php echo htmlspecialchars($res['descricao']); ?>"
                 data-retorno="<?php echo $res['retorno_pcre']; ?>"
                 data-aprovado="<?php echo $res['aprovado'] ? '1' : '0'; ?>">
                <div>
                    <span class="val"><?php echo htmlspecialchars($res['valor']); ?></span>
                    <div class="desc"><?php echo htmlspecialchars($res['descricao']); ?></div>
                </div>
                <div>
                    <?php if ($res['aprovado']): ?>
                        <span class="ok">APROVADO</span>
                    <?php else: ?>
                        <span class="fail">REJEITADO</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Coluna 2: Painel Interativo + Teste Live no PHP -->
    <div class="card">
        <h2>Inspetor de Execução PHP</h2>
        <p class="subtitle">Detalhes da chamada real executada no servidor</p>

        <div class="inspector-box" id="inspectorBox">
            <div>
                <div class="inspector-label">Aguardando seleção</div>
                <p style="color: #94a3b8; font-size: 0.95rem; line-height: 1.5;">
                    Clique em qualquer um dos 8 testes ao lado para inspecionar exatamente como a função <code>preg_match()</code> do PHP avaliou a string.
                </p>
            </div>
        </div>

        <!-- Formulário que envia para o próprio PHP testar com preg_match -->
        <div class="form-box">
            <h3 style="font-size: 1rem; color: #e2e8f0;">Testar outro valor no PHP</h3>
            <p style="font-size: 0.8rem; color: #94a3b8; margin-top: 4px;">Envia via POST para o servidor rodar <code>preg_match()</code>:</p>
            <form method="POST" class="input-group">
                <input type="text" name="entrada_usuario" placeholder="Ex: ABC-1234" value="<?php echo htmlspecialchars($teste_manual_valor); ?>" required>
                <button type="submit">Validar</button>
            </form>

            <?php if ($teste_manual_resultado !== null): ?>
                <div class="inspector-status <?php echo ($teste_manual_resultado === 1) ? 'ok' : 'fail'; ?>" style="margin-top: 12px;">
                    <?php if ($teste_manual_resultado === 1): ?>
                        ✓ PHP preg_match retornou 1 (VÁLIDO)
                    <?php else: ?>
                        ✕ PHP preg_match retornou 0 (INVÁLIDO)
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function inspecionarTeste(elemento) {
        // Remove destaque dos outros itens e ativa o clicado
        document.querySelectorAll('.item').forEach(el => el.classList.remove('active'));
        elemento.classList.add('active');

        // Lê os atributos gerados pelo PHP diretamente do HTML (sem risco de erro de JSON)
        const valor = elemento.getAttribute('data-valor');
        const descricao = elemento.getAttribute('data-descricao');
        const retorno = elemento.getAttribute('data-retorno');
        const aprovado = elemento.getAttribute('data-aprovado') === '1';

        const box = document.getElementById('inspectorBox');
        
        const statusHtml = aprovado 
            ? `<div class="inspector-status ok">✓ APROVADO (preg_match retornou ${retorno})</div>`
            : `<div class="inspector-status fail">✕ REJEITADO (preg_match retornou ${retorno})</div>`;

        box.innerHTML = `
            <div>
                <div class="inspector-label">Chamada executada no servidor</div>
                <div class="inspector-code">preg_match('/^[A-Z]{3}-\\d{4}$/', '${valor}')</div>
                <p style="font-size: 0.9rem; color: #cbd5e1; margin-top: 10px;">
                    <strong>Análise:</strong> ${descricao}
                </p>
            </div>
            ${statusHtml}
        `;
    }
</script>

</body>
</html>