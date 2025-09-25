# Contenedor PHP con MySQL

## Antes de iniciar

**No clone este repositorio**; por el contrario, descarguelo como archivo .zip, descomprima la carpeta container en la ruta raíz de su proyecto y siga los pasos.

## Configuración y uso del contenedor

Entrar a la carpeta `container`, abrir el archivo `.env` y editar **únicamente** las siguientes variables de entorno:

  * `COMPOSE_PROJECT_NAME` ⟶ En esta variable se pondrá el nombre del proyecto en el que se está trabajando. Por ejemplo, si el nombre del proyecto es `aplicativo_prueba` entonces la variable quedaría de la siguiente manera:
    ```
    COMPOSE_PROJECT_NAME=aplicativo_prueba
    ```

  * `APACHE_PORT_MAPPING` ⟶ En esta variable se pondrá el puerto mediante el cual se desea acceder al aplicativo desde el localhost. Por ejemplo, si se quiere acceder al proyecto a través del puerto 8000 entonces la variable quedaría de la siguiente manera:
    ```
    APACHE_PORT_MAPPING=8000
    ```
    Así, para el desarrollo local, se accedería al proyecto a través de la URL `localhost:8000`

  * `PHPMYADMIN_PORT_MAPPING` ⟶ En esta variable se pondrá el puerto mediante el cual se desea acceder al panel de control phpMyAdmin desde el localhost. Por ejemplo, si se quiere acceder a phpMyAdmin a través del puerto 9000 entonces la variable quedaría de la siguiente manera:
    ```
    PHPMYADMIN_PORT_MAPPING=9000
    ```
    Así, se accedería a phpMyAdmin a través de la URL `localhost:9000`

  * `VITE_PORT_MAPPING` ⟶ **USAR ESTA VARIABLE ÚNICAMENTE SI SU PROYECTO USA VITE, DE LO CONTRARIO ELIMÍNELA DEL .env Y DE LOS ARCHIVOS DE DOCKER-COMPOSE.**En esta variable se pondrá el puerto desde el que se servirá Vite cuando ejecute su proyecto de Laravel 10. Se debe cambiar si ya hay otro proyecto de laravel 10 en ejecución. Además, se tiene que cambiar el archivo `vite.config.js` de la siguiente manera:
    ```
    // Suponiendo que el puerto de vite definido en la variable de entorno es 5173
    export default defineConfig({
      plugins: [
          laravel({
              input: [
                  'resources/css/app.css',
                  'resources/js/app.js',
              ],
              refresh: true,
          }),
      ],
      // Agregar desde esta línea!!!
      server: {
          host: '0.0.0.0',
          port: 5173, // Cambiar este puerto por el que esté en la variable de entorno
        }
    });
    ```
    
  * `DB_DATABASE` ⟶ En esta variable se pondrá el nombre de la base de datos que se creará por defecto al levantar el contenedor por primera vez. Por ejemplo, si se quiere que la base de datos se llame `database_name` entonces la variable quedaría de la siguiente manera:
    ```
    DB_DATABASE=database_name
    ```
  * `DB_USERNAME` ⟶ En esta variable se pondrá el nombre de usuario de la base de datos. Por ejemplo, si se quiere tener por defecto un usuario que se llame `admin` entonces la variable quedaría de la siguiente manera:
    ```
    DB_USERNAME=admin
    ```
  * `DB_PASSWORD` ⟶ En esta variable se pondrá la contraseña para ingresar con el usuario de la base de datos especificado en la variable anterior. Por ejemplo, si se quiere, siguiendo el ejemplo anterior, que el usuario `admin` ingrese con la contraseña `mysql_user_password` entonces la variable quedaría de la siguiente manera:
    ```
    DB_PASSWORD=mysql_user_password
    ```    
  * `DB_ROOT_PASSWORD` ⟶ En esta variable se pondrá la contraseña con la que se accederá a la base de datos usando el usuario `root`. Por ejemplo, si se quiere que el usuario `root` ingrese con la contraseña `mysql_root_password` entonces la variable quedaría de la siguiente manera:
    ```
    DB_ROOT_PASSWORD=mysql_root_password
    ```   

Una vez realizados estos cambios, se debe crear el proyecto siguiendo los siguientes pasos de manera detallada dependiendo del tipo de proyecto que se desee crear.

## Despliegue de un proyecto que no tenga el archivo `index.php` en la carpeta public sino en la carpeta raíz del proyecto

Para un proyecto convencional que tenga el archivo index en la carpeta raíz del proyecto se debe, **antes de construir y ejecutar el contenedor**, ir al archivo `000-default.conf` dentro de la carpeta `container` y comentar la Línea `DocumentRoot /var/www/html/public` y descomentar la línea `DocumentRoot /var/www/html/` quedando dicho archivo así:
```
<VirtualHost *:80>
    #Para Apache normal:
    DocumentRoot /var/www/html/
    #Para Apache con Laravel:
    #DocumentRoot /var/www/html/public
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```
Finalmente, se puede levantar el contenedor y empezar a programar.

## Despliegue local del proyecto

**Todos estos comandos deben ser ejecutados desde la carpeta container**

* Cada vez que haga cambios al contenedor, debe construirlo nuevamente:
  ```
    docker compose build
  ```

* Levantar el contenedor:
  ```
  docker compose up
  ```

* Entrar al contenedor de php (Los contenedores ya deben estar corriendo):
  ```
  docker compose exec backend bash
  ```

* Entrar al contenedor de mysql (Los contenedores ya deben estar corriendo):
  ```
  docker compose exec db bash
  ```

## Despliegue del proyecto en un proxy reverso

**Todos estos comandos deben ser ejecutados desde la carpeta container**

* Cada vez que haga cambios al contenedor, debe construirlo nuevamente:
  ```
    docker compose -f docker-compose.prod.yml build
  ```

* Levantar el contenedor:
  ```
  docker compose -f docker-compose.prod.yml up
  ```

* Entrar al contenedor de php (Los contenedores ya deben estar corriendo):
  ```
  docker compose -f docker-compose.prod.yml exec backend bash
  ```

* Entrar al contenedor de mysql (Los contenedores ya deben estar corriendo):
  ```
  docker compose -f docker-compose.prod.yml exec db bash
  ```
