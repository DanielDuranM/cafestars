<?php
require_once('../php/validar_admin.php');
require_once('../php/csrf.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracion - Pedidos</title>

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
            <h2>Administración de Pedidos</h2>
            <table class="table table-striped table-bordered table-hover " id="TPedidos">
                <thead>
                <tr>
                    <td>ID Pedido</td>
                    <td>ID Usuario</td>
                    <td>Fecha Pedido</td>
                    <td>Estado</td>
                    <td>Total</td>
                    <td>Modificar</td>
                    <td>Borrar</td>
                </tr>
              </thead>
            </table>
        </div>
        <button class="btn btn-sm btn-primary btnTabla" id="BotonAgregar">Agregar Pedido</button>
    </div>
</div>
<div class="modal fade" id="FormularioPedidos" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header formulario">
                <h5 class="modal-title">Gestión de Pedidos</h5>
                <button type="button" class="close btnx" data-dismiss="modal">
                    <span aria-hidden="true">X</span>
                </button>
            </div>
            <div class="modal-body formulariobody">
                <input type="hidden" id="id_pedido">

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>ID Usuario:</label>
                        <input
                            type="number"
                            id="id_usuario"
                            class="form-control"
                            placeholder="ID del usuario"
                            autocomplete="off">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Fecha Pedido:</label>
                        <input
                            type="datetime-local"
                            id="fecha_pedido"
                            class="form-control"
                            autocomplete="off">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Estado:</label>
                        <select id="estado" class="form-control">
                            <option value="Pendiente">Pendiente</option>
                            <option value="Preparando">Preparando</option>
                            <option value="Listo">Listo</option>
                            <option value="Entregado">Entregado</option>
                            <option value="Cancelado">Cancelado</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Total:</label>
                        <input
                            type="number"
                            step="0.01"
                            id="total"
                            class="form-control"
                            placeholder="0.00"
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
    let tabla1 = $("#TPedidos").DataTable({
        "ajax":{
            url: "datospedidos.php?accion=listar",
            dataSrc:""
        },
        "columns": [
            {"data": "id_pedido"},
            {"data": "id_usuario"},
            {"data": "fecha_pedido"},
            {"data": "estado"},
            {
                "data": "total",
                "render": function(data, type, row) {
                    return '₡' + parseFloat(data).toFixed(2);
                }
            },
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
        limpiarFormulario();
        $("#FormularioPedidos").modal('show');
    });

    $('#ConfirmarAgregar').click(function (){
        $("#FormularioPedidos").modal('hide');
        let registro = recuperarDatosFormulario();
        agregarRegistro(registro);
    });

    $('#ConfirmarModificar').click(function(){
        $("#FormularioPedidos").modal('hide');
        let registro = recuperarDatosFormulario();
        modificarRegistro(registro);
    });

    $('#TPedidos tbody').on('click', 'button.botonmodificar',function(){
        $('#ConfirmarAgregar').hide();
        $('#ConfirmarModificar').show();
        let registro = tabla1.row($(this).parents('tr')).data();
        recuperarRegistro(registro.id_pedido);
    });

    $('#TPedidos tbody').on('click', 'button.botonborrar',function(){
        if (confirm("¿Realmente quiere borrar el pedido?")){
            let registro = tabla1.row($(this).parents('tr')).data();
            borrarRegistro(registro.id_pedido);
        }
    });
    function limpiarFormulario(){
        $('#id_pedido').val('');
        $('#id_usuario').val('');
        $('#fecha_pedido').val('');
        $('#estado').val('Pendiente');
        $('#total').val('');
    }

    function recuperarDatosFormulario(){
        let registro = {
            id_pedido: $('#id_pedido').val(),
            id_usuario: $('#id_usuario').val(),
            fecha_pedido: $('#fecha_pedido').val(),
            estado: $('#estado').val(),
            total: $('#total').val()
        };
        return registro;
    }
    function agregarRegistro(registro){
        registro.csrf_token = csrf;
        $.ajax ({
            type: 'POST',
            url: 'datospedidos.php?accion=agregar',
            data: registro,
            success: function(msg){
                tabla1.ajax.reload();
            },
            error:function(){
                alert("Hay un problema al agregar");
            }
        });
    }

    function borrarRegistro(id_pedido){
        $.ajax({
            type: 'POST',
            url: 'datospedidos.php?accion=borrar',
            data:{id_pedido: id_pedido, csrf_token: csrf},
            success: function(msg){
                tabla1.ajax.reload();
            },
            error: function(){
                alert ("Hay un problema al borrar");
            }
        });
    }

    function recuperarRegistro(id_pedido){
        $.ajax({
            type: 'GET',
            url: 'datospedidos.php?accion=consultar&id_pedido='+id_pedido,
            data: '',
            success: function(datos){
                $('#id_pedido').val(datos[0].id_pedido);
                $('#id_usuario').val(datos[0].id_usuario);
                $('#fecha_pedido').val(datos[0].fecha_pedido.replace(' ', 'T'));
                $('#estado').val(datos[0].estado);
                $('#total').val(datos[0].total);
                $("#FormularioPedidos").modal('show');
            },
            error: function(){
                alert ("Hay un problema al cargar datos");
            }
        });
    }

    function modificarRegistro(registro){
        registro.csrf_token = csrf;
        $.ajax({
            type: 'POST',
            url: 'datospedidos.php?accion=modificar&id_pedido='+registro.id_pedido,
            data: registro,
            success: function(msg){
                tabla1.ajax.reload();
            },
            error: function(){
                alert("Hay un problema al modificar");
            }
        });
    }
});
</script>
</body>
</html>
