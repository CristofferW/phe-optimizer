<?php
/**
 * Normaliza quebras de linha para padrão Windows (\r\n)
 */

function nome_sem_ext(string $nome): string {
    // remove .bat ou .cmd do final, se tiver
    return preg_replace('/\.(bat|cmd)$/i', '', trim($nome));
}

function nl(string $s): string {
    return str_replace(["\r\n", "\r", "\n"], "\r\n", $s);
}

/** Remove acentos (com fallback) */
function deaccent(string $s): string {
    if (class_exists('Normalizer')) {
        $n = \Normalizer::normalize($s, \Normalizer::FORM_D);
        if ($n !== false) {
            $n = preg_replace('/\p{Mn}+/u', '', $n);
            if ($n !== null) return $n;
        }
    }
    $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    if ($t !== false) return $t;
    return $s;
}

/** Faz um filename seguro e bonito a partir do label */
function build_nome_amigavel(string $label, string $ext = 'bat'): string {
    $label = trim($label);
    if ($label === '') $label = 'PHE Optimizer';
    $label = deaccent($label);
    $label = preg_replace('/[^A-Za-z0-9 \-\_\(\)\#]+/', '', $label);
    $label = preg_replace('/[ ]+/', ' ', $label);
    $label = trim($label);
    $label = str_replace(' ', '_', $label);
    $label = preg_replace('/_+/', '_', $label);
    $label = trim($label, '._-');

    $maxBase = 80;
    if (strlen($label) > $maxBase) {
        $cut = substr($label, 0, $maxBase);
        $p = strrpos($cut, '_');
        if ($p !== false && $p >= 30) {
            $label = substr($cut, 0, $p);
        } else {
            $label = $cut;
        }
    }

    $stamp = date('Y-m-d_H-i');
    return "{$label}_{$stamp}.{$ext}";
}

/** Salva o .bat em /temp/builds e retorna caminho relativo */
function gerar_build(string $label, string $conteudo): string {
    $baseDir = realpath(__DIR__ . '/../temp');
    if ($baseDir === false) throw new RuntimeException('Pasta temp não encontrada.');
    $buildDir = $baseDir . '/builds';
    if (!is_dir($buildDir)) mkdir($buildDir, 0775, true);
    $nome = build_nome_amigavel($label, 'bat');
    $full = $buildDir . '/' . $nome;
    file_put_contents($full, $conteudo);
    return 'builds/' . $nome;
}

/**
 * Mantém apenas os últimos $keep históricos de scripts por usuário
 * e remove registros órfãos da tabela de itens.
 */
function podar_user_script_runs(PDO $pdo, int $userId, int $keep = 5): void {
    $keep = max(0, (int)$keep);

    $sqlKeep = "SELECT id
                FROM user_script_runs
                WHERE user_id = ?
                ORDER BY created_at DESC, id DESC
                LIMIT {$keep}";
    $stmt = $pdo->prepare($sqlKeep);
    $stmt->execute([$userId]);
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!$ids) {
        $del = $pdo->prepare("DELETE FROM user_script_runs WHERE user_id = ?");
        $del->execute([$userId]);
    } else {
        $in = implode(',', array_fill(0, count($ids), '?'));
        $params = array_merge([$userId], array_map('intval', $ids));
        $delSql = "DELETE FROM user_script_runs
                   WHERE user_id = ? AND id NOT IN ($in)";
        $del = $pdo->prepare($delSql);
        $del->execute($params);
    }

    $pdo->exec("
        DELETE i FROM user_script_run_items i
        LEFT JOIN user_script_runs r ON r.id = i.run_id
        WHERE r.id IS NULL
    ");
}
