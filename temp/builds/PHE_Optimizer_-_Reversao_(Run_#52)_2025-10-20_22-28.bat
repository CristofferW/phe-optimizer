@echo off
rem ===== PHE Optimizer - Reversão (Run #52) =====

rem ===== HEADER =====
@echo off

title PHE Optimizer

color 0a

cls



echo ==================================================

echo                 PHE OPTIMIZER

echo ==================================================

echo.

echo Este script foi gerado automaticamente pelo sistema.

echo Todas as acoes aqui visam otimizar o desempenho do Windows.

echo.

pause

cls



rem ===== REVERTER: Ativar Ultimate Performance.bat (ID 19) =====
@echo off

setlocal enabledelayedexpansion

echo Ativando apenas o Equilibrado e removendo todos os demais...



set "BAL=381b4222-f694-41f0-9685-ff5bb260df2e"



:: Ativa o Equilibrado

powercfg -setactive %BAL%



:: Remove qualquer outro plano (inclusive Alto/Power Saver/Ultimate e duplicados)

for /f "tokens=3 delims=: " %%G in ('powercfg -list ^| findstr /i "GUID"') do (

  set "GUID=%%G"

  if /I not "!GUID!"=="%BAL%" (

    echo Removendo plano %%G ...

    powercfg -delete %%G >nul 2>&1

  )

)



echo Pronto: apenas o Equilibrado permanece.

endlocal



rem ===== FOOTER =====
echo.

echo ==================================================

echo          OTIMIZACAO CONCLUIDA COM SUCESSO!

echo ==================================================

echo.

echo Feche esta janela ou pressione qualquer tecla para sair.

echo.

pause

exit


rem ===== FIM DA REVERSAO =====
