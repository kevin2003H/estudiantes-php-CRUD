let tabla; // 

$(document).ready(function(){

    console.log("JS CARGADO");

    //  Inicializar DataTable
    tabla = $('#tablaEstudiantes').DataTable({

        ajax: {
            url: 'ajax/estudiantes.php?accion=listar',
            dataSrc: ''
        },
       columns: [
    { data: 'foto', render: d => `<img src="uploads/${d}" width="50">` },
    { data: 'nombre' },
    { data: 'identificacion' },
    { data: 'telefono' },
    { data: 'email' },
    { 
        data: 'id',
        render: function(data){
            return `
                    <button class="btn btn-info btnCursos" data-id="${data}">Cursos</button>
                    <button class="btn btn-warning btnEditar" data-id="${data}">Editar</button>
                    <button class="btn btn-danger btnEliminar" data-id="${data}">Eliminar</button>
                `;
        }
    }
],
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Descargar Excel',
                filename: 'estudiantes',
                className: 'btn btn-success btn-sm',
                exportOptions: {
                    columns: [1, 2, 3, 4]
                }
            },
            {
                extend: 'csvHtml5',
                text: 'Descargar CSV',
                filename: 'estudiantes',
                className: 'btn btn-info btn-sm',
                exportOptions: {
                    columns: [1, 2, 3, 4]
                }
            },
            {
                extend: 'pdfHtml5',
                text: 'Descargar PDF',
                filename: 'estudiantes',
                className: 'btn btn-danger btn-sm',
                orientation: 'landscape',
                pageSize: 'A4',
                exportOptions: {
                    columns: [1, 2, 3, 4]
                }
            },
            {
                extend: 'print',
                text: 'Imprimir',
                className: 'btn btn-secondary btn-sm',
                exportOptions: {
                    columns: [1, 2, 3, 4]
                }
            }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
        }
    });

    //  Guardar estudiante
    $('#formEstudiante').on('submit', function(e){
        e.preventDefault();

        console.log("BOTÓN GUARDAR PRESIONADO");

        let formData = new FormData(this);
        let id = $('#idEstudiante').val();
         let accion = id ? "editar" : "guardar";

        $.ajax({
            url: 'ajax/estudiantes.php?accion=' + accion,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                console.log("RESPUESTA DEL SERVIDOR:", res);

                if(res.trim() === "ok"){
                   alert("Guardado correctamente");
                $('#modalEstudiante').modal('hide');
                tabla.ajax.reload(null, false);
            } else {
                    alert(res);
                }
            },
            error: function(err){
                console.log("ERROR AJAX:", err);
            }
        });
    });

});

$(document).on('click', '.btnEliminar', function(){

    let id = $(this).data('id');

    if(confirm("¿Seguro que deseas eliminar este estudiante?")){
        $.ajax({
            url: 'ajax/estudiantes.php?accion=eliminar',
            type: 'POST',
            data: { id: id },
            success: function(res){
                if(res.trim() === "ok"){
                    alert("Estudiante eliminado");
                    tabla.ajax.reload(null, false);
                } else {
                    alert("Error al eliminar");
                }
            }
        });
    }

});

$(document).on('click', '.btnEditar', function(){

    let fila = tabla.row($(this).parents('tr')).data();

    $('#modalTitulo').text('Editar Estudiante');
    $('#idEstudiante').val(fila.id);
    $('#fotoActual').val(fila.foto);
    $('input[name="nombre"]').val(fila.nombre);
    $('input[name="identificacion"]').val(fila.identificacion);
    $('input[name="telefono"]').val(fila.telefono);
    $('input[name="email"]').val(fila.email);

    // Mostrar la foto actual
    $('#imagenActual').attr('src', 'uploads/' + fila.foto);
    $('#contenedorFotoActual').show();

    // Hacer que el input de foto NO sea requerido al editar
    $('#inputFoto').removeAttr('required');
    $('#textFoto').show();

    $('#modalEstudiante').modal('show');
});

// Cuando se abre el modal para nuevo registro
$('#modalEstudiante').on('hidden.bs.modal', function(){
    $('#modalTitulo').text('Registrar Estudiante');
    $('#idEstudiante').val('');
    $('#fotoActual').val('');
    $('#contenedorFotoActual').hide();
    $('#inputFoto').attr('required','required');
    $('#textFoto').hide();
    $('#formEstudiante')[0].reset();
});


// Abrir modal cursos
$(document).on('click', '.btnCursos', function(){

    let estudiante_id = $(this).data('id');
    $('#estudianteCursoId').val(estudiante_id);

    $.get('ajax/cursos.php?accion=listarCheck&estudiante_id=' + estudiante_id, function(data){

        let cursos = JSON.parse(data);
        let html = '';

        cursos.forEach(curso => {
            html += `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <input type="checkbox" value="${curso.id}" ${curso.asignado == 1 ? 'checked' : ''}>
                        <span>${curso.nombre_curso}</span>
                    </div>
                    <button type="button" class="btn btn-warning btn-sm btnEditarCursoModal" data-id="${curso.id}" data-nombre="${curso.nombre_curso}">Editar</button>
                </div>
            `;
        });

        $('#listaCursos').html(html);
        $('#modalCursos').modal('show');
    });
});

$('#guardarCursos').on('click', function(){

    let estudiante_id = $('#estudianteCursoId').val();
    let cursos = [];

    $('#listaCursos input:checked').each(function(){
        cursos.push($(this).val());
    });

    $.post('ajax/cursos.php?accion=guardarAsignacion', {
        estudiante_id: estudiante_id,
        cursos: cursos
    }, function(res){

        if(res.trim() === "ok"){
            alert("Cursos asignados");
            $('#modalCursos').modal('hide');
        }
    });
});

// Editar curso
$(document).on('click', '.btnEditarCursoModal', function(){
    let id = $(this).data('id');
    let nombre = $(this).data('nombre');
    
    $('#idCursoEditar').val(id);
    $('#nombreCursoEditar').val(nombre);
    
    $('#modalEditarCurso').modal('show');
});

// Guardar cambios de curso
$('#guardarEditarCurso').on('click', function(){
    let id = $('#idCursoEditar').val();
    let nombre_curso = $('#nombreCursoEditar').val();
    
    $.post('ajax/cursos.php?accion=editar', {
        id: id,
        nombre_curso: nombre_curso
    }, function(res){
        if(res.trim() === "ok"){
            alert("Curso actualizado");
            $('#modalEditarCurso').modal('hide');
            // Refrescar el modal de cursos
            let estudiante_id = $('#estudianteCursoId').val();
            $.get('ajax/cursos.php?accion=listarCheck&estudiante_id=' + estudiante_id, function(data){
                let cursos = JSON.parse(data);
                let html = '';
                cursos.forEach(curso => {
                    html += `
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <input type="checkbox" value="${curso.id}" ${curso.asignado == 1 ? 'checked' : ''}>
                                <span>${curso.nombre_curso}</span>
                            </div>
                            <button type="button" class="btn btn-warning btn-sm btnEditarCursoModal" data-id="${curso.id}" data-nombre="${curso.nombre_curso}">Editar</button>
                        </div>
                    `;
                });
                $('#listaCursos').html(html);
            });
        }
    });
});




