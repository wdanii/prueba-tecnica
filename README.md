markdown

## Prueba Técnica Full Stack – Laravel

Este repositorio contiene una solución completa para la prueba técnica de desarrollador full-stack.

Se ha desarrollado una **API REST** con **Laravel** que expone operaciones CRUD para las entidades `Customer` y `Order`, junto con una interfaz gráfica construida con **Blade**, **Bootstrap** y **JavaScript (Axios)** que consume dicha API.


## Requisitos previos

Asegúrate de tener instalado lo siguiente en tu máquina (Windows):

- **PHP** y **MySQL**  = [descargar](https://www.apachefriends.org/es/index.html)
- **Composer** = [descargar](https://getcomposer.org/)
- **Node.js** = [descargar](https://nodejs.org/)
- **Git** = [descargar](https://git-scm.com/)

Puedes usar **XAMPP** para incluir PHP, MySQL y Apache de forma sencilla.

## Instalación y puesta en marcha

Sigue estos pasos en orden para levantar el proyecto localmente.

### Clonar el repositorio

```bash

git clone https://github.com/tu-usuario/prueba-tecnica.git

cd prueba-tecnica
```
## Instalar dependencias de PHP

```
bash

composer install
```

## Luego genera la clave de la aplicación:
```
bash

php artisan key:generate
```

En el archivo **.env**, configura los valores de conexión a la base de datos *(ajusta el nombre de usuario y contraseña según tu entorno local, estos valores son los que se enceistan ajustar como se indica acontinuación)*:
```
DB CONNECTION=mysql
DB HOST=127.0.0.1
DB PORT=3306
DB DATABASE=prueba_tecnica
DB USERNAME=root
DB PASSWORD=
```

## Crear la base de datos

Accede a MySQL desde **xammp** previamenete descargado, tener en consideración que se tienen el `apache y mysql` activo como se muestra en la imagen y crea la base de datos:

![Descripción](resources/images/xampp.png)
```
sql

CREATE DATABASE prueba_tecnica;
```

## Ejecutar migraciones

Las migraciones crearán las tablas `customers` y `orders`.
```
bash

php artisan migrate
```
## Instalar dependencias de frontend
```
bash

npm install
```

Cuando se instale correctamente en una termina y se ejecuta, esto para levantar el `Frontend`:
```
bash

npm run dev
```

## Levantar el servidor de desarrollo de Laravel

En otra terminal distinta a la que esta corriendo **npm**, ejecuta esto para levantar el `Backend`:
```
bash

php artisan serve
```

**Ahora la aplicación estará disponible en http://localhost:8000.**


## Uso de la aplicación

Interfaz gráfica `(Frontend)`, primeramente encontratas **Clientes** (Se dejo en español ya que estamos en Colombia), aqui se puede encontrar toda la información en forma de lista, se puede `filtrar por nombre y correo`, tambien existe la **accion de** `Agrega` un nuevo cliente, `editar` y `eliminarlo` segun sea el caso.

Para la interfas de **Pedidos** se tiene que ingresar a: **http://localhost:8000/orders** 

Estando allí se puede encontrar toda la información en forma de lista, se puede `filtrar por número de orden`, tambien existe la **accion de** `Agrega` un nuevo pedido, `editar` y `eliminarlo` segun sea el caso.

La interfaz permite realizar todas las operaciones `CRUD`, incluyendo búsqueda en tiempo real y eliminación.

## API REST

Los endpoints están disponibles bajo el prefijo `/api`. Se puede probar con Postman, o cualquier cliente HTTP.

## Método	Endpoint	Descripción

`GET`	/api/customers	Lista todos los clientes (filtro opcional ?search=texto)

`POST`	/api/customers	Crea un nuevo cliente

`GET`	/api/customers/{id}	Muestra un cliente específico

`PUT`	/api/customers/{id}	Actualiza un cliente

`DELETE`	/api/customers/{id}	Elimina un cliente

`GET`	/api/orders	Lista todos los pedidos

`POST`	/api/orders	Crea un nuevo pedido

`GET`	/api/orders/{id}	Muestra un pedido específico

`PUT`	/api/orders/{id}	Actualiza un pedido

`DELETE`	/api/orders/{id}	Elimina un pedido

Recordar `incluir el header Accept: application/json` para recibir respuestas en formato JSON y el token CSRF cuando sea necesario (aunque las rutas API suelen estar exceptuadas).


## Pruebas de los endpoints

Se puede probar la `API` manualmente con Postman. Se debe asegurar de enviar los siguientes encabezados en las peticiones que requieren cuerpo (POST, PUT):
```
Content-Type: application/json

Accept: application/json

Ejemplo de creación de cliente (POST /api/customers)

json

{

"fullName": "Juan Pérez",

"email": "juan@ejemplo.com",

"phone": "123456789",

"isActive": true

}

Ejemplo de creación de pedido (POST /api/orders)

json

{

"customerId": 1,

"orderNumber": "ORD-001",

"status": "CREATED",

"totalAmount": 150.75,

"notes": "Primer pedido"

}
```

## Notas adicionales

El proyecto utiliza Laravel 11 y Bootstrap 5.

Las *validaciones* del lado del servidor **devuelven errores 422** con el formato estándar de Laravel.

La interfaz maneja esos errores mostrando un alert con los detalles.

*Si encuentras algún problema al levantar el proyecto, verifica que los puertos 8000 (Laravel) y 5173 (Vite) estén libres.*

Autor

William Daniel Solano P. – [https://github.com/wdanii]
