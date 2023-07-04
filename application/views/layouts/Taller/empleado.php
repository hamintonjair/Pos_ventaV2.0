<main class='app-content'>
    <div class='app-title'>
        <div>
            <h1><i class='fas fa-box'></i> Empleados <small>Sistema de ventas</small>
            <?php if( $_SESSION['rol'] == 'Administrador' ){?>
                <button class="btn btn-primary" type="button" onclick="openModalTrabajador();" data-toggle="modal"
                    class="fa-solid fa-circle-plus">Nuevo</button>               
                    <?php }else if($_SESSION['rol'] == 'Supervisor'){ ?>
                        <button class="btn btn-primary" type="button" onclick="openModalTrabajador();" data-toggle="modal"
                    class="fa-solid fa-circle-plus">Nuevo</button>   
                    <?php }; ?>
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
                        <table class='table table-light table-hover table-bordered' id='tableTrabajador'>
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Fecha de registro</th>
                                    <th>Cédula</th>
                                    <th>Nombre</th>
                                    <th>apellidos</th>
                                    <th>Teléfono</th>
                                    <th>Dirección</th>                                  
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
    <div class='modal fade' id='nuevo_trabajador' tabindex='-1' role='dialog' aria-labelledby='modelTitleId'
        aria-hidden='true'>
        <div class='modal-dialog' role='document'>
            <div class='modal-content'>
                <div class='modal-header headerRegister'>
                    <h5 class='modal-title' id='titleModal'>Nuevo trabajador</h5>
                    <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                        <span aria-hidden='true'>&times;
                        </span>
                    </button>
                </div>
                <div class='modal-body'>
                <form method='post' id='frmEmpleado' autocomplete="off">
                <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son
                            obligatorios.</p>
                        <input type='hidden' id='idEmpleado' name='idEmpleado' value=''>
                        <div class='form-group'>
                            <label for='cliente'>Cédula(<font color="red">*</font>)</label>
                            <input type='text' name='cedula' id='cedula' class='form-control valid validNumber' placeholder='Identificación'
                                aria-describedby='helpId'>
                        </div>
                        <div class='form-group'>
                            <label for='nombre'>Nombre(<font color="red">*</font>)</label>
                            <input type='text' name='nombre' id='nombre' class='form-control valid validText'
                                placeholder='Nombre' aria-describedby='helpId'>
                        </div>       
                        <div class='form-group'>
                            <label for='apellido'>Apellidos(<font color="red">*</font>)</label>
                            <input type='text' name='apellido' id='apellido' class='form-control valid validText'
                                placeholder='Apellidos' aria-describedby='helpId'>
                        </div>                  
                        <div class='form-group'>
                                <label for='telefono'>Teléfono(<font color="red">*</font>)</label>
                             <input type='number' name='telefono' id='telefono' class='form-control valid validNumber'
                                       placeholder='Teléfono' aria-describedby='helpId'>
                        </div>                         
                         <div class='form-group'>
                             <label for='confirmar'>Dirección(<font color="red">*</font>)</label>
                                <input type='direccion' name='direccion' id='direccion' class='form-control'
                                   placeholder='Dirección' aria-describedby='helpId'>
                            </div>
                        </div>                                             
                        <div class='modal-footer'>
                            <button id='btnActionForm' type='button' class='btn btn-primary' onclick="registrarTrabajador(event);"><span id='btnText'>
                                    Registrar</span></button>
                            <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</main>