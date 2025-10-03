<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - Colegio Los Pinos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
            background-image: url("IMAGES/silueta.png");
            background-repeat: no-repeat;
            background-position: right bottom;
            background-size: 40%;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(26, 61, 124, 0.8) 0%, rgba(74, 144, 226, 0.7) 100%);
            z-index: 0;
        }

        /* Tarjeta */
        .admin-card {
            background: rgba(253, 253, 253, 0.98);
            border-radius: 25px;
            padding: 50px 60px;
            text-align: center;
            border: 3px solid #D4AF37;
            box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
            width: 500px;
            position: relative;
            animation: fadeIn 1s ease-in-out;
            z-index: 1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Logo con borde */
        .logo {
            width: 140px;
            height: 140px;
            margin-bottom: 20px;
            border-radius: 50%;
            border: 4px solid #D4AF37;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
            object-fit: cover;
            display: block;
            margin-left: auto;
            margin-right: auto;
            animation: logoBounce 1s ease-out;
        }

        @keyframes logoBounce {
            0% { transform: translateY(-20px); opacity: 0; }
            50% { transform: translateY(5px); opacity: 1; }
            100% { transform: translateY(0); }
        }

        h2 {
            color: #1A3D7C;
            font-weight: bold;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 28px;
        }

        /* Botones */
        .btn-admin {
            background: linear-gradient(90deg, #4A90E2, #1A3D7C);
            color: #fff;
            font-weight: bold;
            border-radius: 25px;
            padding: 15px;
            margin: 12px 0;
            font-size: 18px;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(26, 61, 124, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-admin:hover {
            background: linear-gradient(90deg, #1A3D7C, #4A90E2);
            box-shadow: 0 6px 25px rgba(26, 61, 124, 0.5);
            transform: translateY(-3px);
        }

        .btn-admin:active {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(26, 61, 124, 0.4);
        }

        .btn-admin i {
            margin-right: 10px;
            font-size: 20px;
        }

        /* Botón especial para SALIR */
        .btn-admin.btn-salir {
            background: linear-gradient(90deg, #7B1E3A, #F8D7DA);
            margin-top: 20px;
        }

        .btn-admin.btn-salir:hover {
            background: linear-gradient(90deg, #F8D7DA, #7B1E3A);
            box-shadow: 0 6px 25px rgba(123, 30, 58, 0.5);
        }

        /* Animación al pasar sobre los botones */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
    </style>
</head>
<body>
    <div class="admin-card">
        <img src="logo_tecno.png" alt="Logo Colegio" class="logo">
        <h2>ADMINISTRADOR</h2>

         <form action="control_admin.php" method="post">
            <button type="submit" class="btn btn-admin w-100">
                <i class="bi bi-people-fill"></i>PANEL DE CONTROL
            </button>
        </form>

        <form action="crud_candidatas.php" method="post">
            <button type="submit" class="btn btn-admin w-100">
                <i class="bi bi-person-badge-fill"></i>CANDIDATAS
            </button>
        </form>

        <form action="crud_etapas.php" method="post">
            <button type="submit" class="btn btn-admin w-100">
                <i class="bi bi-people-fill"></i>ETAPAS
            </button>
        </form>

        <form action="resultados.php" method="post">
            <button type="submit" class="btn btn-admin w-100">
                <i class="bi bi-trophy-fill"></i>RESULTADOS
            </button>
        </form>

        <form action="top_five.php" method="post">
            <button type="submit" class="btn btn-admin w-100">
                <i class="bi bi-people-fill"></i>FINALISTAS
            </button>
        </form>

         <form action="index.php" method="post">
            <button type="submit" class="btn btn-admin btn-salir w-100">
                <i class="bi bi-box-arrow-left"></i>SALIR
            </button>
        </form>


    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>