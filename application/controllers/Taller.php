<?php
class Taller extends CI_Controller{

    public function __construct()
    {
        session_start(); 
        if(empty($_SESSION['activo'])){
            echo '<script>window.location.href="http://localhost/Pos_ventaV2.0/"</script>';				
       }      
        parent::__construct();
        $this->load->model('TallerModel');
        $this->load->model('DashboardModel');

    }
    //vista empleados
    public function empleado(){
        $id_user = $_SESSION[ 'id_usuario' ];
        $verificar = $this->DashboardModel->verificarPermisos( $id_user, 'empleados' );
        if ( !empty( $verificar ) || $id_user == 1 ) {
        
           $this->load->view('layouts/Templates/header_admin');
            $this->load->view('layouts/Templates/nav_admin');
            $this->load->view('layouts/Templates/body');
            $this->load->view('layouts/Taller/empleado');
            $this->load->view('layouts/Templates/footer_admin');
        } else {
            echo '<script>window.location.href="http://localhost/Pos_ventaV2.0/Errors/permisos"</script>';	
        } 
       
    }
    //vista lavadero
    public function lavadero(){
        $id_user = $_SESSION[ 'id_usuario' ];
        $verificar = $this->DashboardModel->verificarPermisos( $id_user, 'lavadero' );
        if ( !empty( $verificar ) || $id_user == 1 ) {
            
            $data['empleado'] = $this->TallerModel->getEmpleados();
            $this->load->view('layouts/Templates/header_admin');
            $this->load->view('layouts/Templates/nav_admin');
            $this->load->view('layouts/Templates/body');
            $this->load->view('layouts/Taller/Lavadero/lavadero',$data);
            $this->load->view('layouts/Templates/footer_admin');
        } else {
            echo '<script>window.location.href="http://localhost/Pos_ventaV2.0/Errors/permisos"</script>';	
        } 
    }
    //registrar empleado
    public function registrarTrabajador(){

        $id = $this->input->post('idEmpleado');
        $cedula = $this->input->post('cedula');
        $nombre = $this->input->post('nombre');
        $apellido = $this->input->post('apellido');
        $telefono = $this->input->post('telefono');
        $direccion = $this->input->post('direccion');

         if(empty($id)){
            if(empty($cedula) || empty($nombre) || empty($apellido) || empty($telefono) || empty($direccion)){

                $msg = array('ok' => false, 'post' => 'Todos los campos son obligatorios.');
            }else{

                $data = $this->TallerModel->registrarTrabajador($cedula,$nombre,$apellido,$telefono,$direccion);

                if($data == 'ok'){
                    $msg = array('ok' => true, 'post' => 'Empleado registrado exitoso.');

                }else if( $data == 'existe'){
                    $msg = array('ok' => false, 'post' => 'Ya existe un empleado con este documento.');
                }else{
                    $msg = array('ok' => false, 'post' => 'Error al registrar el usuario.');

                }
            }
        }else{

            $data = $this->TallerModel->updateEmpleado($cedula,$nombre,$apellido,$telefono,$direccion,$id);
            if($data == 'modificado'){
                $msg = array('ok' => true, 'post' => 'Empleado actualizado con exitoso.');

            }else{
                $msg = array('ok' => false, 'post' => 'Error al actualizar el usuario.');
            }
        }        
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();      

    }
    //listar empleados
    public function listar(){

        $data = $this->TallerModel->getEmpleados();
        for($i=0; $i < count($data); $i++){          
                
            $data[$i]->estado = '<span class="badge badge-success">Activo</span>';
            if($_SESSION['rol'] == 'Administrador'){
                $data[$i]->acciones = '<div>            
                <button type="button" class="btn btn-primary" onclick="editarEmpleado('.$data[$i]->id.');" title="Editar"><i class="fas fa-edit"></i></button>   
                <button type="button" class="btn btn-danger" onclick="eliminarEmpleado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
            </div>';
                            
            }else if( $_SESSION['rol'] == 'Supervisor'){
                $data[$i]->acciones = '<div>            
                <button type="button" class="btn btn-primary" onclick="editarEmpleado('.$data[$i]->id.');" title="Editar"><i class="fas fa-edit"></i></button>   
                <button type="button"  disabled="" class="btn btn-danger" onclick="eliminarEmpleado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
            }else{

                     $data[$i]->acciones = '<div>            
                <button type="button" disabled="" class="btn btn-primary" onclick="editarEmpleado('.$data[$i]->id.');" title="Editar"><i class="fas fa-edit"></i></button>   
                <button type="button" disabled="" class="btn btn-danger" onclick="eliminarEmpleado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
               </div>';      
                                           
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    //editar trabajador
    public function editar($id){
        $data = $this->TallerModel->editar($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    //eliminar empleado
    public function deleteEmpleado($id){
        $data = $this->TallerModel->eliminar($id);
        if($data == 'eliminado'){
            $data = array('eliminado' => true, 'post' => 'El empleado fue eliminado con exito.');
        }else{
            $data = array('eliminado' => false, 'post' => 'Error al eliminar el empleado.');

        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
 
    //registro de lavado
    public function registrarLavado(){
        
        $idLavado = $this->input->post('idLavado');
        $id_empleado = $this->input->post('id_empleado');
        $nombre = $this->input->post('nombre');
        $tipo_vehiculo = $this->input->post('tipo_vehiculo');
        $placa = $this->input->post('placa');
        $tipo_lavado = $this->input->post('tipo_lavado');
        $costo = $this->input->post('costo');
        $pago = $this->input->post('pago');

        if(empty($idLavado)){
                if(empty($id_empleado) || empty($tipo_vehiculo) || empty($tipo_lavado) || empty($costo)){

                    $msg = array('ok' => false, 'post' => 'Todos los campos son obligatorios.');
                }else{

                    if(empty($nombre)){
                        $nombre = "CLIENTE GENERICO";
                    }
                    if(empty($placa)){
                        $placa = "PLACA GENERICO";
                    }
                    $data = $this->TallerModel->registrarLavado($id_empleado,$nombre,$tipo_vehiculo,$placa,$tipo_lavado,$costo);

                    if($data == 'ok'){
                        $msg = array('ok' => true, 'post' => 'Lavada registrado con exito.');

                    }else{
                        $msg = array('ok' => false, 'post' => 'Error al registrar la lavada.');
                    }
                }
         }else{

                if($costo == $pago){

                    $data = $this->TallerModel->updateLavado($pago,$idLavado,$placa);
                    if($data == 'modificado'){
                        $msg = array('ok' => true, 'post' => 'Se aplico el pago con exitoso.');

                    }else{
                        $msg = array('ok' => false, 'post' => 'Error al aplicar el pago.');
                    }
                }else{
                    $msg = array('ok' => false, 'post' => 'El pago es diferente al costo del lavado.');
        
                }

        }          
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();   
    }
     //listar lavado
    public function listarLavado(){

        $data = $this->TallerModel->getLavado();
        
        for($i=0; $i < count($data); $i++){          
       
            $data[$i]->estado = '<span class="badge badge-success">Activo</span>';
            if($_SESSION['rol'] == 'Administrador'){
                if($data[$i]->pago > '0.00'){
                    $data[$i]->acciones = '<div>            
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" class="btn btn-danger" onclick="eliminarLavado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                        $data[$i]->acciones = '<div>            
                      <button type="button" class="btn btn-warning" onclick="editarLavado('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i></button>   
                      <button type="button" class="btn btn-danger" onclick="eliminarLavado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                   </div>';
                }            
                            
            }else if( $_SESSION['rol'] == 'Supervisor'  && $data[$i]->pago > '0.00'){
                if($data[$i]->pago > '0.00'){
                    $data[$i]->acciones = '<div>            
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" class="btn btn-danger" onclick="eliminarLavado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                        $data[$i]->acciones = '<div>            
                      <button type="button" class="btn btn-warning" onclick="editarLavado('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i></button>   
                      <button type="button" class="btn btn-danger" onclick="eliminarLavado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                   </div>';
                }
            }else{

                if($data[$i]->pago > '0.00'){
                    $data[$i]->acciones = '<div>            
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" disabled="" class="btn btn-danger" onclick="eliminarLavado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
            }else{
                $data[$i]->acciones = '<div>            
                <button type="button" class="btn btn-warning" onclick="editarLavado('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i></button>   
                <button type="button" disabled="" class="btn btn-danger" onclick="eliminarLavado('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
               </div>';      
                }
                  
                                           
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    //editar lavado
    public function editarLavado($id){
        $data = $this->TallerModel->editarLavado($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
        //eliminar empleado
    public function deleteLavado($id){
        $data = $this->TallerModel->eliminarLavado($id);
        if($data == 'eliminado'){
            $data = array('eliminado' => true, 'post' => 'El lavado fue eliminado con exito.');
        }else{
            $data = array('eliminado' => false, 'post' => 'Error al eliminar el lavado.');

        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
  
    //vista lavado
    public function vistaPagos(){
        $id_user = $_SESSION[ 'id_usuario' ];
        $verificar = $this->DashboardModel->verificarPermisos( $id_user, 'pagos' );
        if ( !empty( $verificar ) || $id_user == 1 ) {
           
            $data['empleado'] = $this->TallerModel->getPagoEmp();

            $this->load->view('layouts/Templates/header_admin');
            $this->load->view('layouts/Templates/nav_admin');
            $this->load->view('layouts/Templates/body');
            $this->load->view('layouts/Taller/pagos',$data);
            $this->load->view('layouts/Templates/footer_admin');
        } else {
            echo '<script>window.location.href="http://localhost/Pos_ventaV2.0/Errors/permisos"</script>';	
        } 
    }
     //obtener acumulado de pago por lavado
     
    public function obtenerPrecio(){
        $empleadoId = $this->input->post('empleadoId');
    
            // Obtén el precio desde tu modelo utilizando el empleadoId
        $precio = $this->TallerModel->obtenerPrecio($empleadoId);

        for($i = 0; $i < count($precio); $i++){
            $data = $precio[$i];           
        }

        if(!empty($data)){
            $msg = array('ok' => true,  'precio' => $data->costo, 'tabla' => $data->tabla, 'estado' => $data->estado);

        }else{
            $msg = array('ok' => false, 'post' => 'No tiene acumulados.');

        }
            // Devuelve el resultado en formato JSON
        echo json_encode($msg);
    }
    //pago realizado
    public function pagoRealizado(){

        $id_empleado = $this->input->post('id_empleado');
        $porcentaje = $this->input->post('porcentaje');
        $pago = $this->input->post('pago');
        $motivos = $this->input->post('motivos');
        $lavor = $this->input->post('lavor');

        if(empty($porcentaje) || empty($pago) || empty($motivos)){

            $msg = array('ok' => false, 'post' => 'Todos los campos son obligatorios.');
        }    
         $data = $this->TallerModel->setPago($porcentaje,$pago, $motivos,$id_empleado,$lavor );

        if($data  > 0){
            $msg = array('ok' => true, 'post' => 'Pago registrado con exito.');

        }else{
            $msg = array('ok' => false, 'post' => 'Error al registrar el pago.');

        }
        // Devuelve el resultado en formato JSON
          echo json_encode($msg, JSON_UNESCAPED_UNICODE);
          die();
    }
    //listar los pagos
    public function listarPagos(){
        $data = $this->TallerModel->getPagos();
        
        for($i=0; $i < count($data); $i++){          
                
            $data[$i]->estado = '<span class="badge badge-success">Activo</span>';           
            $data[$i]->acciones = '<div><span class="badge bg-primary">Pagado</span> </div>';           
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE); 
    }
        //eliminar empleado
    public function deletePago($id){
        $data = $this->TallerModel->eliminarPago($id);
        if($data == 'eliminado'){
            $data = array('eliminado' => true, 'post' => 'El Pago fue eliminado con exito.');
        }else{
            $data = array('eliminado' => false, 'post' => 'Error al eliminar el pago.');

        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function montallanta(){

        $id_user = $_SESSION[ 'id_usuario' ];
        $verificar = $this->DashboardModel->verificarPermisos( $id_user, 'montallantas' );
        if ( !empty( $verificar ) || $id_user == 1 ) {
           
            $data['empleado'] = $this->TallerModel->getEmpleados();
            $this->load->view('layouts/Templates/header_admin');
            $this->load->view('layouts/Templates/nav_admin');
            $this->load->view('layouts/Templates/body');
            $this->load->view('layouts/Taller/Montallanta/montallanta',$data);
            $this->load->view('layouts/Templates/footer_admin');
        } else {
            echo '<script>window.location.href="http://localhost/Pos_ventaV2.0/Errors/permisos"</script>';	
        } 
    }
     //registro de montallanta
     public function registrarMontallanta(){
        
        $idLavado = $this->input->post('idLavado');
        $id_empleado = $this->input->post('id_empleado');
        $nombre = $this->input->post('nombre');
        $tipo_vehiculo = $this->input->post('tipo_vehiculo');
        $placa = $this->input->post('placa');
        $tipo_lavado = $this->input->post('tipo_lavado');
        $costo = $this->input->post('costo');
        $pago = $this->input->post('pago');

        if(empty($idLavado)){
                if(empty($id_empleado) || empty($tipo_vehiculo) || empty($tipo_lavado) || empty($costo)){

                    $msg = array('ok' => false, 'post' => 'Todos los campos son obligatorios.');
                }else{

                    if(empty($nombre)){
                        $nombre = "CLIENTE GENERICO";
                    }
                    if(empty($placa)){
                        $placa = "PLACA GENERICO";
                    }
                    $data = $this->TallerModel->registrarMontallanta($id_empleado,$nombre,$tipo_vehiculo,$placa,$tipo_lavado,$costo);

                    if($data == 'ok'){
                        $msg = array('ok' => true, 'post' => 'Registrado con exito.');

                    }else{
                        $msg = array('ok' => false, 'post' => 'Error al registrar.');
                    }
                }
         }else{

                if($costo == $pago){

                    $data = $this->TallerModel->updateMontallanta($pago,$idLavado,$placa);
                    if($data == 'modificado'){
                        $msg = array('ok' => true, 'post' => 'Se aplico el pago con exitoso.');

                    }else{
                        $msg = array('ok' => false, 'post' => 'Error al aplicar el pago.');
                    }
                }else{
                    $msg = array('ok' => false, 'post' => 'El pago es diferente al costo.');
        
                }

        }          
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();   
    }
     //editar lavado
     public function editarmontallanta($id){

        $data = $this->TallerModel->editarMontallanta($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
        //eliminar empleado
    public function deleteMontallanta($id){
        $data = $this->TallerModel->eliminarMontallanta($id);
        if($data == 'eliminado'){
            $data = array('eliminado' => true, 'post' => 'El registro fue eliminado con exito.');
        }else{
            $data = array('eliminado' => false, 'post' => 'Error al eliminar el registro.');

        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    //listar montallanta
    public function listarMontallanta(){

        $data = $this->TallerModel->getMontallanta();
        
        for($i=0; $i < count($data); $i++){          
       
            $data[$i]->estado = '<span class="badge badge-success">Activo</span>';
            if($_SESSION['rol'] == 'Administrador'){
                if($data[$i]->pago > '0.00'){
                    $data[$i]->acciones = '<div>            
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" class="btn btn-danger" onclick="eliminarMontallanta('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                        $data[$i]->acciones = '<div>            
                      <button type="button" class="btn btn-warning" onclick="editarMontallanta('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i></button>   
                      <button type="button" class="btn btn-danger" onclick="eliminarMontallanta('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                   </div>';
                }            
                            
            }else if( $_SESSION['rol'] == 'Supervisor'  && $data[$i]->pago > '0.00'){
                if($data[$i]->pago > '0.00'){
                    $data[$i]->acciones = '<div>            
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" class="btn btn-danger" onclick="eliminarMontallanta('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                        $data[$i]->acciones = '<div>            
                      <button type="button" class="btn btn-warning" onclick="editarMontallanta('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i>Salida</button>   
                      <button type="button" class="btn btn-danger" onclick="eliminarMontallanta('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                   </div>';
                }
            }else{

                if($data[$i]->pago > '0.00'){
                    $data[$i]->acciones = '<div>            
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" disabled="" class="btn btn-danger" onclick="eliminarMontallanta('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                     $data[$i]->acciones = '<div>            
                <button type="button" class="btn btn-warning" onclick="editarMontallanta('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i>Salida</button>   
                <button type="button" disabled="" class="btn btn-danger" onclick="eliminarMontallanta('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
               </div>';   
                }
                       
                                           
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
     //vista parqueadero
    public function vistaParqueadero(){

        
        $id_user = $_SESSION[ 'id_usuario' ];
        $verificar = $this->DashboardModel->verificarPermisos( $id_user, 'parqueadero' );
        if ( !empty( $verificar ) || $id_user == 1 ) {
           
            $this->load->view('layouts/Templates/header_admin');
            $this->load->view('layouts/Templates/nav_admin');
            $this->load->view('layouts/Templates/body');
            $this->load->view('layouts/Taller/Parqueadero/parqueadero');
            $this->load->view('layouts/Templates/footer_admin');
        } else {
            echo '<script>window.location.href="http://localhost/Pos_ventaV2.0/Errors/permisos"</script>';	
        } 
    }
    //registro de parqueo
    public function registrarParqueo(){
 
        $idParqueo = $this->input->post('idParqueo');
        $nombre = $this->input->post('nombre');
        $cedula = $this->input->post('cedula');
        $telefono = $this->input->post('telefono');
        $tipo_vehiculo = $this->input->post('tipo_vehiculo');
        $vehiculo = $this->input->post('vehiculo');
        $placa = $this->input->post('placa');
        $estado = $this->input->post('estado');
        $tiempo = $this->input->post('tiempo');
        $costo = $this->input->post('costo');
        $pago = $this->input->post('pago');
        $detalles = $this->input->post('detalles');
        $motivo = $this->input->post('motivo');
        if(empty($idParqueo)){
                if(empty($nombre) || empty($cedula) || empty($telefono) || empty($tipo_vehiculo) 
                || empty($placa) || empty($estado) || empty($costo)){

                    $msg = array('ok' => false, 'post' => 'Todos los campos son obligatorios.');
                }else{

                    $dato = $this->TallerModel->validarIngreso($placa);

                    if(strtoupper($dato[0]->placa) == strtoupper($placa) && $dato[0]->motivo == 'Ingreso'  ){
                        $msg = array('ok' => false, 'post' => 'Error, Ya existe un ingreso con esta placa '.$dato[0]->placa);
        
                    }else{
                          if( empty($pago)){
                        $pago = '0.00';
                        $data = $this->TallerModel->registrarParqueo($nombre,$cedula,$telefono,$tipo_vehiculo,$vehiculo,$placa
                        ,$estado, $tiempo, $costo, $pago,$detalles,$motivo  );
                        }else{
                            $data = $this->TallerModel->registrarParqueo($nombre,$cedula,$telefono,$tipo_vehiculo,$vehiculo,$placa
                            ,$estado, $tiempo, $costo,$pago,$detalles,$motivo  );
                        }                    
                    
                        if($data == 'ok'){
                            $msg = array('ok' => true, 'post' => 'Ingreso registrado con exito.');

                        }else{
                            $msg = array('ok' => false, 'post' => 'Error al registrar.');
                        }
                    }
                
                  
                }
         }else{
   
                 if($costo == $pago){

                    $data = $this->TallerModel->updateParqueo($pago,$detalles,$motivo,$idParqueo  );
                    if($data == 'modificado'){
                        $msg = array('ok' => true, 'post' => 'Se aplico el pago con exitoso.');

                    }else{
                        $msg = array('ok' => false, 'post' => 'Error al aplicar el pago.');
                    }
                }else{
                    $msg = array('ok' => false, 'post' => 'El pago es diferente al costo.');
        
                }
            
               

        }          
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();   
    }
     //editar lavado
    public function editarParqueo($id){
        $data = $this->TallerModel->editarParqueo($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    //listar parqueo
    public function listarParqueo(){
        $data = $this->TallerModel->getParqueo();
        
        for($i=0; $i < count($data); $i++){          
       
            $data[$i]->estado = '<span class="badge badge-success">Activo</span>';
            if($_SESSION['rol'] == 'Administrador'){
                if($data[$i]->pago > '0.00' && $data[$i]->motivo == 'Salida'){
                    $data[$i]->acciones = '<div>      
                    <button type="button" class="btn btn-info" onclick="verParqueo('.$data[$i]->id.');" title="Ver"><i class="far fa-eye"></i></button>               
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" class="btn btn-danger" onclick="eliminarParqueo('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                        $data[$i]->acciones = '<div>            
                        <button type="button" class="btn btn-info" onclick="verParqueo('.$data[$i]->id.');" title="Ver"><i class="far fa-eye"></i></button>               
                      <button type="button" class="btn btn-warning" onclick="editarParqueo('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i></button>   
                      <button type="button" class="btn btn-danger" onclick="eliminarParqueo('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                   </div>';
                }            
                            
            }else if( $_SESSION['rol'] == 'Supervisor'  && $data[$i]->pago > '0.00'){
                if($data[$i]->pago > '0.00' && $data[$i]->motivo == 'Salida'){
                    $data[$i]->acciones = '<div>            
                    <button type="button" class="btn btn-info" onclick="verParqueo('.$data[$i]->id.');" title="Ver"><i class="far fa-eye"></i></button>               
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" class="btn btn-danger" onclick="eliminarParqueo('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                        $data[$i]->acciones = '<div> 
                        <button type="button" class="btn btn-info" onclick="verParqueo('.$data[$i]->id.');" title="Ver"><i class="far fa-eye"></i></button>                   
                      <button type="button" class="btn btn-warning" onclick="editarParqueo('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i></button>   
                      <button type="button" class="btn btn-danger" onclick="eliminarParqueo('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                   </div>';
                }
            }else{

                if($data[$i]->pago > '0.00' && $data[$i]->motivo == 'Salida'){
                    $data[$i]->acciones = '<div>            
                    <button type="button" class="btn btn-info" onclick="verParqueo('.$data[$i]->id.');" title="Ver"><i class="far fa-eye"></i></button>               
                    <span class="badge bg-primary">Pagado</span>
                    <button type="button" disabled="" class="btn btn-danger" onclick="eliminarParqueo('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
                </div>';
                }else{
                     $data[$i]->acciones = '<div>       
                     <button type="button" class="btn btn-info" onclick="verParqueo('.$data[$i]->id.');" title="Ver"><i class="far fa-eye"></i></button>               
                <button type="button" class="btn btn-warning" onclick="editarParqueo('.$data[$i]->id.');" title="Salida del lavadero"><i class="fas fa-check"></i></button>   
                <button type="button" disabled="" class="btn btn-danger" onclick="eliminarParqueo('.$data[$i]->id.');" title="Eliminar"><i class="far fa-trash-alt"></i></button>            
               </div>';      
                }
                    
                                           
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);

    }
    //ver mas detalles parqueo
    public function verParqueo($id){
        $data = $this->TallerModel->verParqueo($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
         //eliminar empleado
    public function deleteParqueo($id){
        $data = $this->TallerModel->eliminarParqueo($id);
        if($data == 'eliminado'){
            $data = array('eliminado' => true, 'post' => 'El registro fue eliminado con exito.');
        }else{
            $data = array('eliminado' => false, 'post' => 'Error al eliminar el registro.');

        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    
}

?>