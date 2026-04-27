# Quantum Core - Laboratorio de Pentesting

## ADVERTENCIA
Esta aplicacion contiene vulnerabilidades intencionales para propositos educativos y de pentesting. NO USAR EN PRODUCCION.

## Configuracion del Laboratorio

### Requisitos
- PHP 7.4 o superior
- MySQL/MariaDB
- Servidor web (Apache/Nginx)

### Instalacion

1. Configurar la base de datos:
```bash
mysql -u root -p < database.sql
```

2. Configurar permisos de carpetas:
```bash
mkdir uploads
chmod 777 uploads
```

3. Iniciar servidor PHP:
```bash
php -S localhost:8080
```

### Credenciales de Prueba
- Admin: admin / admin123
- Usuario: test / test
- Usuario: john / password

## Vulnerabilidades Implementadas

### 1. SQL Injection
Ubicacion: login.php, register.php, dashboard.php, admin.php

Ejemplos:
- Login bypass: admin' OR '1'='1
- Union injection: ' UNION SELECT 1,username,password,4,5 FROM users--

### 2. Cross-Site Scripting (XSS)
Ubicacion: dashboard.php, admin.php

Ejemplo: ?search=<script>alert('XSS')</script>

### 3. IDOR
Ubicacion: dashboard.php?user=1

### 4. Command Injection
Ubicacion: dashboard.php (Network Tools)

Ejemplo: 127.0.0.1; ls -la

### 5. File Upload
Ubicacion: dashboard.php

Subir shell PHP sin validacion

### 6. Local File Inclusion
Ubicacion: index.php?page=../../../etc/passwd

### 7. Broken Authentication
- Passwords en texto plano
- Sin rate limiting
- Sin validacion de fuerza

### 8. Sensitive Data Exposure
- Credenciales en config.php
- Debug mode habilitado
- Passwords visibles

### 9. Missing Access Control
Ubicacion: admin.php

### 10. CSRF
Sin tokens CSRF en formularios

### 11. Security Misconfiguration
DEBUG_MODE = true en produccion

### 12. Arbitrary SQL Execution
Panel admin permite ejecutar cualquier SQL

## Ejercicios Sugeridos

Nivel Basico:
1. Login bypass con SQL injection
2. XSS reflejado
3. IDOR para ver otros usuarios
4. Subir archivo PHP

Nivel Intermedio:
5. Extraer passwords con UNION
6. Command injection
7. LFI para leer archivos
8. Escalar a admin

Nivel Avanzado:
9. Reverse shell
10. Extraer credenciales BD
11. Backdoor persistente
12. CSRF automatizado
