<?php
require_once('../php/validar_admin.php');
require_once('../php/csrf.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracion - Usuarios</title>

    <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link href="../datatables/datatables.min.css" rel="stylesheet">
    <script src="../js/jquery-3.4.1.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../bootstrap-4.3.1/js/bootstrap.min.js"></script>
    <script src="../datatables/datatables.min.js"></script>
    <link rel="stylesheet" href="../css/global.css">
</head>
<body class="bodyentre">

<?php include('../componentes/header.php'); ?>

<div class="container">
    <div class="row">
        <div class="col-12 ">
            <h2>Administración de Usuarios</h2>
            <table class="table table-striped table-bordered table-hover " id="TUsuarios">
                <thead>
                <tr>
                    <td>ID</td>
                    <td>Usuario</td>
                    <td>Correo</td>
                    <td>Rol</td>
                    <td>Fecha Registro</td>
                    <td>Modificar</td>
                    <td>Borrar</td>
                </tr>
              </thead>
            </table>
        </div>
        <button class="btn btn-sm btn-primary btnTabla" id="BotonAgregar">Agregar Usuario</button>
    </div>
</div>
<div class="modal fade" id="FormularioUsuarios" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header formulario">
                <h5 class="modal-title">Gestión de Usuarios</h5>
                <button type="button" class="close btnx" data-dismiss="modal">
                    <span aria-hidden="true">X</span>
                </button>
            </div>
            <div class="modal-body formulariobody">
                <input type="hidden" id="id_usuario">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Nombre de Usuario:</label>
                        <input
                            type="text"
                            id="nombre_usuario"
                            class="form-control"
                            placeholder=""
                            autocomplete="off">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Correo:</label>
                        <input
                            type="email"
                            id="correo"
                            class="form-control"
                            placeholder=""
                            autocomplete="off">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Rol:</label>
                        <select id="rol" class="form-control">
                            <option value="cliente">Cliente</option>
                            <option value="empleado">Empleado</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                </div>

                <div class="form-row" id="contrasenaField">
                    <div class="form-group col-md-12">
                        <label>Contraseña:</label>
                        <input
                            type="password"
                            id="contrasena"
                            class="form-control"
                            placeholder=""
                            autocomplete="off">
                    </div>
                </div>

                <div class="modal-footer formulario">
                    <button
                        type="button"
                        id="ConfirmarAgregar"
                        class="btn btn-success btnTabla">Agregar</button>
                    <button
                        type="button"
                        id="ConfirmarModificar"
                        class="btn btn-success btnTabla">Modificar</button>
                    <button
                        type="button"
                        class="btn btn-success btnTabla"
                        data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded",function(){
    const csrf = <?= json_encode(tokenCsrf()) ?>;
    let tabla1 = $("#TUsuarios").DataTable({
        "ajax":{
            url: "datosusuarios.php?accion=listar",
            dataSrc:""
        },
        "columns": [
            {"data": "id_usuario"},
            {"data": "nombre_usuario"},
            {"data": "correo"},
            {"data": "rol"},
            {"data": "fecha_registro"},
            {"data": null, "orderable":false},
            {"data": null, "orderable":false}
        ],
        "columnDefs": [
            {
                targets: 5,
                "defaultContent":
                    "<button class='btn btn-sm btn-primary botonmodificar btnTabla'>Modificar</button>",
                data: null
            },
            {
                targets: 6,
                "defaultContent":
                    "<button class='btn btn-sm btn-primary botonborrar btnTabla'>Borrar</button>",
                data: null
            }
        ],
        "language":{
            "url": "../datatables/spanish.json",
        },
    });
    $('#BotonAgregar').click(function(){
        $('#ConfirmarAgregar').show();
        $('#ConfirmarModificar').hide();
        $('#contrasenaField').show();
        limpiarFormulario();
        $("#FormularioUsuarios").modal('show');
    });

    $('#ConfirmarAgregar').click(function (){
        $("#FormularioUsuarios").modal('hide');
        let registro = recuperarDatosFormulario();
        agregarRegistro(registro);
    });

    $('#ConfirmarModificar').click(function(){
        $("#FormularioUsuarios").modal('hide');
        let registro = recuperarDatosFormulario();
        modificarRegistro(registro);
    });

    $('#TUsuarios tbody').on('click', 'button.botonmodificar',function(){
        $('#ConfirmarAgregar').hide();
        $('#ConfirmarModificar').show();
        $('#contrasenaField').hide();
        let registro = tabla1.row($(this).parents('tr')).data();
        recuperarRegistro(registro.id_usuario);
    });

    $('#TUsuarios tbody').on('click', 'button.botonborrar',function(){
        if (confirm("¿Realmente quiere borrar el usuario?")){
            let registro = tabla1.row($(this).parents('tr')).data();
            borrarRegistro(registro.id_usuario);
        }
    });
    function limpiarFormulario(){
        $('#id_usuario').val('');
        $('#nombre_usuario').val('');
        $('#correo').val('');
        $('#rol').val('cliente');
        $('#contrasena').val('');
    }

    function recuperarDatosFormulario(){
        let registro = {
            id_usuario: $('#id_usuario').val(),
            nombre_usuario: $('#nombre_usuario').val(),
            correo: $('#correo').val(),
            rol: $('#rol').val(),
            contrasena: $('#contrasena').val()
        };
        return registro;
    }
    function agregarRegistro(registro){
        registro.csrf_token = csrf;
        $.ajax ({
            type: 'POST',
            url: 'datosusuarios.php?accion=agregar',
            data: registro,
            success: function(msg){
                tabla1.ajax.reload();
            },
            error:function(){
                alert("Hay un problema");
            }
        });
    }

    function borrarRegistro(id_usuario){
        $.ajax({
            type: 'POST',
            url: 'datosusuarios.php?accion=borrar',
            data:{id_usuario: id_usuario, csrf_token: csrf},
            success: function(msg){
                tabla1.ajax.reload();
            },
            error: function(){
                alert ("Hay un problema");
            }
        });
    }

    function recuperarRegistro(id_usuario){
        $.ajax({
            type: 'GET',
            url: 'datosusuarios.php?accion=consultar&id_usuario='+id_usuario,
            data: '',
            success: function(datos){
                $('#id_usuario').val(datos[0].id_usuario);
                $('#nombre_usuario').val(datos[0].nombre_usuario);
                $('#correo').val(datos[0].correo);
                $('#rol').val(datos[0].rol);
                $("#FormularioUsuarios").modal('show');
            },
            error: function(){
                alert ("Hay un problema");
            }
        });
    }

    function modificarRegistro(registro){
        registro.csrf_token = csrf;
        $.ajax({
            type: 'POST',
            url: 'datosusuarios.php?accion=modificar&id_usuario='+registro.id_usuario,
            data: registro,
            success: function(msg){
                tabla1.ajax.reload();
            },
            error: function(){
                alert("Hay un problema");
            }
        });
    }
});
</script>
</body>
</html>
