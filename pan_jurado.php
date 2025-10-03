<?php
include "conexion.php";

// Función para obtener la configuración activa
function getConfig($conn) {
    $sqlConf = "SELECT id_candidata, id_etapa FROM configuracion WHERE activo = 1 LIMIT 1";
    $resultConf = $conn->query($sqlConf);
    $conf = $resultConf->fetch_assoc();

    $data = [
        'mostrar_espera' => true,
        'candidata' => null,
        'aspectos' => []
    ];

    if ($conf && $conf['id_candidata'] != 0 && $conf['id_etapa'] != 0) {
        $sql = "SELECT c.id_candidata, c.nombre AS nombre_candidata, c.frase, c.descripción, c.fotografia,
                       e.id AS id_etapa, e.nombre AS nombre_etapa,
                       a.nombre_aspecto
                FROM configuracion conf
                JOIN candidatas c ON conf.id_candidata = c.id_candidata
                JOIN etapa e ON conf.id_etapa = e.id
                LEFT JOIN aspectos a ON e.id = a.id_etapa
                WHERE conf.activo = 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $candidata = null;
            $aspectos = [];
            while ($row = $result->fetch_assoc()) {
                if ($candidata === null) {
                    $candidata = [
                        'id' => $row['id_candidata'],
                        'id_etapa' => $row['id_etapa'],
                        'nombre' => $row['nombre_candidata'],
                        'frase' => $row['frase'],
                        'descripción' => $row['descripción'],
                        'fotografia' => $row['fotografia'],
                        'etapa' => $row['nombre_etapa']
                    ];
                }
                if ($row['nombre_aspecto']) {
                    $aspectos[] = $row['nombre_aspecto'];
                }
            }
            $data['mostrar_espera'] = false;
            $data['candidata'] = $candidata;
            $data['aspectos'] = $aspectos;
        }
    }
    return $data;
}

// AJAX
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode(getConfig($conn));
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Jurado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #4A90E2 0%, #1A3D7C 100%);
    color: #1A3D7C;
}

h1 {
    text-align: center;
    color: #FDFDFD;
    font-size: 48px;
    font-weight: bold;
    margin: 20px 0;
    text-transform: uppercase;
    letter-spacing: 3px;
    text-shadow: 0 4px 8px rgba(0,0,0,0.3);
}

.container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
    height: calc(100vh - 100px);
}

.left-column, .center-column, .right-column {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.left-column, .right-column { flex: 1; }
.center-column { flex: 1.2; align-items: center; }

.box, .des {
    background: #FDFDFD;
    border-radius: 20px;
    padding: 25px;
    font-weight: bold;
    font-size: 20px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    border: 2px solid #E5E5E5;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.box:hover, .des:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(26,61,124,0.3);
    border-color: #4A90E2;
}

.des { min-height: 220px; }

.foto {
    width: 100%;
    max-width: 550px;
    height: 650px;
    background: linear-gradient(135deg, #D4AF37, #F8D7DA);
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    padding: 5px;
    box-shadow: 0 10px 40px rgba(212,175,55,0.4);
    animation: fadeIn 1s ease-in-out;
}

.foto img {
    width: 100%;
    height: 90%;
    object-fit: cover;
    border-radius: 20px;
}

.nombre-candidata {
    margin-top: 10px;
    font-size: 24px;
    font-weight: bold;
    color: #1A3D7C;
    text-align: center;
    text-transform: uppercase;
}

.aspects {
    background: #FDFDFD;
    border-radius: 20px;
    padding: 20px;
    width: 100%;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    border: 2px solid #E5E5E5;
}

.aspects h3 {
    text-transform: uppercase;
    font-size: 18px;
    margin-bottom: 15px;
    color: #1A3D7C;
    letter-spacing: 1px;
}

.aspect-btn {
    display: block;
    width: 80%;
    margin: 12px auto;
    padding: 12px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    color: white;
    font-weight: bold;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(26,61,124,0.3);
    transition: all 0.3s ease;
}

.aspect-btn:hover {
    transform: translateY(-3px);
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    box-shadow: 0 6px 20px rgba(26,61,124,0.4);
}

.puntaje {
    background: #FDFDFD;
    border-radius: 20px;
    padding: 20px;
    width: 80%;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    border: 2px solid #E5E5E5;
    text-align: center;
}

.puntaje label {
    display: block;
    font-weight: bold;
    margin-bottom: 10px;
    font-size: 18px;
}

.puntaje-input {
    width: 40%;
    padding: 12px;
    border-radius: 25px;
    border: 2px solid #4A90E2;
    font-weight: bold;
    font-size: 20px;
    text-align: center;
    margin-bottom: 15px;
}

.puntaje-input:focus {
    outline: none;
    border-color: #D4AF37;
    box-shadow: 0 0 10px rgba(212,175,55,0.3);
}

.enviar-btn {
    padding: 12px 25px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg, #D4AF37, #F8D7DA);
    font-weight: bold;
    cursor: pointer;
    color: #1A3D7C;
    font-size: 16px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.enviar-btn:hover {
    background: linear-gradient(90deg, #F8D7DA, #D4AF37);
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(212,175,55,0.4);
}

footer {
    text-align: center;
    font-size: 30px;
    font-weight: bold;
    color: #D4AF37;
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    padding: 20px 0;
    margin-top: 20px;
    letter-spacing: 2px;
}

@keyframes fadeIn {
    from {opacity:0; transform: scale(0.95);}
    to {opacity:1; transform: scale(1);}
}

@media (max-width: 900px) {
    .container { flex-direction: column; align-items: center; height:auto; }
    .left-column, .center-column, .right-column { width: 90%; align-items: center; }
    .aspect-btn, .puntaje-input, .enviar-btn { width: 90%; }
}
</style>
</head>
<body>
<div id="content"></div>

<script>
let ultimaVista = null;
let puntajes = {};

async function actualizar() {
    try {
        let resp = await fetch("pan_jurado.php?ajax=1");
        let data = await resp.json();
        let content = document.getElementById('content');

        if (data.mostrar_espera) {
            if (ultimaVista !== 'espera') {
                content.innerHTML = ` <img src="esperas.jpg" 
                 style="width:100vw; height:100vh; object-fit:cover; display:block;">`;
                ultimaVista = 'espera';
            }
            return;
        }

        let key = data.candidata.nombre + "_" + data.candidata.etapa;
        if (!document.querySelector('.container') || ultimaVista !== key) {
            ultimaVista = key;

            content.innerHTML = `
                <h1 class="etapa"></h1>
                <div class="container">
                    <div class="left-column">
                        <div class="box frase"></div>
                        <div class="des descripcion"></div>
                    </div>
                    <div class="center-column">
                        <div class="foto"><img src="" alt="Foto de la Candidata"><div class="nombre-candidata"></div></div>
                    </div>
                    <div class="right-column">
                        <div class="aspects"><h3>Aspectos a Calificar</h3></div>
                        <div class="puntaje">
                            <label>Puntaje Final</label>
                            <input type="number" class="puntaje-input">
                            <button class="enviar-btn">Enviar</button>
                        </div>
                    </div>
                </div>
                <footer>ELECCIÓN REINA CTI 2026-2027</footer>
            `;

            let aspectsDiv = document.querySelector('.aspects');
            data.aspectos.forEach(a => {
                let btn = document.createElement('button');
                btn.className = 'aspect-btn';
                btn.textContent = a;
                aspectsDiv.appendChild(btn);
            });

            let input = document.querySelector('.puntaje-input');
            input.value = puntajes[key] || '';
            input.oninput = () => { puntajes[key] = input.value; };

            document.querySelector('.enviar-btn').onclick = async () => {
                if (!input.value) return alert("Ingrese un puntaje");
                let formData = new FormData();
                formData.append('id_candidata', data.candidata.id);
                formData.append('id_etapa', data.candidata.id_etapa);
                formData.append('puntaje', input.value);

                let res = await fetch('guardar_puntaje.php', { method: 'POST', body: formData });
                let json = await res.json();
                if (json.success) {
                    alert("Puntuación enviada");
                    input.value = '';
                } else {
                    alert("Error al guardar puntaje");
                }
            };
        }

        document.querySelector('.etapa').textContent = data.candidata.etapa;
        document.querySelector('.frase').textContent = data.candidata.frase;
        document.querySelector('.descripcion').textContent = data.candidata.descripción;
        document.querySelector('.foto img').src = `IMAGES/${data.candidata.fotografia}`;
        document.querySelector('.nombre-candidata').textContent = data.candidata.nombre;

    } catch (err) {
        console.error("Error cargando datos:", err);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    actualizar();
    setInterval(actualizar, 1000);
});
</script>
</body>
</html>