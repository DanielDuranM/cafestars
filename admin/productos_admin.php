<?php
require_once('../php/validar_admin.php');
require_once('../php/csrf.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracion - Productos</title>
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
            <h2>Administración de Productos</h2>
            <table class="table table-striped table-bordered table-hover " id="TProductos">
                <thead>
                <tr>
                    <td>ID</td>
                    <td>Nombre</td>
                    <td>Tipo</td>
                    <td>Precio</td>
                    <td>Estado</td>
                    <td>Descripción</td>
                    <td>Modificar</td>
                    <td>Borrar</td>
                </tr>
              </thead>
            </table>
        </div>
        <button class="btn btn-sm btn-primary btnTabla" id="BotonAgregar">Agregar Producto</button>
    </div>
</div>
<div class="modal fade" id="FormularioProductos" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header formulario">
                <h5 class="modal-title">Gestión de Productos</h5>
                <button type="button" class="close btnx" data-dismiss="modal">
                    <span aria-hidden="true">X</span>
                </button>
            </div>
            <div class="modal-body formulariobody">
                <input type="hidden" id="id_producto">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Nombre:</label>
                        <input type="text" id="nombre" class="form-control" placeholder="" autocomplete="off">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Tipo:</label>
                        <select id="tipo" class="form-control">
                            <option value="Café">Café</option>
                            <option value="Queque">Queque</option>
                            <option value="Bebida">Bebida</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Precio:</label>
                        <input
                            type="number"
                            step="0.01"
                            id="precio"
                            class="form-control"
                            placeholder=""
                            autocomplete="off">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Estado:</label>
                        <select id="estado" class="form-control">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Descripción:</label>
                        <textarea id="descripcion" class="form-control" rows="3"></textarea>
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
    let tabla1 = $("#TProductos").DataTable({
        "ajax":{
            url: "datosproductos.php?accion=listar",
            dataSrc:""
        },
        "columns": [
            {"data": "id_producto"},
            {"data": "nombre"},
            {"data": "tipo"},
            {"data": "precio"},
            {"data": "estado"},
            {"data": "descripcion"},
            {"data": null, "orderable":false},
            {"data": null, "orderable":false}
        ],
        "columnDefs": [
            {
                targets: 6,
                "defaultContent":
                    "<button class='btn btn-sm btn-primary botonmodificar btnTabla'>Modificar</button>",
                data: null
            },
            {
                targets: 7,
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
        limpiarFormulario();
        $("#FormularioProductos").modal('show');
    });

    $('#ConfirmarAgregar').click(function (){
        $("#FormularioProductos").modal('hide');
        let registro = recuperarDatosFormulario();
        agregarRegistro(registro);
    });

    $('#ConfirmarModificar').click(function(){
        $("#FormularioProductos").modal('hide');
        let registro = recuperarDatosFormulario();
        modificarRegistro(registro);
    });

    $('#TProductos tbody').on('click', 'button.botonmodificar',function(){
        $('#ConfirmarAgregar').hide();
        $('#ConfirmarModificar').show();
        let registro = tabla1.row($(this).parents('tr')).data();
        recuperarRegistro(registro.id_producto);
    });

    $('#TProductos tbody').on('click', 'button.botonborrar',function(){
        if (confirm("¿Realmente quiere borrar el producto?")){
            let registro = tabla1.row($(this).parents('tr')).data();
            borrarRegistro(registro.id_producto);
        }
    });
    function limpiarFormulario(){
        $('#id_producto').val('');
        $('#nombre').val('');
        $('#tipo').val('Café');
        $('#precio').val('');
        $('#estado').val('Activo');
        $('#descripcion').val('');
    }

    function recuperarDatosFormulario(){
        let registro = {
            id_producto: $('#id_producto').val(),
            nombre: $('#nombre').val(),
            tipo: $('#tipo').val(),
            precio: $('#precio').val(),
            estado: $('#estado').val(),
            descripcion: $('#descripcion').val()
        };
        return registro;
    }
    function agregarRegistro(registro){
        registro.csrf_token = csrf;
        $.ajax ({
            type: 'POST',
            url: 'datosproductos.php?accion=agregar',
            data: registro,
            success: function(msg){
                tabla1.ajax.reload();
            },
            error:function(){
                alert("Hay un problema");
            }
        });
    }

    function borrarRegistro(id_producto){
        $.ajax({
            type: 'POST',
            url: 'datosproductos.php?accion=borrar',
            data:{id_producto: id_producto, csrf_token: csrf},
            success: function(msg){
                tabla1.ajax.reload();
            },
            error: function(){
                alert ("Hay un problema");
            }
        });
    }

    function recuperarRegistro(id_producto){
        $.ajax({
            type: 'GET',
            url: 'datosproductos.php?accion=consultar&id_producto='+id_producto,
            data: '',
            success: function(datos){
                $('#id_producto').val(datos[0].id_producto);
                $('#nombre').val(datos[0].nombre);
                $('#tipo').val(datos[0].tipo);
                $('#precio').val(datos[0].precio);
                $('#estado').val(datos[0].estado);
                $('#descripcion').val(datos[0].descripcion);
                $("#FormularioProductos").modal('show');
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
            url: 'datosproductos.php?accion=modificar&id_producto='+registro.id_producto,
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
