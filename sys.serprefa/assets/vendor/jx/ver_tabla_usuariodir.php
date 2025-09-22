<?php require_once('../../../Connections/conex.php')?>
<?php
	$query_usuario= "SELECT direnvio.id_direnvio, direnvio.dir_direnvio, direnvio.id_cliente, direnvio.id_pais, paisescod.nom_pais1, direnvio.id_estado, estados.estado, direnvio.id_municipio, municipios.municipio,  direnvio.est_direnvio FROM direnvio Inner Join estados ON direnvio.id_estado = estados.id_estado Inner Join municipios ON direnvio.id_municipio = municipios.id_municipio Inner Join paisescod ON paisescod.id_paisescod = direnvio.id_pais";
$usuario= mysqli_query($conex, $query_usuario) or die(mysqli_error());
$row_usuario= mysqli_fetch_assoc($usuario);
$totalRows_usuario= mysqli_num_rows($usuario);
?>

<?php if ($totalRows_usuario == 0) { // Show if recordset empty ?>
 <br><br>
    <div class="alert alert-info alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <strong>No hay detalles de direcciones</strong> Si desea puede agregar uno nuevo.
    </div>

  <?php } // Show if recordset empty ?>
  <?php if ($totalRows_usuario > 0) { // Show if recordset not empty ?>

</div>
<div class="box-body">
<div class="card-content table-responsive">
  <table class="table table-hover">
    <thead class="text-primary">
      <tr>
        <th>Dirección</th>
        <th>País</th>
        <th>Estado</th>
        <th >Municipio</th>
        <th >Acciones</th>
    </tr>
    </thead>
  <tbody>
    <?php do {  ?> 
      <tr>
        <td><?php echo $row_usuario['dir_direnvio']; ?> </td>
        <td><?php echo $row_usuario['nom_pais1']; ?></td>
		<td><?php echo $row_usuario['estado']; ?></td>
		<td><?php echo $row_usuario['municipio']; ?></td>
          <td>

            <a class="btn btn-danger btn-sm fun"  data-toggle="modal" data-target="#eliminar<?php echo $row_usuario['id_direnvio']; ?>">
              <span class="glyphicon glyphicon-trash"></span>
            </a>
           
            <?php include("../modal/eliminar_usuario.php");?>
          </td>                        
        </tr>
 <?php } while ($row_usuario = mysqli_fetch_assoc($usuario)); ?>    
        </tbody>

      </table>
</div>
<script>
$(document).ready(function() {
    
if ( $.fn.dataTable.isDataTable( '#example1' ) ) {
table = $('#example1').DataTable( );
 paging: true
 responsive: true
}
else {
table =  $('#example1').DataTable({
  "language":{
   "lengthMenu":"Mostrar _MENU_ registros por página.",
   "zeroRecords": "Lo sentimos. No se encontraron registros.",
         "info": "Mostrando página _PAGE_ de _PAGES_",
         "infoEmpty": "No hay registros aún.",
         "infoFiltered": "(filtrados de un total de _MAX_ registros)",
         "search" : "Búsqueda",
         "LoadingRecords": "Cargando ...",
         "Processing": "Procesando...",
         "SearchPlaceholder": "Comience a teclear...",
         "paginate": {
 "previous": "Anterior",
 "next": "Siguiente",
 }
  }


 });
}

});
</script>
 <?php } // Show if recordset not empty ?>