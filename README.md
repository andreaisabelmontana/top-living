# Página web Top Living

Página web de Top Living iniciada en el año 2020

## Requerimientos

- [php](https://www.php.net/) >= 7.4
- [Composer](https://getcomposer.org/) >= 2.7.1

#### Clonar

Para clonar el repositorio se deberá usar el siguiente comando en SSL:

```sh
git clone git@bitbucket.org:calidaddigital/topliving.git
git submodule update --init # Instala todos los submódulos
```

Para HTTPS

```sh
git clone https://***username***@bitbucket.org/calidaddigital/topliving.git
git submodule update --init # Instala todos los submódulos
```

*Nota*: Debe reemplazar ***username*** por su nombre de usuario como aparecería en la sección "clonar" del repositorio

#### Variables de entorno

Las variables de entorno se crean un archivo llamado **.env** que debe ser copiado del **.env.example**, por favor
no añadir variables sensibles en el archivo ***.env.example*** porque éste se versiona y por favor no ignorar ese archivo
en el *.gitignore*

## Configuración del proyecto

### Instalación de paquetes

Luego de clonado el proyecto se debe correr el comando

```sh
composer install
```

### Servidor

#### Nginx

En el segmento de location / en el archivo de configuración de nginx se deberá suministrar la siguiente reescritura:

```nginx
location / {
    try_files $uri $uri/ /index.php;
}
```

Recuerde que el proyecto debe apuntar a la carpeta / porque allí es donde tenemos el archivo index.php

#### Apache

Si se utiliza apache, el archivo .htaccess ya se encuentra disponible en la carpeta raíz del proyecto