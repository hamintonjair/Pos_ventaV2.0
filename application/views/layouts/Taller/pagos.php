<main class='app-content'>
    <div class='app-title'>
        <div>
            <h1><i class='fas fa-box'></i>Pagos a empleados -<small>Sistema de ventas</small>
                <button class="btn btn-primary" type="button" onclick="openModalPago();" data-toggle="modal"
                    class="fa-solid fa-circle-plus">Pagar</button>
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
                        <table class='table table-light table-hover table-bordered' id='tablePagos'>
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Fecha</th>
                                    <th>Cédula</th>
                                    <th>Nombre</th>
                                    <th>Pago</th>
                                    <th>Motivos</th>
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
    <div class='modal fade' id='nuevo_pago' tabindex='-1' role='dialog' aria-labelledby='modelTitleId'
        aria-hidden='true'>
        <div class='modal-dialog' role='document'>
            <div class='modal-content'>
                <div class='modal-header headerRegister'>
                    <h5 class='modal-title' id='titleModal'>Nuevo pago</h5>
                    <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                        <span aria-hidden='true'>&times;
                        </span>
                    </button>
                </div>
                <div class='modal-body'>
                    <form method='post' id='frmPago' autocomplete="off">
                        <p class="text-primary">Los campos con asterisco (<span class="required">*</span>) son
                            obligatorios.</p>
                        <div class='form-group'>
                            <label for='cliente'>Pago a empleado(<font color="red">*</font>)</label>
                            <input type="text" id="buscador" class="form-control" placeholder="Buscar empleado..."
                                oninput="filtrarEmpleados()">
                            <select class="form-control" id="id_empleado" name="id_empleado">
                                <option value="">Seleccionar..</option>
                                <?php foreach ($empleado as $row){ ?>
                                <option value="<?php echo $row->id; ?>"><?php echo $row->nombre; ?>
                                </option>
                                <?php }; ?>
                            </select>
                        </div>
                        <div class='form-group'>
                            <label for='lavor'>Área de lavor(<font color="red">*</font>)</label>
                            <input type='text' name='lavor' id='lavor' class='form-control'
                                placeholder='lavor realizado' aria-describedby='helpId' readonly>
                        </div>
                        <div class='form-group'>
                            <label for='acomulado'>Valor acomulado(<font color="red">*</font>)</label>
                            <input type='number' name='acomulado' id='acomulado' class='form-control'
                                placeholder='Acomulado' aria-describedby='helpId' readonly>
                        </div>
                        <label for='porcentaje'>Porcentaje de pago(<font color="red">*</font>)</label>
                        <div class="form-group">
                            <select id="porcentaje" class="form-control" name="">
                                <option selected="selected">Seleccionar..</option>
                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="30">30</option>
                                <option value="40">40</option>
                                <option value="50">50</option>
                                <option value="60">60</option>
                                <option value="70">70</option>
                                <option value="80">80</option>
                                <option value="90">90</option>
                                <option value="100">100</option>
                                <!-- 3246691171 tigo -->
                            </select>
                        </div>
                        <div class='form-group'>
                            <label for='pago'>Valor a pagar</label>
                            <input type='number' name='pago' id='pago' class='form-control valid validNumber'
                                placeholder='Valor a pagar' aria-describedby='helpId' readonly>
                        </div>
                        <div class='col-md-12'>
                            <label for='my-textarea'>Motivos del pago(<font color="red">*</font>)</label>
                            <div class="form-group">
                                <textarea id="motivos" class="form-control valid validText" name="motivos" rows="3"
                                    placeholder="Motivos por el cual se realiza el pago"></textarea>
                            </div>
                        </div>

                        <div class='modal-footer'>
                            <button id='btnPago' type='button' class='btn btn-primary'
                                onclick="registrarPago(event);"><span id='btnText'>
                                    Pagar</span></button>
                            <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</main>