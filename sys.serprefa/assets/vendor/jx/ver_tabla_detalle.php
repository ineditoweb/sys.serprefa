<?php require_once('../../../Connections/conex.php')?>
<?php

session_start();

$ifenvios = $_SESSION["ifenvios"];

			mysqli_set_charset($conex,'utf8');
			
			$busdet = mysqli_query($conex, "SELECT detenvios.id_detenvios, detenvios.id_envios, detenvios.id_tipproducto, tipproducto.des_tipproducto, detenvios.id_empcompra, empcompra.des_empcompra, detenvios.cant_detenvios, detenvios.des_detenvios, detenvios.pro_seguro, detenvios.mon_seguro, detenvios.obs_detenvios, detenvios.est_detenvios FROM detenvios Inner Join tipproducto ON tipproducto.id_tipproducto = detenvios.id_tipproducto Inner Join empcompra ON detenvios.id_empcompra = empcompra.id_empcompra WHERE detenvios.id_envios = '$ifenvios'");
			
?>

<?php if (mysqli_num_rows($busdet)!=0){ ?>
<br>


<div class="box-body">
<div class="card-content table-responsive">
  <table class="table table-hover">
    <thead class="text-primary">
      <tr>
	    <th>Cantidad</th>
        <th>Descripci&oacute;n</th>
		<th>Tipo Producto</th>
		<th>Empresa Compra</th>
        <th >Acciones</th>
    </tr>
    </thead>
  <tbody>
    <?php while ($row_detalle=mysqli_fetch_array($busdet)){  ?> 
      <tr>
	  	<td><?php echo $row_detalle['cant_detenvios']; ?> </td>
        <td><?php echo $row_detalle['des_detenvios']; ?> </td>
		<td><?php echo $row_detalle['des_tipproducto']; ?> </td>
		<td><?php echo $row_detalle['des_empcompra']; ?> </td>
          <td>
		  
			<button name = "edit_part" class = "btn btn-warning" data-toggle="modal" data-target="#eliminar<?php echo $row_detalle['id_detenvios']; ?>">
			<i class="ni ni-fat-remove"></i>
			</button>		  


           
            <?php include("../modal/eliminar_detalle.php");?>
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
      <strong>No hay Productos</strong> Si desea puede agregar uno nuevo.
    </div>

<?php } ?>