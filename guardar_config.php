<?php include "conexion.php"; 
$id_etapa = $_POST['id_etapa'] ?? null; 
$id_candidata = $_POST['id_candidata'] ?? null;
 $conn->query("UPDATE configuracion SET activo = 0");
  if (isset($_POST['accion']) && $_POST['accion'] === 'espera')
   { $id_etapa = "NULL"; $id_candidata = "NULL"; } else 
   { $id_etapa = $id_etapa !== null ? (int)$id_etapa : "NULL"; $id_candidata = $id_candidata !== null ? (int)$id_candidata : "NULL"; } 
   $sql = "INSERT INTO configuracion (id_etapa, id_candidata, activo) VALUES ($id_etapa, $id_candidata, 1)"; 
   if ($conn->query($sql) === TRUE) 
   { echo "✅ Configuración guardada correctamente."; 
   } else 
   { echo "❌ Error: " . $conn->error; } ?>