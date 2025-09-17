<?PHP
function conectate2(){

		$serverName = "localhost"; //serverName\instanceName
		$connectionInfo = array( "Database"		=>"ASISTENCIA",
								 "UID"	   		=>"sa",
								 "PWD"	   		=>"",
								 "CharacterSet" =>"UTF-8"
								 );
		$conn = sqlsrv_connect( $serverName, $connectionInfo);
	
		if( $conn  == false) {
			 echo "Conexión no se pudo establecer.<br />";
			 die( print_r( sqlsrv_errors(), true));
		}else{
			return $conn;
		}
}
?>
