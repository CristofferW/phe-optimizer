<?php
require_once '../controller/session.php';
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Executar Script Após Download</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-steps { transition: all .3s ease-in-out; }
    .card-steps:hover { transform: scale(1.02); box-shadow: 0 0 15px rgba(0,0,0,0.2); }
    .btn-voltar { transition: .3s; }
    .btn-voltar:hover { transform: translateX(-5px); }
    .kbd{padding:.15rem .35rem;border:1px solid #ccc;border-bottom-width:2px;border-radius:.25rem;background:#f8f9fa;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
    .tip{border-left:4px solid #0d6efd;background:#f1f7ff}
    .warn{border-left:4px solid #ffc107;background:#fff8e1}
    .danger{border-left:4px solid #dc3545;background:#fff5f5}
    code{background:#f8f9fa;padding:.1rem .25rem;border:1px solid #eee;border-radius:.2rem}
    ol>li{margin-bottom:.4rem}
  </style>
</head>
<body>
<?php include 'componentes/navbar.php'; ?>

<div class="container mt-5">
  <a href="dashboard.php" class="btn btn-outline-secondary mb-4 btn-voltar">&larr; Voltar ao Dashboard</a>

  <h2 class="mb-3">Executar Script Após o Download</h2>
  <p>
    Este guia mostra, passo a passo, como executar com segurança os arquivos <strong>.bat</strong> ou <strong>.zip</strong> gerados pelo <strong>PHE Optimizer</strong>,
    garantindo que as otimizações sejam aplicadas corretamente no seu computador Windows.
  </p>

  <!-- Seção 1 -->
  <h4 class="mt-4">1) Tipos de Arquivo Disponíveis</h4>
  <div class="card card-steps p-3 mb-4">
    <ul>
      <li><strong>.bat (arquivo direto):</strong> é o script pronto para execução imediata.</li>
      <li><strong>.zip (compactado):</strong> contém um ou mais arquivos <code>.bat</code> dentro; útil quando o navegador bloqueia a execução direta ou há múltiplos scripts.</li>
    </ul>
    <div class="p-3 tip rounded">
      <strong>Dica:</strong> o formato <strong>.zip</strong> é indicado se você estiver usando navegadores que bloqueiam scripts automáticos, como o Edge ou Chrome com proteção SmartScreen ativa.
    </div>
  </div>

  <!-- Seção 2 -->
  <h4 class="mt-4">2) Localizando o Script Baixado</h4>
  <div class="card card-steps p-3 mb-4">
    <ol>
      <li>Após gerar o script, o navegador fará o download automaticamente.</li>
      <li>Verifique na barra inferior do navegador ou na pasta <strong>Downloads</strong>.</li>
      <li>Se você escolheu <strong>.zip</strong>, clique com o botão direito e selecione <strong>Extrair Tudo...</strong>.</li>
      <li>Escolha uma pasta para descompactar e clique em <strong>Extrair</strong>.</li>
      <li>Dentro da pasta extraída, você verá o(s) arquivo(s) <strong>.bat</strong>.</li>
    </ol>
  </div>

  <!-- Seção 3 -->
  <h4 class="mt-4">3) Executando o Script .bat</h4>
  <div class="card card-steps p-3 mb-4">
    <ol>
      <li>Localize o arquivo <code>.bat</code> (exemplo: <em>otimizacao_geral.bat</em>).</li>
      <li>Clique com o botão direito sobre o arquivo.</li>
      <li>Selecione a opção <strong>“Executar como administrador”</strong>.</li>
      <li>Se o Windows exibir o aviso <em>SmartScreen</em>, clique em <strong>“Mais informações”</strong> → <strong>“Executar mesmo assim”</strong>.</li>
      <li>Uma janela do Prompt de Comando (CMD) será aberta com fundo preto — aguarde até que todas as ações sejam aplicadas.</li>
      <li>Quando terminar, a janela exibirá uma mensagem informando que o processo foi concluído.</li>
    </ol>
    <div class="p-3 warn rounded">
      <strong>Aviso:</strong> o script precisa ser executado com <strong>permissão de administrador</strong> para aplicar configurações no sistema.
      Caso contrário, algumas otimizações podem falhar.
    </div>
  </div>

  <!-- Seção 4 -->
  <h4 class="mt-4">4) Verificando se as Otimizações Foram Aplicadas</h4>
  <div class="card card-steps p-3 mb-4">
    <ol>
      <li>Alguns scripts exibem mensagens no final informando o sucesso da operação.</li>
      <li>Você também pode verificar manualmente as mudanças. Exemplos:
        <ul>
          <li>Planos de energia: abra o Painel de Controle → <em>Opções de Energia</em> e veja se o plano “Desempenho Máximo” está ativo.</li>
          <li>Serviços: pressione <span class="kbd">Win</span> + <span class="kbd">R</span>, digite <code>services.msc</code> e veja se serviços desnecessários estão desativados.</li>
          <li>Programas desinstalados: verifique em <em>Configurações → Aplicativos</em>.</li>
        </ul>
      </li>
    </ol>
  </div>

  <!-- Seção 5 -->
  <h4 class="mt-4">5) Reversão das Alterações (caso necessário)</h4>
  <div class="card card-steps p-3 mb-4">
    <ol>
      <li>O PHE Optimizer também gera <strong>scripts de reversão</strong> quando aplicável.</li>
      <li>Esses arquivos geralmente têm nomes como <em>reverter_energia.bat</em> ou <em>restaurar_programas.bat</em>.</li>
      <li>Para desfazer as otimizações, execute o script de reversão <strong>da mesma forma</strong> (botão direito → “Executar como administrador”).</li>
    </ol>
    <div class="p-3 danger rounded">
      <strong>Atenção:</strong> apenas execute scripts de reversão quando tiver certeza. Alguns retornam o sistema ao estado anterior e podem reativar configurações desnecessárias.
    </div>
  </div>

  <!-- Seção 6 -->
  <h4 class="mt-4">6) Problemas Comuns e Soluções</h4>
  <div class="card card-steps p-3 mb-4">
    <ul>
      <li><strong>O script fecha imediatamente:</strong> clique com o botão direito no arquivo, selecione <em>Editar</em> e verifique se há um comando <code>pause</code> no final. Isso mantém a janela aberta.</li>
      <li><strong>“Acesso negado”:</strong> você não está executando como administrador.</li>
      <li><strong>SmartScreen bloqueando:</strong> clique em <em>Mais informações → Executar mesmo assim</em>.</li>
      <li><strong>Arquivo não aparece após o download:</strong> verifique a pasta padrão de downloads do navegador ou o antivírus (alguns bloqueiam scripts).</li>
    </ul>
  </div>

  <!-- Seção 7 -->
  <h4 class="mt-4">7) Dicas de Segurança</h4>
  <div class="card card-steps p-3 mb-4">
    <ul>
      <li>Baixe apenas scripts <strong>gerados dentro do PHE Optimizer</strong>.</li>
      <li>Evite executar arquivos .bat de origem desconhecida.</li>
      <li>Leia a explicação do script (exibida antes do download) para saber o que será modificado.</li>
      <li>Crie um <strong>Ponto de Restauração</strong> antes de aplicar mudanças profundas (há um tutorial específico para isso no sistema).</li>
      <li>Se desejar conferir o conteúdo de um script, clique com o botão direito → <em>Editar</em>. É texto simples e pode ser lido com o Bloco de Notas.</li>
    </ul>
  </div>

  <!-- Seção 8 -->
  <h4 class="mt-4">8) Resumo Rápido</h4>
  <div class="card card-steps p-3 mb-5">
    <ol class="mb-0">
      <li>Baixe o arquivo (<code>.bat</code> ou <code>.zip</code>).</li>
      <li>Se for .zip → extraia o conteúdo.</li>
      <li>Clique com o botão direito → “Executar como administrador”.</li>
      <li>Permita pelo SmartScreen se aparecer o alerta.</li>
      <li>Aguarde até a janela do CMD informar “Processo concluído”.</li>
      <li>Pronto! As otimizações foram aplicadas.</li>
    </ol>
  </div>
</div>
</body>
</html>
