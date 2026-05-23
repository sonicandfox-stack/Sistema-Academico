<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>
        Manual del Director
    </title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>

        body{
            background:#f4f4f4;
        }

        .contenedor{
            width:95%;
            margin:20px auto;
        }

        h1{
            text-align:center;
            color:#198754;
            margin-bottom:20px;
        }

        iframe{
            width:100%;
            height:800px;
            border:none;
            border-radius:10px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.2);
        }

    </style>

</head>

<body>

<div class="contenedor">

    <h1>
        📘 Manual del Director
    </h1>

    <div class="text-center mb-3">

        <a href="manual/manual_director.pdf"
           class="btn btn-success btn-lg"
           download>

           Descargar PDF

        </a>

        <a href="menu.php"
           class="btn btn-secondary btn-lg">

           Volver al Menú

        </a>

    </div>

    <iframe src="manual/manual_director.pdf"></iframe>

</div>

</body>
</html>