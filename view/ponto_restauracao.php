<?php
require_once '../controller/session.php';
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Ponto de Restauração</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-steps{transition:all .3s ease-in-out}
    .card-steps:hover{transform:scale(1.02); box-shadow:0 0 15px rgba(0,0,0,.2)}
    .btn-voltar{transition:.3s}
    .btn-voltar:hover{transform:translateX(-5px)}
    .kbd{padding:.15rem .35rem;border:1px solid #ccc;border-bottom-width:2px;border-radius:.25rem;background:#f8f9fa;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
    .tip{border-left:4px solid #0d6efd;background:#f1f7ff}
    .warn{border-left:4px solid #ffc107;background:#fff8e1}
    .danger{border-left:4px solid #dc3545;background:#fff5f5}
    ol>li{margin-bottom:.35rem}
    code{background:#f8f9fa;padding:.1rem .25rem;border:1px solid #eee;border-radius:.2rem}
  </style>
</head>
<body>
<?php include 'componentes/navbar.php'; ?>

<div class="container mt-5">
  <a href="dashboard.php" class="btn btn-outline-secondary mb-4 btn-voltar">&larr; Voltar ao Dashboard</a>

  <h2 class="mb-3">Ponto de Restauração do Windows</h2>
  <p>
    Este guia explica <strong>como ativar a Proteção do Sistema</strong>, <strong>criar</strong> um ponto de restauração
    e <strong>reverter</strong> o sistema para um estado anterior — tanto pela área de trabalho quanto pelo Ambiente de Recuperação
    (quando o Windows não inicia normalmente).
  </p>

  <!-- Pré-requisitos -->
  <div class="card card-steps p-3 mb-4">
    <h4 class="mb-2">Antes de começar</h4>
    <ul class="mb-0">
      <li>Você precisa estar logado com uma conta com <strong>permissões de administrador</strong>.</li>
      <li>O recurso “<strong>Proteção do Sistema</strong>” deve estar <strong>ativado</strong> na unidade do Windows (geralmente <strong>C:</strong>).</li>
      <li>Ter espaço livre suficiente no disco. A restauração usa alguns GB para armazenar pontos.</li>
    </ul>
  </div>

  <!-- Ativar proteção do sistema -->
  <h4 class="mt-4">1) Ativar a Proteção do Sistema (se ainda não estiver ativa)</h4>
  <div class="card card-steps p-3 mb-4">
    <ol class="mb-3">
      <li>Pressione <span class="kbd">Win</span> + <span class="kbd">R</span>, digite <code>SystemPropertiesProtection</code> e pressione <span class="kbd">Enter</span>.</li>
      <li>Na aba <strong>Proteção do Sistema</strong>, em <strong>Configurações de Proteção</strong>, selecione a unidade do sistema (geralmente <strong>C:</strong>).</li>
      <li>Clique em <strong>Configurar...</strong>.</li>
      <li>Marque <strong>Ativar a proteção do sistema</strong>.</li>
      <li>Em <strong>Uso máximo</strong>, defina algo entre <strong>5% e 10%</strong> (ajuste conforme seu espaço livre).</li>
      <li>Clique em <strong>Aplicar</strong> e depois em <strong>OK</strong>.</li>
    </ol>
    <div class="p-3 tip rounded">
      <strong>Dica:</strong> se preferir, você pode abrir o mesmo painel pelo caminho:
      <em>Painel de Controle &rarr; Sistema &rarr; Configurações avançadas do sistema &rarr; aba Proteção do Sistema</em>.
    </div>
  </div>

  <!-- Criar ponto -->
  <h4 class="mt-4">2) Criar um Ponto de Restauração (interface)</h4>
  <div class="card card-steps p-3 mb-4">
    <ol class="mb-3">
      <li>Na mesma aba <strong>Proteção do Sistema</strong>, clique em <strong>Criar...</strong>.</li>
      <li>Digite um nome descritivo, por exemplo: <em>Antes das otimizações PHE</em>.</li>
      <li>Clique em <strong>Criar</strong> e aguarde a confirmação de conclusão.</li>
    </ol>
    <div class="p-3 tip rounded">
      <strong>Alternativa via PowerShell (admin):</strong>
      abra um PowerShell como Administrador e execute:<br>
      <code>Checkpoint-Computer -Description "Antes das otimizacoes PHE" -RestorePointType "MODIFY_SETTINGS"</code>
    </div>
  </div>

  <!-- Verificar -->
  <h4 class="mt-4">3) Verificando se o ponto foi criado</h4>
  <div class="card card-steps p-3 mb-4">
    <ol class="mb-0">
      <li>Na aba <strong>Proteção do Sistema</strong>, clique em <strong>Restauração do Sistema...</strong>.</li>
      <li>Escolha <strong>Escolher outro ponto de restauração</strong> (se aparecer) e clique em <strong>Avançar</strong>.</li>
      <li>Você verá a lista de pontos. Confirme se o ponto recém-criado está lá.</li>
      <li>Cancele para voltar (nesta etapa estamos apenas conferindo).</li>
    </ol>
  </div>

  <!-- Restaurar pelo Windows iniciado -->
  <h4 class="mt-4">4) Como Restaurar para um Ponto (Windows iniciado)</h4>
  <div class="card card-steps p-3 mb-4">
    <ol class="mb-3">
      <li>Abra novamente <span class="kbd">Win</span> + <span class="kbd">R</span> &rarr; <code>SystemPropertiesProtection</code> &rarr; <strong>Restauração do Sistema...</strong>.</li>
      <li>Clique em <strong>Avançar</strong> e selecione o ponto desejado.</li>
      <li>Opcional: clique em <strong>Procurar programas afetados</strong> para ver o que será alterado.</li>
      <li>Clique em <strong>Avançar</strong> &rarr; <strong>Concluir</strong> &rarr; confirme. O PC será reiniciado e a restauração aplicada.</li>
    </ol>
    <div class="p-3 warn rounded">
      <strong>Atenção:</strong> a Restauração do Sistema não mexe em documentos pessoais, mas pode remover/alterar
      drivers e programas instalados após a data do ponto escolhido.
    </div>
  </div>

  <!-- Restaurar se o Windows não inicia -->
  <h4 class="mt-4">5) Restaurar quando o Windows não inicia</h4>
  <div class="card card-steps p-3 mb-4">
    <ol class="mb-3">
      <li>Ligue o PC e <strong>interrompa a inicialização</strong> 2–3 vezes para abrir a <em>Recuperação do Windows</em> (WinRE) automaticamente
          <small>(ou mantenha <span class="kbd">Shift</span> pressionado enquanto clica em <em>Reiniciar</em> pela tela de login)</small>.</li>
      <li>Navegue em: <strong>Solucionar problemas &rarr; Opções avançadas &rarr; Restauração do Sistema</strong>.</li>
      <li>Escolha sua conta, informe a senha se solicitado e siga o assistente para selecionar o ponto.</li>
    </ol>
    <div class="p-3 tip rounded">
      <strong>Mídia de Instalação:</strong> se tiver um pendrive do Windows, inicie por ele &rarr; <em>Reparar o computador</em> &rarr;
      <em>Solucionar problemas &rarr; Opções avançadas &rarr; Restauração do Sistema</em>.
    </div>
  </div>

  <!-- Manutenção, espaço e limpeza -->
  <h4 class="mt-4">6) Gerenciar Espaço e Limpar Pontos Antigos</h4>
  <div class="card card-steps p-3 mb-4">
    <ol class="mb-3">
      <li>Abra <strong>Proteção do Sistema</strong> &rarr; selecione <strong>C:</strong> &rarr; <strong>Configurar...</strong>.</li>
      <li>Ajuste o <strong>Uso máximo</strong> para controlar quanto de espaço os pontos podem ocupar.</li>
      <li>Para limpar tudo e começar do zero, use <strong>Excluir</strong> (remove todos os pontos dessa unidade).</li>
    </ol>
    <div class="p-3 danger rounded">
      <strong>Cuidado:</strong> ao excluir todos os pontos, você não poderá reverter para estados anteriores.
      Faça isso somente se tiver certeza.
    </div>
  </div>

  <!-- Perguntas rápidas -->
  <h4 class="mt-4">Perguntas Rápidas</h4>
  <div class="card card-steps p-3 mb-4">
    <ul class="mb-0">
      <li><strong>Isso substitui backup?</strong> Não. Pontos de restauração não protegem seus arquivos pessoais como um backup faz.</li>
      <li><strong>Quando criar um ponto?</strong> Antes de otimizações, instalar drivers, atualizações grandes ou programas de impacto.</li>
      <li><strong>Posso criar vários?</strong> Sim. O Windows vai gerenciar o espaço e apagar os mais antigos quando necessário.</li>
    </ul>
  </div>
</div>
</body>
</html>
