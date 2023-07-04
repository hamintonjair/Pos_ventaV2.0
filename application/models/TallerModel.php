<?php 

class TallerModel extends CI_Model{

    public function __construct()
    {
       parent::__construct();
    }
    //registrar empleados

   public function registrarTrabajador($cedula,$nombre,$apellido,$telefono,$direccion){

         $data = array(
               'cedula' => $cedula,
               'nombre' => $nombre,
               'apellidos'  => $apellido,
               'telefono' => $telefono,
               'direccion' => $direccion,
         );
         $this->db->select('*');
         $this->db->from('empleado');
         $this->db->where('cedula',$cedula);
         $resul = $this->db->get()->result();

         if(empty($resul)){
            $this->db->insert('empleado', $data);
            $resul = $this->db->affected_rows();

            if($resul > 0){
               $result = 'ok';
            }else{
               $result = 'error';
            }
         }else{
            $result = 'existe';
         }
      return $result;
   }
      //listar empleador
   public function getEmpleados(){
      $this->db->select('*');
      $this->db->from('empleado');
      return $this->db->get()->result();
   }
    //editar
   public function editar($id){
      $this->db->select('*');
      $this->db->from('empleado');
      $this->db->where('id',$id);
      return $this->db->get()->result();
    }
   //actuaizar empleado
   public function updateEmpleado($cedula,$nombre,$apellido,$telefono,$direccion,$id){

      $this->db->where('id',$id);
         $data = array(
            'cedula' => $cedula,
            'nombre' => $nombre,
            'apellidos'  => $apellido,
            'telefono' => $telefono,
            'direccion' => $direccion,
          );      
 
         $this->db->update('empleado', $data);
         $resul = $this->db->affected_rows();

            if($resul > 0){
               $result = 'modificado';
            }else{
               $result = 'error';
            }  
         return $result;
   }
   //eliminar empleado
   public function eliminar($id){
      $this->db->where('id', $id);
      $this->db->delete('empleado');

      $result = $this->db->affected_rows();

         if($result > 0){
            $result = 'eliminado';
         }else{
            $result = 'error';
         }

         return $result;
   }
   //registro de lavado
   public function registrarLavado($id_empleado,$nombre,$tipo_vehiculo,$placa,$tipo_lavado,$costo){
   
      $data = array(
         'empleado' => $id_empleado,
         'cliente' => $nombre,
         'vehiculo'  => $tipo_vehiculo,
         'placa' => $placa,
         'tipo_lavado' => $tipo_lavado,
         'costo' => $costo,
      );   
  
         $this->db->insert('detalle_lavado', $data);
         $resul = $this->db->affected_rows();

         if($resul > 0){
            $result = 'ok';
         }else{
            $result = 'error';
         }
       return $result;
   }
  //listar empleador por lavado
   public function getLavado(){
      $this->db->select('d.*, e.nombre');
      $this->db->from('detalle_lavado d');
      $this->db->join('empleado e', 'd.empleado = e.id');
      $this->db->where('e.estado', 1);
      return $this->db->get()->result();
   }
   //editar lavado
   public function editarLavado($id){

      $this->db->select('*');
      $this->db->from('detalle_lavado');
      $this->db->where('id',$id);
      return $this->db->get()->result();
   }
   //actualizar pago del lavado
   public function updateLavado($pago, $id, $placa){
    
      $this->db->where('id',$id);
      $this->db->where('estado',1);

         $data = array(
              'pago' => $pago,
              'estado' => 0,

             );      
 
         $this->db->update('detalle_lavado', $data);
         $resul = $this->db->affected_rows();

            if($resul > 0){
               $result = 'modificado';
            }else{
               $result = 'error';
            }  
         return $result;
   }
 
   //eliminar lavado
   public function eliminarLavado($id){
      $this->db->where('id', $id);
      $this->db->delete('detalle_lavado');

      $result = $this->db->affected_rows();

         if($result > 0){
            $result = 'eliminado';
         }else{
            $result = 'error';
         }

         return $result;
   }
          //registro de lavado
   public function registrarMontallanta($id_empleado,$nombre,$tipo_vehiculo,$placa,$tipo_lavado,$costo){
   
      $data = array(
         'empleado' => $id_empleado,
         'cliente' => $nombre,
         'vehiculo'  => $tipo_vehiculo,
         'placa' => $placa,
         'tipo' => $tipo_lavado,
         'costo' => $costo,
      );   
  
         $this->db->insert('detalle_montallanta', $data);
         $resul = $this->db->affected_rows();

         if($resul > 0){
            $result = 'ok';
         }else{
            $result = 'error';
         }
       return $result;
   }
    //listar empleador por montallanta
   public function getMontallanta(){
      $this->db->select('d.*, e.nombre');
      $this->db->from('detalle_montallanta d');
      $this->db->join('empleado e', 'd.empleado = e.id');
      $this->db->where('e.estado', 1);
      return $this->db->get()->result();
   }
   //editar
   public function editarMontallanta($id){
      $this->db->select('*');
      $this->db->from('detalle_montallanta');
      $this->db->where('id',$id);

      return $this->db->get()->result();
   }
   //actualizar pago del lavado
   public function updateMontallanta($pago, $id, $placa){
    
      $this->db->where('id',$id);
      $this->db->where('estado',1);

         $data = array(
              'pago' => $pago,
              'estado' => 0,

             );      
 
         $this->db->update('detalle_montallanta', $data);
         $resul = $this->db->affected_rows();

            if($resul > 0){
               $result = 'modificado';
            }else{
               $result = 'error';
            }  
         return $result;
   }
 
   //eliminar lavado
   public function eliminarMontallanta($id){
      $this->db->where('id', $id);
      $this->db->delete('detalle_montallanta');

      $result = $this->db->affected_rows();

         if($result > 0){
            $result = 'eliminado';
         }else{
            $result = 'error';
         }

         return $result;
   }
   //acumulados para el pago
   public function getPagoEmp(){
      $this->db->select('id,nombre');
      $this->db->from('empleado');
      $this->db->where('estado', 1);
      return $this->db->get()->result();
   }
   //obtener acumulados por empleados
   public function obtenerPrecio($idEmpleado){
   
      $this->db->select_sum('costo');
      $this->db->select('tabla, estado');
      $this->db->from('detalle_lavado');
      $this->db->where('empleado', $idEmpleado);
      $this->db->where('estado', 0);
      $result = $this->db->get()->result();

      if($result[0]->tabla == null ){
         $this->db->select_sum('costo');
         $this->db->select('tabla,estado');
         $this->db->from('detalle_montallanta');
         $this->db->where('empleado', $idEmpleado);
         $this->db->where('estado', 0);
         $result = $this->db->get()->result();
      }
      return $result;

   }
   //registrar pago a empleado por lavados
   public function setPago($porcentaje,$pago,$motivos,$id_empleado,$lavor){

      $data = array(
         'id_empleado' =>$id_empleado,
         'valor' =>$pago,
         'motivo' => $motivos,
      );
      if($lavor == 'montallanta'){
         $this->db->where('empleado',$id_empleado);
   
            $datas = array(
                 'estado' => 3,   
                );      
    
            $this->db->update('detalle_montallanta', $datas);
      }
      if($lavor == 'lavadero'){
         $this->db->where('empleado',$id_empleado);
   
         $dato = array(
              'estado' => 3,   
             );      
 
         $this->db->update('detalle_lavado', $dato);
      }
      $this->db->insert('pago_lavadero' ,$data);
      return $this->db->affected_rows();
   }
   //listar empleador
   public function getPagos(){

      $this->db->select('p.*, e.nombre, e.cedula');
      $this->db->from('pago_lavadero p');
      $this->db->join('empleado e', 'p.id_empleado = e.id');
      $this->db->where('e.estado', 1);
      return $this->db->get()->result();
   }
    //eliminar pago
   public function eliminarPago($id){
      $this->db->where('id', $id);
      $this->db->delete('pago_lavadero');

      $result = $this->db->affected_rows();

         if($result > 0){
            $result = 'eliminado';
         }else{
            $result = 'error';
         }

         return $result;
   }
  //registro de parqueadero
   public function registrarParqueo($nombre,$cedula,$telefono,$tipo_vehiculo,$vehiculo,$placa
      ,$estado, $tiempo, $costo ,$pago,$detalles,$motivo){
   
      $data = array(
         'nombre' => $nombre,
         'cedula' => $cedula,
         'telefono'  => $telefono,
         'tipo_vehiculo' => $tipo_vehiculo,
         'vehiculo' => $vehiculo,
         'placa' => $placa,
         'estado'  => $estado,
         'tiempo_parqueo' => $tiempo,
         'costo' => $costo,
         'pago' => $pago,
         'detalles' => $detalles,
         'motivo' => $motivo,
      );     
         $this->db->insert('parqueadero', $data);
         $resul = $this->db->affected_rows();

         if($resul > 0){
            $result = 'ok';
         }else{
            $result = 'error';
         }
       return $result;
   }
   //seleccionar todos los parqueos
   public function getParqueo(){
      $this->db->select('*');
      $this->db->from('parqueadero');
      return $this->db->get()->result();
   }
      //editar lavado
   public function editarParqueo($id){
         $this->db->select('*');
         $this->db->from('parqueadero');
         $this->db->where('id',$id);
         return $this->db->get()->result();
   }
     //actualizar salida de parqueo
   public function updateParqueo($pago,$detalles,$motivo,$id){
    
      $this->db->where('id',$id);

      $data = array(
       
         'pago' => $pago,
         'detalles' => $detalles,
         'motivo' => $motivo,
      );      
 
         $this->db->update('parqueadero', $data);
         $resul = $this->db->affected_rows();

            if($resul > 0){
               $result = 'modificado';
            }else{
               $result = 'error';
            }  
         return $result;
   }
   //ver detalle parqueo
   public function verParqueo($id){
      $this->db->select('*');
      $this->db->from('parqueadero');
      $this->db->where('id',$id);

      $resultados = $this->db->get();
      if($resultados->num_rows() > 0)
      {
         return $resultados->row();
      }	
   }
      //eliminar parqueo
   public function eliminarParqueo($id){
      $this->db->where('id', $id);
      $this->db->delete('parqueadero');

      $result = $this->db->affected_rows();

         if($result > 0){
            $result = 'eliminado';
         }else{
            $result = 'error';
         }

         return $result;
   }

   //validar ingreso al parqueo
   public function validarIngreso($placa){
      $this->db->select('motivo,placa');
      $this->db->from('parqueadero');
      $this->db->where('placa',$placa);
      return $this->db->get()->result();
   }
}


        






        