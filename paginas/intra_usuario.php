<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();

// Obtener el ID del usuario de la URL
$id_usuario = isset($_GET['id']) ? $_GET['id'] : '';

$cedula = '';
if(isset($_POST['cedula'])){
	$cedula = $_POST['cedula'];}

$nombre = '';
if(isset($_POST['nombre'])){
	$nombre = $_POST['nombre'];}

$apellido = '';
if(isset($_POST['apellido'])){
	$apellido = $_POST['apellido'];}
	
$cargo = '';
if(isset($_POST['cargo'])){
	$cargo = $_POST['cargo'];}
	
$email = '';
if(isset($_POST['email'])){
	$email = $_POST['email'];}
	
$id_rol = 0;
if(isset($_POST['id_rol'])){
	$email = $_POST['id_rol'];}
	
$id_grupo = 0;
if(isset($_POST['id_grupo'])){
	$id_grupo = $_POST['id_grupo'];}
	
if(isset($_GET['id'])){
	
	$bloquea = true;
	 
	$qry = "select id_usuario,cedula,nombre,apellido,cargo,email,id_rol,id_grupo from OPE_USUARIO where id_usuario =".$id_usuario;
	$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
	$rowP = sqlsrv_fetch_array($rst);
	
	$cedula		= $rowP[1];
	$nombre		= $rowP[2];
	$apellido	= $rowP[3];
	$cargo		= $rowP[4];
	$email		= $rowP[5];
	$id_rol		= $rowP[6];
	$id_grupo	= $rowP[7];
}

$qryr = "select * from OPE_ROL";
$rstr = sqlsrv_query( $conn, $qryr, array(), array("Scrollable"=>"buffered"));

$qryg = "select * from OPE_GRUPO";
$rstg = sqlsrv_query( $conn, $qryg, array(), array("Scrollable"=>"buffered"));

	 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creación de Usuario</title>
    <link rel="shortcut icon" type="image/x-icon" href="../imagenes/ICO/favicon.ico"/>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>
<style>
.table-responsive-container {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    margin-top: 25px;
}

/* Mantén las otras clases que ya tienes */
body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0; /* Color de fondo */
    color: #333; /* Color del texto */
}

.navbar {
    background-color: #005f73; /* Color de la barra de navegación */
    color: white; /* Color del texto en la barra de navegación */
}

.navbar-brand {
    color: #00F;
    font-family: Tahoma, Geneva, sans-serif;
    font-weight: bold;
}

.nav-link {
    color: white; /* Color del texto en los enlaces de la barra de navegación */
}

.table {
    width: 100%; /* Asegura que la tabla ocupe el 100% del contenedor */
    border-collapse: collapse; 
    border: 1px solid #ccc;
}

.table thead th {
    background-color: #f2f2f2;
    font-weight: 500;
}

.table thead th,
.table tbody td {
    color: #333;
    font-family: 'segoe ui';
    font-size: 14px;
    padding: .5rem .65rem;
}

.table thead th:not(:last-of-type),
.table tbody td:not(:last-of-type) {
    border-right: 1px solid #ccc;
}

.table thead tr,
.table tbody tr:not(:last-of-type) {
    border-bottom: 1px solid #ccc;
}

.card {
    background-color: white;
    border: 1px solid #ddd;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.footer {
    background-color: #005f73; /* Color de fondo del pie de página */
    color: white; /* Color del texto en el pie de página */
    padding: 20px;
    text-align: center;
}

.action-buttons img {
    width: 20px;
    height: 20px;
    cursor: pointer;
    margin-right: 5px;
}

.action-buttons {
    white-space: nowrap;
}

.action-buttons a {
    color: #3058A0;
    text-decoration: none;
    margin-right: 10px; /* Espacio entre los enlaces */
}

.action-buttons a:hover {
    text-decoration: underline;
}

.action-buttons i {
    margin-right: 5px; /* Espacio entre el ícono y el texto */
}
.container.mt-5 h2 {
	color: #24498D;
}
.titulo_pagina {
	color: #24498D;
}

.center-text {
    text-align: center;
    vertical-align: middle;
    height: 100%;
    display: table-cell;
}

</style>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <a class="navbar-brand" href="crea_usuario.php">
            <img src="../imagenes/ICO/favicon.ico" alt="Logo" style="width: 32px; height: 32px;">
            <span class="titulo_pagina">BAHIAWEB</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="../paginas/crea_usuario.php">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../paginas/intra_usuario.php">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../paginas/intra_grupos.php">Grupos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../paginas/intra_rol.php">Roles</a>
                </li>
            </ul>
        </div>

    </nav>

    <div class="container mt-5 pt-5">
        <h2>Creación de Usuario</h2>
        <div class="card p-4 shadow" style="border: 1px solid #EBBD30;">
            <form id="createUserForm">
                <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="cedula">Cédula</label>
                        <input name="cedula" type="text" required class="form-control" id="cedula" pattern="\d{8}" value="<?php echo $cedula; ?>" maxlength="8" <?php echo $id_usuario ? 'readonly' : ''; ?>>

                    </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="nombre">Nombre</label>
                      <input name="nombre" type="text" required class="form-control" id="nombre" value="<?PHP echo $nombre;?>">
                    </div>
                  <div class="form-group col-md-6">
                    <label for="apellido">Apellido</label>
                      <input name="apellido" type="text" required class="form-control" id="apellido" value="<?PHP echo $apellido;?>">
                    </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="cargo">Cargo</label>
                      <input name="cargo" type="text" required class="form-control" id="cargo" value="<?PHP echo $cargo;?>">
                    </div>
                  <div class="form-group col-md-6">
                    <label for="email">Email</label>
                      <input name="email" type="email" required class="form-control" id="email" value="<?PHP echo $email;?>">
                  </div>
                </div>
                <div class="form-group">
                <label for="rol">Rol</label>
                <select class="form-control" id="rol" name="rol" required>
                    <option value="">Seleccione un rol</option>
                    <?php 
                    while ($rowROL = sqlsrv_fetch_array($rstr)) { 
                        $selected = ($rowROL[0] == $id_rol) ? 'selected' : ''; 
                    ?>
                    <option value="<?PHP echo $rowROL[0];?>" <?php echo $selected; ?>><?PHP echo $rowROL[1];?></option>                            
                    <?php 
                    }
                    ?>
                </select>
              </div>
              <div class="form-group">
                <label for="grupo">Grupo</label>
                <select class="form-control" id="grupo" name="grupo" required>
                    <option value="">Seleccione un grupo</option>
                    <?php 
                    while ($rowGRP = sqlsrv_fetch_array($rstg)) { 
                        $selected = ($rowGRP[0] == $id_grupo) ? 'selected' : ''; 
                    ?>
                    <option value="<?PHP echo $rowGRP[0];?>" <?php echo $selected; ?>><?PHP echo $rowGRP[1];?></option>                            
                    <?php 
                    }
                    ?>                        
                </select>
              </div>

		<button id="btn_crea_usuario" type="button" class="btn btn-primary">
		  <?php echo $id_usuario ? 'Modificar Usuario' : 'Crear Usuario'; ?>
		</button>

            </form>
        </div>
    </div>

    <footer class="bg-light text-center text-lg-start mt-4">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © 2025 Gestión de Usuarios
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"></script>
    <script>
		$(document).ready(function() {
			
			$('#cedula').focus();
			
		  // Validar que solo se ingresen números en el campo "cedula"
			$('#cedula').on('input', function() {
				this.value = this.value.replace(/[^0-9]/g, ''); // Remover cualquier carácter que no sea número
			})			
			
			$('#createUserForm :input').on('keypress', function(event) {
				if (event.key === 'Enter') {
					event.preventDefault();
					var inputs = $('#createUserForm').find(':input');
					var idx = inputs.index(this);
					if (idx === inputs.length - 1) {
						$('#createUserForm').submit();
					} else {
						inputs[idx + 1].focus();
					}
				}
			});
			$('#createUserForm select').on('change', function() {
				var inputs = $('#createUserForm').find(':input');
				var idx = inputs.index(this);
				if (idx === inputs.length - 1) {
					$('#createUserForm').submit();
				} else {
					inputs[idx + 1].focus();
				}
			});
		});
		

function validarCampo(campo, nombreCampo) {
        var valor = $(campo).val();

        if (!valor) {
            //alert(`El campo ${nombreCampo} no puede estar vacío.`);
			 toastr.error("Error debe  -- <b> El campo '" + nombreCampo + "' no puede estar vacío. -- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-botton-full-width"
        	});			
			
			
            $(campo).focus();
            return false;
        }
        if (valor.length < 3) {
             //alert(`El campo ${nombreCampo} debe tener al menos 3 caracteres.`);
			 toastr.error("Error debe  -- <b> El campo '" + nombreCampo + "' debe tener al menos 3 caracteres. -- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-botton-full-width"
        	});			
			
            $(campo).focus();
            return false;
        }
        var regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
		
        if (!regex.test(valor)) {
            //alert(`El campo ${nombreCampo} no debe contener caracteres especiales.`);
			 toastr.error("Error debe  -- <b> El campo '" + nombreCampo + "'  no debe contener caracteres especiales. -- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-botton-full-width"
        	});			
			
            $(campo).focus();
            return false;
        }
        return true;
}


function validarEmail(campo) {
        var email = $(campo).val();
		
			alert(email);
		
        if (!email) {
            //alert('El campo Email no puede estar vacío.');
			 toastr.error("Error debe  -- <b> El campo Email no puede estar vacío. -- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-botton-full-width"
        	});				
            $(campo).focus();
            return false;
        }
        
		var regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;		
        if (!regex.test(email)) {
            //alert('El campo Email no es válido.');
			 toastr.error("Error debe  -- <b> El campo Email no es válido. -- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-botton-full-width"
        	});				
			
            $(campo).focus();
            return false;
        }
        return true;
    }
	
	function validarCedula(campo) {
        var cedula = $(campo).val();

        if (!cedula) {
            //alert('El campo Cédula no puede estar vacío.');
			 toastr.error("Error debe  -- <b> El campo Cedula no puede estar vacío.-- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-botton-full-width"
        	});			
            $(campo).focus();
            return false;
        }
        var regex = /^\d{6,}$/;
        if (!regex.test(cedula)) {
            //alert('El campo Cédula debe ser numérico y tener al menos 6 dígitos.');
			 toastr.error("Error debe  -- <b> El campo Cedula debe ser numérico y tener al menos 6 dígitos.-- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-botton-full-width"
        	});				
            $(campo).focus();
            return false;
        }
        return true;
    }

	$("#btn_crea_usuario").click(function(){		
		
		var rol 		= $('#rol').val();
		var grupo 		= $('#grupo').val();			
		var cedula		= $('#cedula').val();	
		var nombre		= $('#nombre').val();	
		var apellido	= $('#apellido').val();	
		var cargo		= $('#cargo').val();	
		var email		= $('#email').val();	


        if (!validarCedula('#cedula') || 
			!validarCampo('#nombre', 'Nombre') || 
			!validarCampo('#apellido', 'Apellido') || 
			!validarCampo('#cargo', 'Cargo') || 
			!validarEmail('#email')) {
            return false;
        }
				
		//alert(cbo_area_solicita);
		
		if(rol == 0){
			 toastr.error("Error debe  -- <b> Selecionar un  -- ROL -- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-top-full-width"
        	});			
			setTimeout(function(){}, 2000);
			$('#rol').focus();
			return false;						
		}
		
		
		//alert(cbo_area_solicita);
		
		if(grupo == 0){
			 toastr.error("Error debe  -- <b> Selecionar un  -- GRUPO -- <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-top-full-width"
        	});			
			setTimeout(function(){}, 2000);
			$('#grupo').focus();
			return false;						
		}		
		
		// ENVIO DE DATOS //			
			$.ajax({
			type: "POST",
			dataType:"html",
			url: "../datos/intra_alm_usuario.php",
			data:"cedula="+$("#cedula").val()+
			 "&nombre="+$('#nombre').val()+
			 "&apellido="+$('#apellido').val()+
			 "&cargo="+$('#cargo').val()+
			 "&email="+$('#email').val()+
			 "&rol="+$('#rol').val()+
			 "&grupo="+$('#grupo').val(),		 
			 
			cache: false,			
			success: function(result) {
				//alert(result)	
				if(result == 1){		
		
					toastr.success('Datos Almacenados con Éxito !!!', "Exito !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
					setTimeout(function(){}, 5000);

					//$("#main-content").empty();
					//$('#main-content').load('../datos/get_crea_usuario.php');							
				
				} else if(result == 2){
					
					toastr.success('Datos ACTUALIZADOS con Éxito !!!', "Exito !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
					setTimeout(function(){}, 5000);
					
					
				}
				else{
					toastr.error('Error Insertando los datos en  la tabla < [USUARIOS] > !!!', "Error !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"        		});	
					//$("#txt_password").focus();
					return false;			
				}		
			},			
			error: function(error) {				
				alert("Problemas con la pagina USUARIOS ... comuniquese con el Personal de Sistemas !!!" + error);
				}		
			});	

			
		
		
		 return true;
		
	}); // FIN BTN
		

    </script>
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</html>
