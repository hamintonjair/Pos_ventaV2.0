<main class='app-content'>
    <div class='app-title'>
        <div>
            <h1><i class='fas fa-box'></i> Montallantas <small>Sistema de ventas</small>
                <button class="btn btn-primary" type="button" onclick="RegistrarPago();" data-toggle="modal"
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
                        <table class='table table-light table-hover table-bordered' id='tableMontallanta'>
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Fecha de ingreso</th>
                                    <th>Empleado</th>
                                    <th>Cliente</th>
                                    <th>Tipo de vehículo</th>
                                    <th>Placa</th>
                                    <th>Descripción</th>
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
    <div class='modal fade' id='nuevo_lavadero' tabindex='-1' role='dialog' aria-labelledby='modelTitleId'
        aria-hidden='true'>
        <div class='modal-dialog modal-lg' role='document'>
            <div class='modal-content'>
                <div class='modal-header headerRegister'>
                    <h5 class='modal-title' id='titleModal'>Nuevo trabajador</h5>
                    <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                        <span aria-hidden='true'>&times;
                        </span>
                    </button>
                </div>
                <div class='modal-body'>
                    <form method='post' id='frmLavadero' autocomplete="off">
                        <input type='hidden' id='idLavado' name='idLavado' value=''>
                        <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son
                            obligatorios.</p>
                        <div class='row'>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='cliente'>Asignar empleado(<font color="red">*</font>)</label>
                                    <select class="form-control selectpicker" id="id_empleado" name="id_empleado">
                                        <option selected="selected">Seleccionar..</option>
                                        <?php foreach ($empleado as $row){ ?>
                                        <option value="<?php echo $row->id; ?>"><?php echo $row->nombre; ?>
                                        </option>
                                        <?php }; ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='nombre'>Cliente</label>
                                    <input type='text' name='nombre' id='nombre' class='form-control valid validText'
                                        placeholder='Nombre del cliente' aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='tipo'>Tipo de vehículo(<font color="red">*</font>)</label>
                                    <select id="tipo_vehiculo" class="form-control" name="tipo_vehiculo">
                                        <option selected="selected">Seleccionar..</option>
                                        <option value="Motocicleta">Motocicleta</option>
                                        <option value="Carro">Carro</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='telefono'>Placa</label>
                                    <input type='text' name='placa' id='placa' class='form-control '
                                        placeholder='Placa' aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-8'>
                                <label for='my-textarea'>Detalles del ingreso(<font color="red">*</font>)</label>
                                <div class="form-group">
                                    <textarea id="tipo_lavado" class="form-control valid validText" name="tipo_lavado"
                                        rows="3" placeholder="Descripción del trabajo que se va ha realizar"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class='row'>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='telefono'>Costo(<font color="red">*</font>)</label>
                                    <input type='number' name='costo' id='costo'
                                        class='form-control valid validNumber' placeholder='Valor del lavado'
                                        aria-describedby='helpId'>
                                </div>
                            </div>
                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label for='confirmar'>Valor pagado(<font color="red">*</font>)</label>
                                    <input type='number' name='pago' id='pago' class='form-control valid validNumber'
                                        placeholder='Cobro' aria-describedby='helpId' disabled>
                                </div>
                            </div>
                        </div>
                        <div class='modal-footer'>
                            <button id='btnLavado' type='button' class='btn btn-primary'
                                onclick="registrarMontallanta(event);"><span id='btn_Text'>
                                    Registrar</span></button>
                            <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>