@echo off
rem ---------------------------------------------------------------
rem  Start the local PHP server for this project and open the site.
rem  Double-click this file; close the black window to stop it.
rem
rem  Uses the PHP that ships with XAMPP. If PHP is somewhere else,
rem  change PHP_EXE below (for example C:\php\php.exe).
rem  Port 8098 is used so it does not clash with the other folders'
rem  servers on 8096 / 8097.
rem ---------------------------------------------------------------

set "PHP_EXE=C:\xampp\php\php.exe"
set "PORT=8098"

cd /d "%~dp0"

start "" "http://127.0.0.1:%PORT%/index.php"

"%PHP_EXE%" -d display_errors=1 -S 127.0.0.1:%PORT% -t .

pause
