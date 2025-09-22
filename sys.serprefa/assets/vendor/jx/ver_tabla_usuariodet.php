<?php require_once('../../../Connections/conex.php')?>
<?php

session_start();

//$idusuar = $_SESSION['idusu'];
$idusuar = $_GET['id'];

			mysqli_set_charset($conex,'utf8');
			
			$bususu = mysqli_query($conex, "SELECT direnvio.id_direnvio, direnvio.dir_direnvio, direnvio.id_cliente, direnvio.id_pais, paisescod.nom_pais1, direnvio.id_estado, estados.estado, direnvio.id_municipio, municipios.municipio,  direnvio.est_direnvio FROM direnvio Inner Join estados ON direnvio.id_estado = estados.id_estado Inner Join municipios ON direnvio.id_municipio = municipios.id_municipio Inner Join paisescod ON paisescod.id_paisescod = direnvio.id_pais WHERE direnvio.id_cliente = '$idusuar'");
			
?>

<?php if (mysqli_num_rows($bususu)!=0){ ?>
<br>


<div class="box-body">
<div class="card-content table-responsive">
  <table class="table table-hover">
    <thead class="text-primary">
      <tr>
        <th>Dirección</th>
        <th >Acciones</th>
    </tr>
    </thead>
  <tbody>
    <?php while ($row_usuario=mysqli_fetch_array($bususu)){  ?> 
      <tr>
        <td><?php echo $row_usuario['dir_direnvio']; ?> </td>
          <td>
		  
			<button name = "edit_part" class = "btn btn-warning" data-toggle="modal" data-target="#eliminar<?php echo $row_usuario['id_direnvio']; ?>">
			<i class="ni ni-fat-remove"></i>
			</button>		  


           
            <?php include("../modal/eliminar_usuario.php");?>
          </td>                        
        </tr>
 <?php } ?>    
        </tbody>

      </table>
</div>
</div>

  <?php } else { ?>

    <div class="alert alert-info alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <strong>No hay detalles de direcciones</strong> Si desea puede agregar uno nuevo.
    </div>

<?php } ?>