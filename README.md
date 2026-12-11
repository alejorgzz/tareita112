# Primera parte del examen
Primero quitamos del .gitignore el .env y el \www 
Después cambiamos los puertos del .env, precisamente el 80 y el 8080 a 8081 y 8082 
En el archivo yml ponemos delante del host host machine secure la dirección de localhost (127.0.0.1:)
y lo hacemos también en host machine unsecure.
Lo siguiente sería descargar wordpress.
Seguido de esto subimos los contenedores a docker desktop.
Entramos en wordpress y hacemos la página