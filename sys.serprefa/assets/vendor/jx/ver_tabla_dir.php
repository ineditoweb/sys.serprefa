<?php require_once('../../../Connections/conex.php')?>
<?php

session_start();

$idcliente = $_SESSION["idusu"];;

			mysqli_set_charset($conex,'utf8');
			
			$busdet = mysqli_query($conex, "SELECT denvdircont.id_denvdircont, denvdircont.id_envdircont, denvdircont.id_dircontac, denvdircont.est_denvdircont, dircontac.id_direnvio, dircontac.id_contacto, dircontac.num_dircontac, direnvio.dir_direnvio, direnvio.id_cliente, direnvio.id_pais, direnvio.id_estado, direnvio.id_municipio, percontacto.nom_percontacto, percontacto.ape_percontacto, paisescod.nom_pais1, estados.estado, municipios.municipio FROM denvdircont Inner Join dircontac ON denvdircont.id_dircontac = dircontac.id_dircontac Inner Join direnvio ON dircontac.id_direnvio = direnvio.id_direnvio Inner Join percontacto ON dircontac.id_contacto = percontacto.id_percontacto Inner Join paisescod ON direnvio.id_pais = paisescod.id_paisescod Inner Join estados ON direnvio.id_estado = estados.id_estado Inner Join municipios ON direnvio.id_municipio = municipios.id_municipio WHERE denvdircont.est_denvdircont = '2' AND direnvio.id_cliente = '$idcliente'");
			
?>

<?php if (mysqli_num_rows($busdet)!=0){ ?>
<br>


<div class="box-body">
<div class="card-content table-responsive">
  <table class="table table-hover">
    <thead class="text-primary">
      <tr>
	    <th>Registro Envio / Contacto Destino</th>
        <th >Acciones</th>
    </tr>
    </thead>
  <tbody>
    <?php while ($row_detalle=mysqli_fetch_array($busdet)){  ?> 
      <tr>
	  	<td>


(<?PHP   
	
		if ($row_detalle[num_dircontac] < 10) {
		$numercod='0000'.$row_detalle[num_dircontac];			
		} else {		
		if ($row_detalle[num_dircontac] >= 10 && $row_detalle[num_dircontac] <= 99) {
		$numercod='000'.$row_detalle[num_dircontac];	
		} else {
		if ($row_detalle[num_dircontac] >= 100 && $row_detalle[num_dircontac] <= 999) {
		$numercod='00'.$row_detalle[num_dircontac];
		} else {
		if ($row_detalle[num_dircontac] >= 1000 && $row_detalle[num_dircontac] <= 9999) {
		$numercod='0'.$row_detalle[num_dircontac];
		}		
		}
		}	
		} 
		
		echo $numercod; ?>) - <?PHP echo  $row_detalle[nom_percontacto]; ?> <?PHP echo  $row_detalle[ape_percontacto]; ?> - <?PHP echo  $row_detalle[dir_direnvio]; ?> - <?PHP echo  $row_detalle[estado]; ?> - <?PHP echo  $row_detalle[municipio]; ?>		
		
 </td>
          <td>
		  
			<button name = "edit_part" class = "btn btn-warning" data-toggle="modal" data-target="#eliminar<?php echo $row_detalle['id_denvdircont']; ?>">
			<i class="ni ni-fat-remove"></i>
			</button>		  


           
            <?php include("../modal/eliminar_direccion.php");?>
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
      <strong>No hay Direcciones</strong> Si desea puede agregar uno nuevo.
    </div>

<?php } ?>