@echo off
powershell -Command "Get-AppxPackage *xbox* | Remove-AppxPackage"
powershell -Command "Get-AppxPackage *Gaming* | Remove-AppxPackage"
sc stop XblGameSave
sc config XblGameSave start=disabled
