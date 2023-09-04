//registrar empleado
function registrarTrabajador(e) {
    e.preventDefault();

    const cedula = $('#cedula').val();
    const nombre = $("#nombre").val();
    const apellido = $("#apellido").val();
    const telefono = $("#telefono").val();
    const direccion = $("#direccion").val();


    if (cedula == "" || nombre == "" || apellido == "" || telefono == "" || direccion == "") {

        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: 'Todos los campos son obligatorios',
            showConfirmButton: false,
            timer: 2200
        })

    } else {
        let base_url = 'http://localhost/Pos_ventaV2.0/';

        const url = base_url + "Taller/registrarTrabajador";
        const frm = document.getElementById("frmEmpleado");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const resp = JSON.parse(this.responseText);

                if (resp.ok == true) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_trabajador').modal('hide');
                    window.location.reload();
                } else if (resp.modificado == true) {

                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_trabajador').modal('hide');
                    window.location.reload();
                } else {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                }

            }
        }
    }

}

//listar empleados
document.addEventListener("DOMContentLoaded", function() {
        let base_url = 'http://localhost/Pos_ventaV2.0/';
        $('#tableTrabajador').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" },
            dom: 'lBfrtip',
            "columnDefs": [
                { 'className': "textcenter", "targets": [7] }, //status           
            ],
            "ajax": {
                "url": " " + base_url + "Taller/listar",
                "dataSrc": ""
            },
            "columns": [
                { "data": "id" },
                { "data": "fecha" },
                { "data": "cedula" },
                { "data": "nombre" },
                { "data": "apellidos" },
                { "data": "telefono" },
                { "data": "direccion" },
                { "data": "acciones" },

            ],
            buttons: [{
                    "extend": "copyHtml5",
                    "text": "<i class='far fa-copy'></i> Copiar",
                    "titleAttr": "Copiar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5]
                    }
                }, {
                    "extend": "excelHtml5",
                    "text": "<i class='fas fa-file-excel'></i> Excel",
                    "titleAttr": "Expotar a Excel",
                    "className": "btn btn-success",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5]
                    }
                }, {
                    "extend": "pdfHtml5",
                    "text": "<i class='fas fa-file-pdf'></i> PDF",
                    "titleAttr": "Exportar a PDF",
                    "className": "btn btn-danger",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5]
                    }
                }, {
                    "extend": "csvHtml5",
                    "text": "<i class='faa fa-file-csv'></i> CSV",
                    "titleAttr": "Eportar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5]
                    }
                },

            ],
            "responsive": "true",
            "bDestroy": true,
            "iDisplayLength": 10,
            "order": [
                [0, "desc"]
            ]
        });


    })
    //editar
function editarEmpleado(id) {

    document.querySelector('.modal-header').classList.replace("headerRegister", "headerUpdate");
    document.querySelector('#btnActionForm').classList.replace("btn-primary", "btn-info");
    document.querySelector('#btnText').innerHTML = "Actualizar";
    document.querySelector('#titleModal').innerHTML = "Actualizar Empleado";
    document.querySelector('#frmEmpleado').reset();

    let base_url = 'http://localhost/Pos_ventaV2.0/';
    $.ajax({
        url: base_url + 'Taller/editar/' + id,
        type: "GET",
        dataType: "json",
        data: {
            id: id
        },
        success: function(resp) {

            $('#idEmpleado').val(resp[0].id);
            $('#cedula').val(resp[0].cedula);
            $('#nombre').val(resp[0].nombre);
            $('#apellido').val(resp[0].apellidos);
            $('#telefono').val(resp[0].telefono);
            $('#direccion').val(resp[0].direccion);
            $('#nuevo_trabajador').modal('show');
        }
    });
}
//eliminar empleado
function eliminarEmpleado(id) {
    let base_url = 'http://localhost/Pos_ventaV2.0/';
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-danger'
        },
        buttonsStyling: false
    })
    swalWithBootstrapButtons.fire({
        title: '¿Realmente quiere eliminar el Empleado?',
        text: "Eliminar Empleado",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, Eliminar!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Taller/deleteEmpleado/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {
                    const resp = JSON.parse(this.responseText);

                    if (resp.eliminado == true) {
                        swalWithBootstrapButtons.fire(
                            'Eliminado!',
                            resp.post,
                            'success',
                            location.reload()
                        );
                    } else {
                        swalWithBootstrapButtons.fire(
                            'Cancelado!',
                            resp.msg,
                            'error'
                        );
                    }
                }
            }

        } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
        ) {
            swalWithBootstrapButtons.fire(
                'Cancelado!',
                'El empleado no fue eliminado',
                'error'
            )
        }
    })
}

//modal trabajador
function openModalTrabajador() {

    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Registrar";
    document.querySelector('#titleModal').innerHTML = "Nuevo empleado";
    document.querySelector('#frmEmpleado').reset();
    $('#nuevo_trabajador').modal('show');
}

function irLavadero() {
    let base_url = "http://localhost/Pos_ventaV2.0/";
    window.location = base_url + "taller/lavadero"
}
//volver
function volverEmpleado() {
    let base_url = "http://localhost/Pos_ventaV2.0/";
    window.location = base_url + "lavadero"
}

//listar lavado por empleado

document.addEventListener("DOMContentLoaded", function() {
        let base_url = 'http://localhost/Pos_ventaV2.0/';
        $('#tableLavado').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" },
            dom: 'lBfrtip',
            "columnDefs": [
                { 'className': "textcenter", "targets": [9] }, //status           
            ],
            "ajax": {
                "url": " " + base_url + "Taller/listarLavado",
                "dataSrc": ""
            },
            "columns": [
                { "data": "id" },
                { "data": "fecha" },
                { "data": "nombre" },
                { "data": "cliente" },
                { "data": "vehiculo" },
                { "data": "placa" },
                { "data": "tipo_lavado" },
                { "data": "costo" },
                { "data": "pago" },
                { "data": "acciones" },

            ],
            buttons: [{
                    "extend": "copyHtml5",
                    "text": "<i class='far fa-copy'></i> Copiar",
                    "titleAttr": "Copiar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }, {
                    "extend": "excelHtml5",
                    "text": "<i class='fas fa-file-excel'></i> Excel",
                    "titleAttr": "Expotar a Excel",
                    "className": "btn btn-success",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }, {
                    "extend": "pdfHtml5",
                    "text": "<i class='fas fa-file-pdf'></i> PDF",
                    "titleAttr": "Exportar a PDF",
                    "className": "btn btn-danger",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }, {
                    "extend": "csvHtml5",
                    "text": "<i class='faa fa-file-csv'></i> CSV",
                    "titleAttr": "Eportar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                },

            ],
            "responsive": "true",
            "bDestroy": true,
            "iDisplayLength": 10,
            "order": [
                [0, "desc"]
            ]
        });


    })
    //listar montallanta por empleado

document.addEventListener("DOMContentLoaded", function() {
    let base_url = 'http://localhost/Pos_ventaV2.0/';
    $('#tableMontallanta').dataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" },
        dom: 'lBfrtip',
        "columnDefs": [
            { 'className': "textcenter", "targets": [9] }, //status           
        ],
        "ajax": {
            "url": " " + base_url + "Taller/listarMontallanta",
            "dataSrc": ""
        },
        "columns": [
            { "data": "id" },
            { "data": "fecha" },
            { "data": "nombre" },
            { "data": "cliente" },
            { "data": "vehiculo" },
            { "data": "placa" },
            { "data": "tipo" },
            { "data": "costo" },
            { "data": "pago" },
            { "data": "acciones" },

        ],
        buttons: [{
                "extend": "copyHtml5",
                "text": "<i class='far fa-copy'></i> Copiar",
                "titleAttr": "Copiar",
                "className": "btn btn-secondary",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                }
            }, {
                "extend": "excelHtml5",
                "text": "<i class='fas fa-file-excel'></i> Excel",
                "titleAttr": "Expotar a Excel",
                "className": "btn btn-success",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                }
            }, {
                "extend": "pdfHtml5",
                "text": "<i class='fas fa-file-pdf'></i> PDF",
                "titleAttr": "Exportar a PDF",
                "className": "btn btn-danger",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                }
            }, {
                "extend": "csvHtml5",
                "text": "<i class='faa fa-file-csv'></i> CSV",
                "titleAttr": "Eportar",
                "className": "btn btn-secondary",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                }
            },

        ],
        "responsive": "true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [
            [0, "desc"]
        ]
    });


})

//registrar lavadero
function registrarLavado(e) {
    e.preventDefault();

    const id_empleado = $('#id_empleado').val();
    const tipo_vehiculo = $("#tipo_vehiculo").val();
    const tipo_lavado = $("#tipo_lavado").val();
    const costo = $("#costo").val();
    $("#placa").removeAttr('disabled');
    $("#costo").removeAttr('disabled');

    if (tipo_vehiculo == "" || tipo_lavado == "" || costo == "" || id_empleado == "") {

        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: 'Todos los campos son obligatorios',
            showConfirmButton: false,
            timer: 2200
        })

    } else {
        let base_url = 'http://localhost/Pos_ventaV2.0/';

        const url = base_url + "Taller/registrarLavado";
        const frm = document.getElementById("frmLavadero");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const resp = JSON.parse(this.responseText);
                if (resp.ok == true) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_lavadero').modal('hide');
                    window.location.reload();
                } else if (resp.modificado == true) {

                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_lavadero').modal('hide');
                    window.location.reload();
                } else {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                }

            }
        }
    }
    $("#placa").prop('disabled', true);
    $("#costo").prop('disabled', true);



}
//editar lavado
function editarLavado(id) {

    document.querySelector('.modal-header').classList.replace("headerRegister", "headerUpdate");
    document.querySelector('#btnLavado').classList.replace("btn-primary", "btn-info");
    document.querySelector('#btn_Text').innerHTML = "Aplicar pago";
    document.querySelector('#titleModal').innerHTML = "Registrar salida de lavado";
    document.querySelector('#frmLavadero').reset();

    let base_url = 'http://localhost/Pos_ventaV2.0/';
    $.ajax({
        url: base_url + 'Taller/editarLavado/' + id,
        type: "GET",
        dataType: "json",
        data: {
            id: id
        },
        success: function(resp) {

            $("#pago").removeAttr('disabled');
            $('#idLavado').val(resp[0].id);
            $('#id_empleado').val(resp[0].empleado);
            $('#nombre').val(resp[0].cliente);
            $('#tipo_vehiculo').val(resp[0].vehiculo);
            $('#placa').val(resp[0].placa);
            $('#tipo_lavado').val(resp[0].tipo_lavado);
            $('#costo').val(resp[0].costo);
            $('#pago').val(resp[0].pago);
            $("#nombre").prop('disabled', true);
            $("#tipo_vehiculo").prop('disabled', true);
            $("#placa").prop('disabled', true);
            $("#tipo_lavado").prop('disabled', true);
            $("#costo").prop('disabled', true);
            $('#nuevo_lavadero').modal('show');
        }
    });
}

//eliminar lavados
function eliminarLavado(id) {
    let base_url = 'http://localhost/Pos_ventaV2.0/';
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-danger'
        },
        buttonsStyling: false
    })
    swalWithBootstrapButtons.fire({
        title: '¿Realmente quiere eliminar el registro?',
        text: "Eliminar Registro",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, Eliminar!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Taller/deleteLavado/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {
                    const resp = JSON.parse(this.responseText);

                    if (resp.eliminado == true) {
                        swalWithBootstrapButtons.fire(
                            'Eliminado!',
                            resp.post,
                            'success',
                            location.reload()
                        );
                    } else {
                        swalWithBootstrapButtons.fire(
                            'Cancelado!',
                            resp.msg,
                            'error'
                        );
                    }
                }
            }

        } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
        ) {
            swalWithBootstrapButtons.fire(
                'Cancelado!',
                'El registro no fue eliminado',
                'error'
            )
        }
    })
}
//pagos por clientes
function RegistrarPago() {

    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnLavado').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btn_Text').innerHTML = "Aceptar";
    document.querySelector('#titleModal').innerHTML = "Registro de ingreso";
    document.querySelector('#frmLavadero').reset();
    $("#id_empleado").prop('disabled', false);
    $("#nombre").prop('disabled', false);
    $("#tipo_vehiculo").prop('disabled', false);
    $("#placa").prop('disabled', false);
    $("#tipo_lavado").prop('disabled', false);
    $("#costo").prop('disabled', false);
    $("#pago").prop('disabled', true);
    $('#nuevo_lavadero').modal('show');
}
//pagos a empleados
function PagoEmpleado() {
    let base_url = "http://localhost/Pos_ventaV2.0/";
    window.location = base_url + "taller/vistaPagos"
}
//pago empleado
let precio = 0;
let estado;

function openModalPago() {

    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnPago').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Aceptar";
    document.querySelector('#titleModal').innerHTML = "Registro de pagos a empleados";
    document.querySelector('#frmPago').reset();
    $('#nuevo_pago').modal('show');
}
$(document).ready(function() {
    $('#id_empleado').change(function() {
        var empleadoId = $(this).val();
        let base_url = "http://localhost/Pos_ventaV2.0/";

        // Realiza una solicitud AJAX para obtener el precio del empleado seleccionado
        $.ajax({
            url: base_url + 'Taller/obtenerPrecio/' + empleadoId,
            type: 'POST',
            data: { empleadoId: empleadoId },
            dataType: 'json',
            success: function(response) {
                if (response.ok) {
                    $('#lavor').val(response.tabla);
                    $('#acomulado').val(response.precio);
                    precio = response.precio;

                } else {
                    $('#lavor').val('');
                    $('#acomulado').val('');
                    $('#pago').val('');

                }
            },
            error: function() {
                $('#lavor').val('');
                $('#acomulado').val('');
                $('#pago').val('');

            }
        });
    });

    $(document).ready(function() {
        $('#porcentaje').change(function() {
            var porcentaje = $(this).val();

            var valorPagar = (precio * porcentaje) / 100;
            $('#pago').val(valorPagar);

        });
    });

});
//registrar pago

function registrarPago(e) {
    e.preventDefault();

    const porcentaje = $('#porcentaje').val();
    const pago = $("#pago").val();
    const motivos = $("#motivos").val();


    if (porcentaje == "" || pago == "" || motivos == "") {

        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: 'Todos los campos son obligatorios',
            showConfirmButton: false,
            timer: 2200
        })

    } else {
        let base_url = 'http://localhost/Pos_ventaV2.0/';

        const url = base_url + "Taller/pagoRealizado";
        const frm = document.getElementById("frmPago");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const resp = JSON.parse(this.responseText);

                if (resp.ok == true) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_trabajador').modal('hide');
                    window.location.reload();
                } else if (resp.modificado == true) {

                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_trabajador').modal('hide');
                    window.location.reload();
                } else {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                }

            }
        }
    }


}
//listar pagos registrados
document.addEventListener("DOMContentLoaded", function() {
        let base_url = 'http://localhost/Pos_ventaV2.0/';
        $('#tablePagos').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" },
            dom: 'lBfrtip',
            "columnDefs": [
                { 'className': "textcenter", "targets": [6] }, //status           
            ],
            "ajax": {
                "url": " " + base_url + "Taller/listarPagos",
                "dataSrc": ""
            },
            "columns": [
                { "data": "id" },
                { "data": "fecha" },
                { "data": "cedula" },
                { "data": "nombre" },
                { "data": "valor" },
                { "data": "motivo" },
                { "data": "acciones" },


            ],
            buttons: [{
                    "extend": "copyHtml5",
                    "text": "<i class='far fa-copy'></i> Copiar",
                    "titleAttr": "Copiar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4]
                    }
                }, {
                    "extend": "excelHtml5",
                    "text": "<i class='fas fa-file-excel'></i> Excel",
                    "titleAttr": "Expotar a Excel",
                    "className": "btn btn-success",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4]
                    }
                }, {
                    "extend": "pdfHtml5",
                    "text": "<i class='fas fa-file-pdf'></i> PDF",
                    "titleAttr": "Exportar a PDF",
                    "className": "btn btn-danger",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4]
                    }
                }, {
                    "extend": "csvHtml5",
                    "text": "<i class='faa fa-file-csv'></i> CSV",
                    "titleAttr": "Eportar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4]
                    }
                },

            ],
            "responsive": "true",
            "bDestroy": true,
            "iDisplayLength": 10,
            "order": [
                [0, "desc"]
            ]
        });


    })
    //eliminar pagos
function eliminarPago(id) {
    let base_url = 'http://localhost/Pos_ventaV2.0/';
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-danger'
        },
        buttonsStyling: false
    })
    swalWithBootstrapButtons.fire({
        title: '¿Realmente quiere eliminar el pago?',
        text: "Eliminar Pago",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, Eliminar!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Taller/deletePago/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {
                    const resp = JSON.parse(this.responseText);

                    if (resp.eliminado == true) {
                        swalWithBootstrapButtons.fire(
                            'Eliminado!',
                            resp.post,
                            'success',
                            location.reload()
                        );
                    } else {
                        swalWithBootstrapButtons.fire(
                            'Cancelado!',
                            resp.msg,
                            'error'
                        );
                    }
                }
            }

        } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
        ) {
            swalWithBootstrapButtons.fire(
                'Cancelado!',
                'El pago no fue eliminado',
                'error'
            )
        }
    })
}

//registrar lavadero
function registrarMontallanta(e) {
    e.preventDefault();

    const id_empleado = $('#id_empleado').val();
    const tipo_vehiculo = $("#tipo_vehiculo").val();
    const tipo_lavado = $("#tipo_lavado").val();
    const costo = $("#costo").val();
    $("#placa").removeAttr('disabled');
    $("#costo").removeAttr('disabled');

    if (tipo_vehiculo == "" || tipo_lavado == "" || costo == "" || id_empleado == "") {

        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: 'Todos los campos son obligatorios',
            showConfirmButton: false,
            timer: 2200
        })

    } else {
        let base_url = 'http://localhost/Pos_ventaV2.0/';

        const url = base_url + "Taller/registrarMontallanta";
        const frm = document.getElementById("frmLavadero");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const resp = JSON.parse(this.responseText);
                if (resp.ok == true) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_lavadero').modal('hide');
                    window.location.reload();
                } else if (resp.modificado == true) {

                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_lavadero').modal('hide');
                    window.location.reload();
                } else {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                }

            }
        }
    }
    $("#placa").prop('disabled', true);
    $("#costo").prop('disabled', true);



}
//editar lavado
function editarMontallanta(id) {

    document.querySelector('.modal-header').classList.replace("headerRegister", "headerUpdate");
    document.querySelector('#btnLavado').classList.replace("btn-primary", "btn-info");
    document.querySelector('#btn_Text').innerHTML = "Aplicar pago";
    document.querySelector('#titleModal').innerHTML = "Registrar salida taller";
    document.querySelector('#frmLavadero').reset();

    let base_url = 'http://localhost/Pos_ventaV2.0/';
    $.ajax({
        url: base_url + 'Taller/editarMontallanta/' + id,
        type: "GET",
        dataType: "json",
        data: {
            id: id
        },
        success: function(resp) {

            $("#pago").removeAttr('disabled');
            $('#idLavado').val(resp[0].id);
            $('#id_empleado').val(resp[0].empleado);
            $('#nombre').val(resp[0].cliente);
            $('#tipo_vehiculo').val(resp[0].vehiculo);
            $('#placa').val(resp[0].placa);
            $('#tipo_lavado').val(resp[0].tipo);
            $('#costo').val(resp[0].costo);
            $('#pago').val(resp[0].pago);
            $("#nombre").prop('disabled', true);
            $("#tipo_vehiculo").prop('disabled', true);
            $("#placa").prop('disabled', true);
            $("#tipo_lavado").prop('disabled', true);
            $("#costo").prop('disabled', true);
            $('#nuevo_lavadero').modal('show');
        }
    });
}

//eliminar lavados
function eliminarMontallanta(id) {
    let base_url = 'http://localhost/Pos_ventaV2.0/';
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-danger'
        },
        buttonsStyling: false
    })
    swalWithBootstrapButtons.fire({
        title: '¿Realmente quiere eliminar el registro?',
        text: "Eliminar Registro",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, Eliminar!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Taller/deleteMontallanta/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {
                    const resp = JSON.parse(this.responseText);

                    if (resp.eliminado == true) {
                        swalWithBootstrapButtons.fire(
                            'Eliminado!',
                            resp.post,
                            'success',
                            location.reload()
                        );
                    } else {
                        swalWithBootstrapButtons.fire(
                            'Cancelado!',
                            resp.msg,
                            'error'
                        );
                    }
                }
            }

        } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
        ) {
            swalWithBootstrapButtons.fire(
                'Cancelado!',
                'El registro no fue eliminado',
                'error'
            )
        }
    })
}

function RegistrarParqueadero() {

    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnParqueadero').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btn_Text').innerHTML = "Aceptar";
    document.querySelector('#titleModal').innerHTML = "Registro de ingreso al parqueadero";
    document.querySelector('#frmParqueadero').reset();
    $("#nombre").prop('disabled', false);
    $("#cedula").prop('disabled', false);
    $("#telefono").prop('disabled', false);
    $("#tipo_vehiculo").prop('disabled', false);
    $("#vehiculo").prop('disabled', false);
    $("#placa").prop('disabled', false);
    $("#estado").prop('disabled', false);
    $("#tiempo").prop('disabled', false);
    $("#costo").prop('disabled', false);
    $("#detalles").prop('disabled', false);
    $("#motivo option[value='Salida']").prop('disabled', true);
    $("#motivo option[value='Ingreso']").prop('disabled', false);
    $('#nuevo_Parqueadero').modal('show');
}
//registrar paqueo
function RegistrarParqueo(e) {
    e.preventDefault();

    const nombre = $('#nombre').val();
    const cedula = $("#cedula").val();
    const telefono = $("#telefono").val();
    const tipo_vehiculo = $("#tipo_vehiculo").val();
    const placa = $("#placa").val();
    const estado = $("#estado").val();
    const costo = $("#costo").val();
    const motivo = $("#motivo").val();
    $("#costo").removeAttr('disabled');

    if (nombre == "" || cedula == "" || telefono == "" || tipo_vehiculo == "" || placa == "" || estado == "" || costo == "" ||
        motivo == "") {

        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: 'Todos los campos son obligatorios',
            showConfirmButton: false,
            timer: 2200
        })

    } else {
        let base_url = 'http://localhost/Pos_ventaV2.0/';

        const url = base_url + "Taller/registrarParqueo";
        const frm = document.getElementById("frmParqueadero");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const resp = JSON.parse(this.responseText);
                if (resp.ok == true) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_Parqueadero').modal('hide');
                    window.location.reload();
                } else if (resp.modificado == true) {

                    Swal.fire({
                        position: 'top-end',
                        icon: 'info',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $('#nuevo_Parqueadero').modal('hide');
                    window.location.reload();
                } else {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                }

            }
        }
        $("#costo").prop('disabled', false);

    }
}
//listar parqueo
document.addEventListener("DOMContentLoaded", function() {
        let base_url = 'http://localhost/Pos_ventaV2.0/';
        $('#tableParqueadero').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" },
            dom: 'lBfrtip',
            "columnDefs": [
                { 'className': "textcenter", "targets": [7] },
                { 'className': "textcenter", "targets": [8] },
            ],
            "ajax": {
                "url": " " + base_url + "Taller/listarParqueo",
                "dataSrc": ""
            },
            "columns": [
                { "data": "id" },
                { "data": "fecha" },
                { "data": "cedula" },
                { "data": "nombre" },
                { "data": "telefono" },
                { "data": "placa" },
                { "data": "costo" },
                { "data": "pago" },
                { "data": "acciones" },


            ],
            buttons: [{
                    "extend": "copyHtml5",
                    "text": "<i class='far fa-copy'></i> Copiar",
                    "titleAttr": "Copiar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }, {
                    "extend": "excelHtml5",
                    "text": "<i class='fas fa-file-excel'></i> Excel",
                    "titleAttr": "Expotar a Excel",
                    "className": "btn btn-success",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }, {
                    "extend": "pdfHtml5",
                    "text": "<i class='fas fa-file-pdf'></i> PDF",
                    "titleAttr": "Exportar a PDF",
                    "className": "btn btn-danger",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }, {
                    "extend": "csvHtml5",
                    "text": "<i class='faa fa-file-csv'></i> CSV",
                    "titleAttr": "Eportar",
                    "className": "btn btn-secondary",
                    "exportOptions": {
                        "columns": [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                },

            ],
            "responsive": "true",
            "bDestroy": true,
            "iDisplayLength": 10,
            "order": [
                [0, "desc"]
            ]
        });


    })
    //editar lavado
function editarParqueo(id) {

    document.querySelector('.modal-header').classList.replace("headerRegister", "headerUpdate");
    document.querySelector('#btnParqueadero').classList.replace("btn-primary", "btn-info");
    document.querySelector('#btn_Text').innerHTML = "Aplicar pago";
    document.querySelector('#titleModal').innerHTML = "Registrar salida";
    document.querySelector('#frmParqueadero').reset();

    let base_url = 'http://localhost/Pos_ventaV2.0/';
    $.ajax({
        url: base_url + 'Taller/editarParqueo/' + id,
        type: "GET",
        dataType: "json",
        data: {
            id: id
        },
        success: function(resp) {

            $('#idParqueo').val(resp[0].id);
            $('#nombre').val(resp[0].nombre);
            $('#cedula').val(resp[0].cedula);
            $('#telefono').val(resp[0].telefono);
            $('#tipo_vehiculo').val(resp[0].tipo_vehiculo);
            $('#vehiculo').val(resp[0].vehiculo);
            $('#placa').val(resp[0].placa);
            $('#estado').val(resp[0].estado);
            $('#tiempo_parqueo').val(resp[0].tiempo_parqueo);
            $('#costo').val(resp[0].costo);
            $('#pago').val(resp[0].pago);
            $('#detalles').val(resp[0].detalles);
            $('#motivo').val(resp[0].motivo);
            $("#nombre").prop('disabled', true);
            $("#cedula").prop('disabled', true);
            $("#telefono").prop('disabled', true);
            $("#tipo_vehiculo").prop('disabled', true);
            $("#vehiculo").prop('disabled', true);
            $("#placa").prop('disabled', true);
            $("#estado").prop('disabled', true);
            $("#tiempo").prop('disabled', true);
            $("#costo").prop('disabled', true);
            $("#detalles").prop('disabled', true);
            $("#motivo option[value='Salida']").prop('disabled', false);
            $("#motivo option[value='Ingreso']").prop('disabled', true);
            $('#nuevo_Parqueadero').modal('show');
        }
    });
}

function verParqueo(id) {

    let base_url = 'http://localhost/Pos_ventaV2.0/';
    $.ajax({
        url: base_url + 'Taller/verParqueo/' + id,
        type: "GET",
        dataType: "json",

        success: function(resp) {

            document.querySelector("#fecha").innerHTML = resp.fecha;
            document.querySelector("#Celcedula").innerHTML = resp.cedula;
            document.querySelector("#Celnombre").innerHTML = resp.nombre;
            document.querySelector("#Celtelefono").innerHTML = resp.telefono;
            document.querySelector("#Celtipo_vehiculo").innerHTML = resp.tipo_vehiculo;
            document.querySelector("#Celvehiculo").innerHTML = resp.vehiculo;
            document.querySelector("#Celplaca").innerHTML = resp.placa;
            document.querySelector("#Celestado").innerHTML = resp.estado;
            document.querySelector("#Celtiempo_parqueo").innerHTML = resp.tiempo_parqueo;
            document.querySelector("#Celcosto").innerHTML = resp.costo;
            document.querySelector("#Celpago").innerHTML = resp.pago;
            document.querySelector("#Celdetalles").innerHTML = resp.detalles;
            document.querySelector("#Celmotivo").innerHTML = resp.motivo;

            $('#modalFormVer').modal('show');

        }
    });

}
//eliminar parqueo
function eliminarParqueo(id) {
    let base_url = 'http://localhost/Pos_ventaV2.0/';
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-danger'
        },
        buttonsStyling: false
    })
    swalWithBootstrapButtons.fire({
        title: '¿Realmente quiere eliminar el registro?',
        text: "Eliminar Registro",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, Eliminar!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Taller/deleteParqueo/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {
                    const resp = JSON.parse(this.responseText);

                    if (resp.eliminado == true) {
                        swalWithBootstrapButtons.fire(
                            'Eliminado!',
                            resp.post,
                            'success',
                            location.reload()
                        );
                    } else {
                        swalWithBootstrapButtons.fire(
                            'Cancelado!',
                            resp.msg,
                            'error'
                        );
                    }
                }
            }

        } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
        ) {
            swalWithBootstrapButtons.fire(
                'Cancelado!',
                'El registro no fue eliminado',
                'error'
            )
        }
    })
}
//filtrar nombre
function filtrarEmpleados() {
    const input = document.getElementById("buscador");
    const filter = input.value.toUpperCase();
    const select = document.getElementById("id_empleado");
    const options = select.getElementsByTagName("option");

    for (let i = 0; i < options.length; i++) {
        const text = options[i].textContent || options[i].innerText;
        if (text.toUpperCase().indexOf(filter) > -1) {
            options[i].style.display = "";
        } else {
            options[i].style.display = "none";
        }
    }
}