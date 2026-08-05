# Preguntas de Análisis - Laboratorio 5 (Semana 10)

### 1. Validación en HTML vs. Servidor
La afirmación es incorrecta porque la validación de HTML (`type="email"`) ocurre exclusivamente en el cliente (navegador). Un atacante puede eludir esta restricción fácilmente modificando el DOM, deshabilitando JavaScript o enviando peticiones HTTP directas con herramientas como Postman o cURL. La función `filter_var()` en el servidor es imprescindible porque representa la verdadera barrera de seguridad del sistema.

### 2. Diferencia entre $_SESSION y Cookies
La diferencia principal radica en la ubicación y la seguridad: `$_SESSION` almacena los datos de forma segura en el servidor asociándolos a un ID, mientras que la cookie reside en el navegador del usuario y puede ser interceptada o alterada. Un dato adecuado para `$_SESSION` son las credenciales o el rol del usuario, mientras que un correo para autocompletar es adecuado en una cookie. Por el contrario, guardar una contraseña o token de acceso directo en una cookie es inaceptable por motivos de seguridad.

### 3. Hashes e Irreversibilidad con password_hash()
Los resultados son distintos porque `password_hash()` genera una sal aleatoria (*salt*) única en cada ejecución, la cual se empaqueta dentro del propio string del hash junto con el costo del algoritmo. La función `password_verify()` sigue funcionando porque lee y extrae la sal de la cadena almacenada para aplicarla al texto plano ingresado y comparar si ambas representaciones coinciden.

### 4. Mensajes de Error Genéricos
Responder con un mensaje genérico como "las credenciales no son correctas" evita el enumeramiento de usuarios (*user enumeration*). Si la aplicación indicara que el correo no existe o que la contraseña es errónea, le daría información valiosa a un atacante para descubrir qué cuentas de usuario están activas en el sistema.

### 5. Impacto de eliminar la protección CSRF
Si se elimina la verificación del token CSRF, un sitio web malicioso podría incluir un formulario invisible o un script que envíe peticiones POST hacia `index.php` o cualquier otro punto de nuestra aplicación. Si la víctima tiene una sesión activa en su navegador, este enviará automáticamente las cookies de sesión con la solicitud no deseada, permitiendo al atacante ejecutar acciones no autorizadas en nombre de la víctima.