@echo off
echo Script de otimização gerado pelo sistema
echo Removendo Cortana...
Get-AppxPackage *Microsoft.549981C3F5F10* | Remove-AppxPackage
echo Removendo Xbox Game Bar...
Get-AppxPackage *XboxGamingOverlay* | Remove-AppxPackage
echo Removendo OneDrive...
taskkill /f /im OneDrive.exe & %SystemRoot%\System32\OneDriveSetup.exe /uninstall
echo.
echo Fim do script. Pressione qualquer tecla para sair.
pause
