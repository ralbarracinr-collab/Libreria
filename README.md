# Librería

Proyecto realizado por Rodrigo Albarracín para practicar Laravel 12 y el acceso a bases de datos.

## ¿De qué trata?

Es una pequeña aplicación para gestionar los libros de una librería. Permite consultar, buscar, filtrar, insertar, modificar y eliminar libros.

Cada libro tiene los siguientes datos: título, autor, género, precio y stock.

## Tecnologías

- Laravel 12
- PHP
- MySQL
- Git y GitHub

## Ejercicios realizados

**Nivel 1 - SQL directo:** consultas SQL mediante Laravel.

**Nivel 2 - Query Builder:** consultas utilizando `DB::table()`.

**Nivel 3 - Eloquent:** operaciones utilizando el modelo `Libro`.

## Instalación

1. Clonar el repositorio:

   `git clone https://github.com/ralbarracinr-collab/Libreria.git`

2. Entrar en la carpeta e instalar dependencias:

   `composer install`

3. Crear el archivo `.env`:

   `Copy-Item .env.example .env`

4. Generar la clave:

   `php artisan key:generate`

5. Crear la base de datos `libreria` en MySQL y configurar la conexión en `.env`.

6. Ejecutar:

   `php artisan migrate`

7. Insertar los datos:

   `php artisan db:seed`

8. Iniciar el servidor:

   `php artisan serve`


## Comparativa de los tres niveles

| Aspecto | Nivel 1: SQL directo | Nivel 2: Query Builder | Nivel 3: Eloquent |
|---|---|---|---|
| Líneas para listar todos | 2 principales | 2 principales | 2 principales |
| ¿Necesita escribir SQL? | Sí | No | No |
| ¿Qué devuelve? | Array de objetos | Colección de objetos | Colección de modelos |
| ¿Cuál es más legible? | Menos legible | Bastante legible | Más legible |
| ¿Cuál usaría en un proyecto real? | Para consultas específicas | Para consultas complejas | Para trabajar con modelos y relaciones |

### Reflexión personal

Después de realizar los ejercicios, en mi opinión, creo que Eloquent es el método más cómodo porque permite trabajar directamente con los modelos y escribir código más sencillo. Query Builder también resulta útil para construir consultas sin escribir SQL. SQL directo ofrece más control, aunque requiere escribir las consultas manualmente.


## Comparativa y conclusión

| Método | Ventaja | Inconveniente |
|---|---|---|
| SQL directo | Mayor control de las consultas | Hay que escribir SQL |
| Query Builder | Facilita construir consultas | Requiere conocer sus métodos |
| Eloquent | Código más sencillo y legible | Tiene más abstracción |

Personalmente, prefiero Eloquent porque permite trabajar
con los modelos de forma más sencilla. Query Builder
también me parece útil para consultas más específicas.

## Repositorio

[GitHub - Libreria](https://github.com/ralbarracinr-collab/Libreria)
