## Descripcion
Proyecto web para la gestion de estudiantes y cursos. Permite registrar, editar, listar y eliminar estudiantes, asignar cursos, manejar fotos y realizar busqueda y ordenamiento en tablas interactivas. Incluye exportacion a Excel, CSV, PDF e impresion desde la tabla, todo con operaciones AJAX sin recargar la pagina.

## Como se realizo (inicio)
Se inicio por la base de datos en phpMyAdmin, creando la base y las tablas `cursos`, `estudiantes` y la tabla puente `estudiante_curso` para la relacion entre ambos. Luego se creo el proyecto en PHP y se organizo la estructura con carpetas para `ajax`, `config`, `js` y `uploads`, tal como esta actualmente.

## Estructura y proposito
- `config/`: conexion a la base de datos 
- `ajax/`: endpoints que atienden las peticiones AJAX del frontend (CRUD de estudiantes y cursos).
- `js/`: logica del lado del cliente (DataTables, eventos, llamadas AJAX).
- `uploads/`: almacenamiento de fotos de estudiantes.
- `index.php`: interfaz principal, tablas, modales y carga de librerias.

## Configuracion de base de datos
El archivo `config/conexion.php` centraliza la conexion a MySQL. Define los parametros de acceso (host, usuario, clave y base de datos) y crea el objeto de conexion que es reutilizado por los archivos de `ajax/`. De esta forma, todas las acciones del CRUD usan un unico punto de conexion y se evita duplicar codigo.

## Logica del frontend (js/estudiantes.js)
En `js/estudiantes.js` se implementa la logica del lado del cliente. Aqui se inicializa DataTables para la lista de estudiantes, se configuran los botones de exportacion (Excel, CSV, PDF e impresion) y se define el idioma de la tabla. Tambien se manejan los eventos de los botones (editar, eliminar y cursos), el envio de formularios por AJAX, y la actualizacion dinamica de la tabla sin recargar la pagina. Ademas, se controla la carga y previsualizacion de la foto actual al editar.


## Resumen de AJAX
- `ajax/estudiantes.php`: centraliza el CRUD de estudiantes y responde en JSON o texto segun la accion. Implementa `listar` para cargar la tabla, `guardar` para crear registros con foto, `editar` para actualizar datos con o sin nueva imagen, y `eliminar` para borrar un estudiante. Tambien valida que identificacion y email no se repitan (tanto al guardar como al editar) y devuelve mensajes simples (`ok` / `existe`) para que el frontend muestre alertas o actualice la tabla.

- `ajax/cursos.php`: maneja la gestion de cursos y la relacion con estudiantes. Incluye `listar` para obtener todos los cursos, `listarCheck` para marcar que cursos ya estan asignados a un estudiante, `guardarAsignacion` para sobrescribir la tabla puente con las nuevas selecciones, y `editar` para actualizar el nombre del curso. Esto permite que el modal de cursos muestre el estado correcto y guarde cambios sin recargar la pagina.



## Como ejecutar el proyecto (paso a paso)
1. Instala XAMPP y abre el panel de control.
2. Inicia los servicios de Apache y MySQL.
3. Copia o clona la carpeta del proyecto dentro de `C:\xampp\htdocs\tecnolab`.
4. Abre phpMyAdmin desde `http://localhost/phpmyadmin`.
5. Crea la base de datos y luego crea las tablas (`cursos`, `estudiantes`, `estudiante_curso`) o importa el script `tecnolab_prueba.sql` desde phpMyAdmin.
6. Verifica los datos de conexion en `config/conexion.php` (host, usuario, clave y nombre de la base de datos).
7. Asegurate de que la carpeta `uploads/` exista y tenga permisos de escritura.
8. Abre el navegador y entra a `http://localhost/tecnolab` para usar el sistema.