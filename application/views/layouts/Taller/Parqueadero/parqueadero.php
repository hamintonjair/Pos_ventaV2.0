<main class='app-content'>
    <div class='app-title'>
        <div>
            <h1><i class='fas fa-box'></i> Parqueadero <small>Sistema de ventas</small>
                <button class="btn btn-primary" type="button" onclick="RegistrarParqueadero();" data-toggle="modal"
                    class="fa-solid fa-circle-plus">Registro de entrada</button>
            </h1>
        </div>
        <ul class='app-breadcrumb breadcrumb'>
            <li class='breadcrumb-item'><i class='fa fa-home fa-lg'></i></li>
            <li class='breadcrumb-item'><a href='<?php echo base_url(); ?>dashboard'>Ir a dashboard
                    <small>Sistema de ventas</small></a></li>
        </ul>
    </div>

    <div class='row'>
        <div class='col-md-12'>
            <div class='tile'>
                <div class='tile-body'>
                    <div class='table-responsive'>
                        <table class='table table-light table-hover table-bordered' id='tableParqueadero'>
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Fecha de ingreso</th>
                                    <th>Cédula</th>
                                    <th>Cliente</th>
                                    <th>Teléfono</th>
                                    <th>Placa</th>
                                    <th>Costo</th>
                                    <th>V. pagado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class='modal fade' id='nuevo_Parqueadero' tabindex='-1' role='dialog' aria-labelledby='modelTitleId'
        aria-hidden='true'>
        <div class='modal-dialog modal-lg' role='document'>
            <div class='modal-content'>
                <div class='modal-header headerRegister'>
                    <h5 class='modal-title' id='titleModal'>Ingreso de parqueo</h5>
                    <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                        <span aria-hidden='true'>&times;
                        </span>
                    </button>
                </div>
                <div class='modal-body'>
                    <form method='post' id='frmParqueadero' autocomplete="off">
                        <input type='hidden' id='idParqueo' name='idParqueo' value=''>
                        <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son
                            obligatorios.</p>
                        <div class='row'>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='nombre'>Cliente(<font color="red">*</font>)</label>
                                    <input type='text' name='nombre' id='nombre' class='form-control valid validText'
                                        placeholder='Nombre del cliente' aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='cedula'>Cédula(<font color="red">*</font>)</label>
                                    <input type='number' name='cedula' id='cedula'
                                        class='form-control valid validNumber' placeholder='Cédula del cliente'
                                        aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='telefono'>Teléfono(<font color="red">*</font>)</label>
                                    <input type='number' name='telefono' id='telefono'
                                        class='form-control valid validNumber' placeholder='Teléfono del cliente'
                                        aria-describedby='helpId'>
                                </div>
                            </div>

                        </div>
                        <div class='row'>
                            <div class='col-md-3'>
                                <div class='form-group'>
                                    <label for='tipo'>Tipo de vehículo(<font color="red">*</font>)</label>
                                    <select id="tipo_vehiculo" class="form-control" name="tipo_vehiculo">
                                        <option selected="selected">Seleccionar..</option>
                                        <option value="Motocicleta">Motocicleta</option>
                                        <option value="Carro">Carro</option>
                                    </select>
                                </div>
                            </div>
                            <div class='col-md-3'>
                                <div class='form-group'>
                                    <label for='vehiculo'>Vehículo(<font color="red">*</font>)</label>
                                    <input type='text' name='vehiculo' id='vehiculo'
                                        class='form-control valid validText' placeholder='Taxi, Camión, Buseta'
                                        aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-3'>
                                <div class='form-group'>
                                    <label for='telefono'>Placa(<font color="red">*</font>)</label>
                                    <input type='text' name='placa' id='placa' class='form-control ' placeholder='Placa'
                                        aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-3'>
                                <div class='form-group'>
                                    <label for='estado'>Estado del vehículo(<font color="red">*</font>)</label>
                                    <select id="estado" class="form-control" name="estado">
                                        <option selected="selected">Seleccionar..</option>
                                        <option value="Bueno">Bueno</option>
                                        <option value="Regular">Regular</option>
                                        <option value="No Aplica">No Aplica</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-md-3'>
                                <div class='form-group'>
                                    <label for='tiempo'>Tiempo de parqueo(<font color="red">*</font>)</label>
                                    <select id="tiempo" class="form-control" name="tiempo">
                                        <option selected="selected">Seleccionar..</option>
                                        <option value="Una Hora">Una Hora</option>
                                        <option value="Dos Horas">Dos Horas</option>
                                        <option value="24 Horas">24 Horas</option>
                                        <option value="Tres Dias">Tres Días</option>
                                        <option value="Una Semana">Una Semana</option>
                                        <option value="Quince Dias">Quince Días</option>
                                        <option value="Un Mes">Un Mes</option>
                                        <option value="Dos Meses">Dos Meses</option>
                                        <option value="Tres Meses">Tres Meses</option>
                                    </select>
                                </div>
                            </div>
                            <div class='col-md-2'>
                                <div class='form-group'>
                                    <label for='costo'>Costo(<font color="red">*</font>)</label>
                                    <input type='number' name='costo' id='costo' class='form-control valid validNumber'
                                        placeholder='Valor' aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-2'>
                                <div class='form-group'>
                                    <label for='confirmar'>Pago</label>
                                    <input type='number' name='pago' id='pago' class='form-control valid validNumber'
                                        placeholder='Cobro' aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-2'>
                                <div class='form-group'>
                                    <label for='motivo'>Motivo(<font color="red">*</font>)</label>
                                    <select id="motivo" class="form-control" name="motivo">
                                        <option selected="selected">Seleccionar..</option>
                                        <option value="Ingreso">Ingreso</option>
                                        <option value="Salida">Salida</option>
                                    </select>
                                </div>
                            </div>
                            <div class='col-md-3'>
                                <label for='my-textarea'>Detalles</label>
                                <div class="form-group">
                                    <textarea id="detalles" class="form-control " name="detalles" rows="3"
                                        placeholder="Observación adicional del ingreso."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class='modal-footer'>
                            <button id='btnParqueadero' type='button' class='btn btn-primary'
                                onclick="RegistrarParqueo(event);"><span id='btn_Text'>
                                    Registrar</span></button>
                            <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal ver usuarios-->
    <div class="modal fade" id="modalFormVer" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header header-primary">
                    <h5 class="modal-title" id="titleModal">Datos del parqueo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tbody>
                        <tr>
                                <td>Fecha registro:</td>
                                <td id="fecha">2023-04-12</td>
                            </tr>
                            <tr>
                                <td>Identificación:</td>
                                <td id="Celcedula">654654654</td>
                            </tr>
                            <tr>
                                <td>Nombres y Apellidos:</td>
                                <td id="Celnombre">Jacob</td>
                            </tr>
                            <tr>
                                <td>Teléfono:</td>
                                <td id="Celtelefono">555555</td>
                            </tr>
                            <tr>
                                <td>Tipo de vehículo:</td>
                                <td id="Celtipo_vehiculo">Motocicleta</td>
                            </tr>
                            <tr>
                                <td>Vehículo:</td>
                                <td id="Celvehiculo">yamaha</td>
                            </tr>
                            <tr>
                                <td>Placa:</td>
                                <td id="Celplaca">GTR-24</td>
                            </tr>
                            <tr>
                                <td>Estado:</td>
                                <td id="Celestado">Larry</td>
                            </tr>
                            <tr>
                                <td>Tiempo de parqueo:</td>
                                <td id="Celtiempo_parqueo">Larry</td>
                            </tr>
                            <tr>
                                <td>Costo:</td>
                                <td id="Celcosto">yamaha</td>
                            </tr>
                            <tr>
                                <td>Pago</td>
                                <td id="Celpago">GTR-24</td>
                            </tr>
                            <tr>
                                <td>Motivo:</td>
                                <td id="Celmotivo">Larry</td>
                            </tr>                           
                            <tr>
                                <td>Detalles:</td>
                                <td id="Celdetalles">Larry</td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</main>