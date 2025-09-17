<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
// ------------------------------------------------->
//session_valida();
$conn = conectate();
session_start();


$cbo_area_solicita	= ($_POST['cbo_area_solicita']);	
//$cbo_area_solicita	= 120;	

$color = "blue";

$valor_consulta = '';


		$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_SOLICITUDES_CANTIDAD_AREA] ".$cbo_area_solicita;
		//echo $qry;
        $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
        if (! $rst) {  
           echo "Error en la ejecución de la instrucción ".$qry.".\n";
           die( print_r2( sqlsrv_errors(), true));  
           exit;
        }else{

		$rowCount = sqlsrv_num_rows( $rst );		

		if($rowCount > 0)
		{	
		
		//CONTAR ELEMENTOS DE SER 0 ENVIAR valor_consulta = ''
		
		
          while( $rowlg = sqlsrv_fetch_array($rst)) {
                $valor_consulta .= '<tr>';
                $valor_consulta .= '<td style="font-size:20px;"><strong><a  href="#">'.$rowlg[0].'</a></strong>';
					$VALOR = $rowlg[0];
					
									$valor_consulta .= '<table id=1 border="1"  >'; 
										
										$color = "green";
										$habilitado	= "false";
										$tool_status 	= "Pendiente";
										//dependiendo del status quitamos iconos
										if($rowlg[3] == 2 ) // 										
										{
											$color 			= "yellow";
											$tool_status 	= "En Analisis";											
										}
										
										$valor_consulta .= '<td style="text-align: center;"><i class="fa fa-exclamation-triangle fa-2x pointer" 	data-toggle="tooltip" title="'.$tool_status.'"	style="font-size:35px;color:'.$color.'"></i></td>';

									if($rowlg[3] == 1 ) { 										
										$valor_consulta .= '<td style="text-align: center;"><button  id="btn_modificar_s" onClick="javascript:enviarPagina('.$rowlg[0].','.$rowlg[2].')" 			type="button" class="btn" data-toggle="tooltip" title="Modificar"> <i class="fa fa-pencil-square-o fa-2x" aria-hidden="true" style="font-size:35px;color:blue">  </i></button></td>';									
										$valor_consulta .= '<td style="text-align: center;"><button  id="btn_borrar_s" 	  onClick="javascript:abreventana_modal('.$rowlg[0].')" 					type="button" class="btn" data-toggle="tooltip" title="Borrar"   > <i class="fa fa-trash pointer   fa-2x" aria-hidden="true" style="font-size:35px;color:orange"></i></button></td>';
										$valor_consulta .= '<td style="text-align: center;"><button  id="btn_imprimir_s" 																			type="button" class="btn" data-toggle="tooltip" title="Imprimir" > <i class="fa fa-print pointer   fa-2x" aria-hidden="true" style="font-size:35px;color:black"> </i></button></td>';
									}elseif($rowlg[3] == 2){
										$valor_consulta .= '<td style="text-align: center;"><button disabled id="btn_modificar_s" onClick="javascript:enviarPagina('.$rowlg[0].','.$rowlg[2].')" 	type="button" class="btn" data-toggle="tooltip" title="Modificar"> <i class="fa fa-pencil-square-o fa-2x" aria-hidden="true" style="font-size:35px;color:grey"> </i></button></td>';									
										$valor_consulta .= '<td style="text-align: center;"><button disabled id="btn_borrar_s" 	  onClick="javascript:abreventana_modal('.$rowlg[0].')" 			type="button" class="btn" data-toggle="tooltip" title="Borrar"   > <i class="fa fa-trash pointer   fa-2x" aria-hidden="true" style="font-size:35px;color:grey">	</i></button></td>';
										$valor_consulta .= '<td style="text-align: center;"><button disabled id="btn_imprimir_s" 																	type="button" class="btn" data-toggle="tooltip" title="Imprimir" > <i class="fa fa-print pointer   fa-2x" aria-hidden="true" style="font-size:35px;color:grey">	</i></button></td>';
									}
									$valor_consulta .= '</table>';						
					
                  $valor_consulta .= '</td>';
                    $valor_consulta .= '<td>';
		                 $valor_consulta .= '<table class="innerTable" border="1">';                           
                
                           $valor_consulta .= '<thead class="table">';                       	   		
								
								$valor_consulta .= '<th>Item</th>';
                                $valor_consulta .= '<th>Codigo</th>';
                                $valor_consulta .= '<th>Descrip.</th>';
                                $valor_consulta .= '<th>Uni.xEmp</th>';
                                $valor_consulta .= '<th>Cant.Emp.</th>';
                                $valor_consulta .= '<th>Can.Und.</th>';
                                
								//$valor_consulta .= '</th>';								
                            $valor_consulta .= '</thead>';
                            
                            
					
                            
                            $qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[OPE_BUS_ITEM_X_SOLICITUD] ".$VALOR;
                            $rst1 = sqlsrv_query( $conn, $qry1, array(), array("Scrollable"=>"buffered"));
                            if (! $rst1) {  
                               echo "Error en la ejecución de la instrucción ".$qry1.".\n";
                               die( print_r2( sqlsrv_errors(), true));  
                               exit;
                            }
                            
							$rowCount1 = sqlsrv_num_rows( $rst1 );
							//echo $rowCount1;
							
							
							
                             while( $row1 = sqlsrv_fetch_array($rst1)) {
 							
							
							$valor_consulta .= '<tr>';                               

								$valor_consulta .= '<td style="text-align: center;">'.$row1['id_item'] 		.'</td>';
                                $valor_consulta .= '<td style="text-align: center;">'.$row1['c_codigo'] 	.'</td>';
                                $valor_consulta .= '<td style="text-align: left;">	'.$row1['c_descri'] 	.'</td>';
                                $valor_consulta .= '<td style="text-align: center;">'.$row1['bulto']	 	.'</td>';
                                $valor_consulta .= '<td style="text-align: center;">'.$row1['cantidadxemp'] .'</td>';
                                $valor_consulta .= '<td style="text-align: center;">'.$row1['unidad'] 		.'</td>';

								//;
						   $valor_consulta .= '</tr>';	
                               }
							   
                        $valor_consulta .= '</table>';                    
                    $valor_consulta .= '</td>';
                  
                  
                $valor_consulta .= '</tr>';             
          }
    
    	$valor_consulta .= '</table>';    

	sqlsrv_free_stmt( $rst );  
	sqlsrv_free_stmt( $rst1 );  

		
	}else{
		$valor_consulta = '';
	}
}
sqlsrv_close( $conn );  


echo $valor_consulta;
?>