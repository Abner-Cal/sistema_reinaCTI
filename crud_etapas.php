<?php 
include("conexion.php");
$sql = "SELECT * FROM etapa";
$query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ETAPAS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #4A90E2 0%, #1A3D7C 100%);
    color: #1A3D7C;
    display: flex;
    flex-direction: column;
}

h1 {
    text-align: center;
    font-size: 52px;
    font-weight: bold;
    margin: 25px 0;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #FDFDFD;
    text-shadow: 0 4px 8px rgba(0,0,0,0.3);
}

/* Contenedor principal */
.container-main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 30px;
    padding: 20px;
    flex-wrap: wrap;
}

/* Card */
.card-etapa {
    background: #FDFDFD;
    color: #1A3D7C;
    border-radius: 20px;
    padding: 25px;
    width: 300px;
    text-align: center;
    font-weight: bold;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    border: 2px solid #E5E5E5;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card-etapa:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(26,61,124,0.3);
    border-color: #4A90E2;
}

.card-etapa h5 {
    font-size: 24px;
    margin-bottom: 15px;
}

.card-etapa p {
    font-size: 18px;
    margin-bottom: 20px;
}

/* Contenedor de botones dentro de la card */
.card-etapa .btn-group {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* Botones */
.btn-editar, .btn-eliminar {
    padding: 10px 20px;
    border-radius: 25px;
    border: none;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-editar {
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    color: white;
}

.btn-editar:hover {
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(26,61,124,0.4);
}

.btn-eliminar {
    background: linear-gradient(90deg, #D9534F, #C9302C);
    color: white;
}

.btn-eliminar:hover {
    background: linear-gradient(90deg, #C9302C, #D9534F);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(201,48,44,0.4);
}

/* Navbar superior */
header {
    background: #1A3D7C;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

header h2 {
    color: #FDFDFD;
    margin: 0;
}

header nav a {
    margin-left: 15px;
    padding: 10px 20px;
    border-radius: 25px;
    color: #FDFDFD;
    font-weight: bold;
    text-decoration: none;
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    transition: all 0.3s ease;
}

header nav a:hover {
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    transform: translateY(-3px);
}

/* Footer */
footer {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    color: #D4AF37;
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    padding: 15px 0;
    letter-spacing: 1px;
    margin-top: auto;
}

/* Responsive */
@media (max-width: 900px) {
    .container-main { flex-direction: column; align-items: center; }
    .card-etapa { width: 90%; }
    header { flex-direction: column; gap: 10px; }
}
</style>
</head>
<body>

<header>
    <h2>ETAPAS</h2>
    <nav>
        <a href="interfaz_admin.php"><i class="bi bi-house-door"></i> Inicio</a>
        <a href="agreg_etapa.php"><i class="bi bi-plus-circle"></i> Agregar</a>
    </nav>
</header>

<h1>Listado de Etapas</h1>

<div class="container-main">
<?php while($row = mysqli_fetch_array($query)): ?>
    <div class="card-etapa">
        <h5><?= $row['nombre'] ?></h5>
        <p><?= $row['descripción'] ?></p>
        <div class="btn-group">
            <a href="update_etapa.php?id=<?= $row['id'] ?>" class="btn-editar">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="delete_etapa.php?id=<?= $row['id'] ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este registro?')">
                <i class="bi bi-trash"></i> Eliminar
            </a>
        </div>
    </div>
<?php endwhile; ?>
</div>

<footer>
    &copy; TODOS LOS DERECHOS RESERVADOS: REINA DE REINAS / <?= date("Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
