<?php
require_once '../controller/session.php';
exigirLogin();

$programas = [
    'Xbox Services' => implode("\n", [
        'powershell -Command "Get-AppxPackage -allusers Microsoft.XboxApp | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
        'powershell -Command "Get-AppxPackage -allusers Microsoft.XboxGamingOverlay | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
        'powershell -Command "Get-AppxPackage -allusers Microsoft.XboxGameOverlay | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
        'powershell -Command "Get-AppxPackage -allusers Microsoft.XboxIdentityProvider | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
        'powershell -Command "Get-AppxPackage -allusers Microsoft.GamingServices | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"'
    ]),
    'Cortana' => implode("\n", [
        'powershell -Command "Get-AppxPackage -allusers Microsoft.549981C3F5F10 | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"'
    ]),
    'OneDrive' => 'powershell -Command "Get-AppxPackage -allusers Microsoft.OneDriveSync | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
    '3DViewer' => 'powershell -Command "Get-AppxPackage -allusers Microsoft.3DViewer | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
    'GrooveMusic' => 'powershell -Command "Get-AppxPackage -allusers Microsoft.ZuneMusic | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
    'Movies' => 'powershell -Command "Get-AppxPackage -allusers Microsoft.ZuneVideo | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
    'People' => 'powershell -Command "Get-AppxPackage -allusers Microsoft.People | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"',
    'Skype' => 'powershell -Command "Get-AppxPackage -allusers Microsoft.SkypeApp | Foreach {Add-AppxPackage -DisableDevelopmentMode -Register \"$($_.InstallLocation)\AppXManifest.xml\"}"'
];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['programas'])) {
    $selecionados = $_POST['programas'];
    $conteudo = "@echo off\n";
    foreach ($selecionados as $p) {
        if (isset($programas[$p])) {
            $conteudo .= "powershell -Command \"{$programas[$p]}\"\n";
        }
    }
    $nomeBase = 'restaurar_apps';
    $batPath = "../temp/$nomeBase.bat";
    file_put_contents($batPath, $conteudo);

    $zipPath = "../temp/$nomeBase.zip";
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE) === true) {
        $zip->addFile($batPath, "$nomeBase.bat");
        $zip->close();
        // unlink($batPath); // se quiser remover o .bat após zipar
        header('Location: gerar_script.php?arquivo=' . basename($zipPath));
        exit;
    } else {
        die('Erro ao criar o arquivo ZIP.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Restaurar Aplicativos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'componentes/navbar.php'; ?>

    <div class="container mt-4">
        <a href="dashboard.php" class="btn btn-outline-secondary mb-4 btn-voltar">&larr; Voltar ao Dashboard</a>
        <h3>Restaurar Aplicativos Padrão do Windows</h3>
        <form method="post">
            <?php foreach ($programas as $nome => $comando): ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="programas[]" value="<?= $nome ?>" id="<?= $nome ?>">
                    <label class="form-check-label" for="<?= $nome ?>">Reativar <?= $nome ?></label>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary mt-3">Gerar Script</button>
        </form>
    </div>
</body>

</html>