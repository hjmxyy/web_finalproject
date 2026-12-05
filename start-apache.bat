@echo off
rem Start Apache (XAMPP) with the /wiktionary-part2 alias, then open the site.
rem The alias is defined at the end of C:\xampp\apache\conf\httpd.conf.
start "Apache" /min "C:\xampp\apache\bin\httpd.exe" -d "C:/xampp/apache" -f "C:/xampp/apache/conf/httpd.conf"
timeout /t 2 >nul
start "" "http://localhost/wiktionary-part2/index.php"
