@echo off
REM Setup Database for SiamAITA
echo Setting up database...
c:\xampp\mysql\bin\mysql.exe -u root < "c:\xampp\htdocs\Siam Aita\databasetable.sql"
if %errorlevel% equ 0 (
    echo Database setup completed successfully!
) else (
    echo Error setting up database. Please check MySQL is running.
)
pause
