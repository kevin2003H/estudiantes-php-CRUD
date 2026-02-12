<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Estudiantes</title>

    <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


     <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/colreorder/2.0.2/css/colReorder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <style>
        .dt-buttons {
            margin-bottom: 15px;
        }
        .dt-buttons .btn {
            margin-right: 5px;
        }
    </style>

</head>
<body class="container mt-4">

    <h2>Gestión de Estudiantes</h2>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalEstudiante">
        Nuevo Estudiante
    </button>

    <table id="tablaEstudiantes" class="table table-bordered">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Identificación</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
    </table>

    <!-- Modal Estudiante -->
    <div class="modal fade" id="modalEstudiante">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modalTitulo">Registrar Estudiante</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formEstudiante" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="idEstudiante">
                        <input type="hidden" name="fotoActual" id="fotoActual">

                        <div id="contenedorFotoActual" class="mb-3" style="display:none;">
                            <label>Foto Actual:</label>
                            <div>
                                <img id="imagenActual" src="" width="100" class="img-thumbnail">
                            </div>
                        </div>

                        <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
                        <input type="text" name="identificacion" class="form-control mb-2" placeholder="Identificación" required>
                        <input type="text" name="telefono" class="form-control mb-2" placeholder="Teléfono">
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                        <input type="file" name="foto" class="form-control mb-2" id="inputFoto" required>
                        <small id="textFoto" class="text-muted">Deja en blanco para mantener la foto actual</small>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cursos -->
<div class="modal fade" id="modalCursos">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Asignar Cursos</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <input type="hidden" id="estudianteCursoId">

                <div id="listaCursos"></div>

                <button class="btn btn-success mt-3" id="guardarCursos">
                    Guardar Cursos
                </button>

            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Curso -->
<div class="modal fade" id="modalEditarCurso">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Editar Curso</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="idCursoEditar">
                <input type="text" id="nombreCursoEditar" class="form-control" placeholder="Nombre del curso">
                <button class="btn btn-success mt-3" id="guardarEditarCurso">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>


    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="js/estudiantes.js"></script>

</body>
</html>