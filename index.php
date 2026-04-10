<?php

    // Título
    function mostrarCabecera($titulo){
        echo "<h1>$titulo</h1>";
    }

    // Promedio
    function calcularProm($notas){
        return count($notas) ? array_sum($notas)/count($notas) : 0;
    }

    // Nota máxima
    function obtenerMayor($notas){
        return max($notas);
    }

    // Nota mínima
    function obtenerMenor($notas){
        return min($notas);
    }

    // Nota del estudiante
    function estadoAlumno($promedio){
        if($promedio >= 70){
            return "Aprobado";
        } elseif($promedio >= 60){
            return "Recuperación";
        } else {
            return "Reprobado";
        }
    }

    // Contar aprobadas
    function contarAprobadas($notas){
        $contador = 0;
        foreach($notas as $n){
            if($n >= 60){
                $contador++;
            }
        }
        return $contador;
    }

    // ========= DATOS =========
    $est = "Damian Andre Estevez Ramirez";
    $edad = 17;
    $notas = [60, 100, 89, 67, 84];
    $img = "../labodamian/descarga.jpg";

    // ========= PROCESAMIENTO =========
    $seguro = htmlspecialchars($est);
    $url = urlencode($est);

    $promedio = calcularProm($notas);
    $totalNotas = count($notas);

    // ordenar notas
    sort($notas);

    // ========= ARRAY =========
    $resumen = [
        "Nombre" => $seguro,
        "Edad" => $edad,
        "Promedio" => $promedio,

        "Notas" => $totalNotas,
        "Imagen" => $img
    ];
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Reporte Avanzado</title>
        <link rel="stylesheet" href="../labodamian/style.css">
    </head>

    <body>

        <div class="wrap">

            <?php mostrarCabecera("Reporte Académico"); ?>

            <!-- INFORMACIÓN -->
            <section>
                <h2>Información</h2>
                <p>Nombre: <?php echo $resumen["Nombre"]; ?></p>
                <p>Edad: <?php echo $resumen["Edad"]; ?></p>
                <img src="<?php echo $resumen["Imagen"]; ?>" width="140">
            </section>

            <hr>

            <!-- PROMEDIO -->
            <section>
                <h2>Promedio</h2>
                <p>Promedio: <?php echo number_format($resumen["Promedio"],2); ?></p>
            </section>

            <hr>

            <!-- LISTADO -->
            <section>
                <h2>Notas</h2>
                <ul>
                    <?php
                    foreach($notas as $n){
                    echo "<li>$n</li>";
                    }
                    ?>
                </ul>
            </section>

            <hr>

            <!-- DATOS EXTRA -->
            <section>
                <h2>Datos Técnicos</h2>
                <p>Nombre seguro: <?php echo $seguro; ?></p>
                <p>Nombre URL: <?php echo $url; ?></p>
            </section>

            <hr>

            <!-- RESUMEN -->
            <section>
                <h2>Resumen General</h2>
                <?php
                foreach($resumen as $k => $v){
                echo "<div><b>$k:</b> $v</div>";
                }
                ?>
            </section>
        </div>
    </body>
</html>