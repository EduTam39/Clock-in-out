@echo off
REM ===== Respaldo automatico de Clock_in_out - Tarea 20 (P4) =====
REM Hace un backup completo, lo verifica y borra los automaticos de mas de 7 dias.
set SERVIDOR=localhost
set CARPETA=C:\Clock-in-out\backup
set LOG=%CARPETA%\respaldo_log.txt

echo. >> "%LOG%"
echo ===== %date% %time% ===== >> "%LOG%"

sqlcmd -S %SERVIDOR% -E -b -i "%CARPETA%\respaldo_clock.sql" >> "%LOG%" 2>&1
if errorlevel 1 (
    echo ERROR: el respaldo fallo >> "%LOG%"
    exit /b 1
)

REM Carpeta donde SQL Server guarda los respaldos
for /f "delims=" %%i in ('sqlcmd -S %SERVIDOR% -E -h -1 -W -Q "SET NOCOUNT ON; SELECT CAST(SERVERPROPERTY('InstanceDefaultBackupPath') AS nvarchar(400))"') do set RUTA=%%i
if "%RUTA:~-1%"=="\" set RUTA=%RUTA:~0,-1%

REM Borrar solo respaldos automaticos con mas de 7 dias
forfiles /p "%RUTA%" /m Clock_in_out_auto_*.bak /d -7 /c "cmd /c del @path" >> "%LOG%" 2>&1

echo Listo. >> "%LOG%"
exit /b 0
