<?php require_once('../../../Connections/conex.php')?>
<?php

session_start();

//$idusuar = $_SESSION['idusu'];
$idusuar = $_GET['id'];

			mysqli_set_charset($conex,'utf8');
			
			$buscont = mysqli_query($conex, "SELECT id_percontacto, id_cliente, nom_percontacto, ape_percontacto, mov1_percontacto, mov2_percontacto, ema_percontacto, est_percontacto FROM percontacto WHERE id_cliente = '$idusuar'");
			
			
?>

<?php if (mysqli_num_rows($buscont)!=0){ ?>
<br>


<div class="box-body">
<div class="card-content table-responsive">
  <table class="table table-hover">
    <thead class="text-primary">
      <tr>
        <th>Nombre</th>
        <th>Apellido</th>		
        <th >Acciones</th>
    </tr>
    </thead>
  <tbody>
    <?php while ($row_cont=mysqli_fetch_array($buscont)){  ?> 
      <tr>
        <td><?php echo $row_cont['nom_percontacto']; ?> </td>
		<td><?php echo $row_cont['ape_percontacto']; ?> </td>
          <td>
		  
			<button name = "edit_partt" class = "btn btn-warning" data-toggle="modal" data-target="#eliminarr<?php echo $row_cont['id_percontacto']; ?>">
			<i class="ni ni-fat-remove"></i>
			</button>		  


           
            <?php include("../modal/eliminar_contacto.php");?>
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
      <strong>No hay detalles de personas contacto</strong> Si desea puede agregar uno nuevo.
    </div>

<?php } ?>