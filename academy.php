<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h1>Alumnos</h1>
<ul>
    <?php
    require './classes/Miembro.php';
    require './classes/Alumno.php';
    require './classes/Profesor.php';
    require './classes/Asignatura.php';

    $alumnos = Alumno::crearAlumnosDeMuestra();
    $profesores = Profesor::crearProfesoresDeMuestra();
    $asignaturas = Asignatura::crearAsignaturasDeMuestra();

    $alumnos[0]->matricularEnAsignatura($asignaturas[0]);
    $alumnos[1]->matricularEnAsignatura($asignaturas[0]);
    $alumnos[1]->matricularEnAsignatura($asignaturas[1]);
    $alumnos[2]->matricularEnAsignatura($asignaturas[0]);
    $alumnos[2]->matricularEnAsignatura($asignaturas[2]);
    $alumnos[3]->matricularEnAsignatura($asignaturas[0]);
    $alumnos[4]->matricularEnAsignatura($asignaturas[0]);
    $alumnos[4]->matricularEnAsignatura($asignaturas[1]);
    $alumnos[4]->matricularEnAsignatura($asignaturas[2]);
    $alumnos[5]->matricularEnAsignatura($asignaturas[0]);
    $alumnos[6]->matricularEnAsignatura($asignaturas[1]);
    $alumnos[7]->matricularEnAsignatura($asignaturas[2]);
    $alumnos[8]->matricularEnAsignatura($asignaturas[1]);
    $alumnos[9]->matricularEnAsignatura($asignaturas[0]);

    $alumnosMenores23 = array_filter($alumnos, function($alumno){
        return $alumno->getEdad() <= 23;
    });

    //print_r($alumnosMenores23);

    $alumnosConDosAsignaturas = array_filter($alumnos, function($alumno){
        return count($alumno->getAsignaturas()) >= 2;
    });

  

    $asignaturasConAlumnos = array_filter($asignaturas, function($asignatura) use ($alumnos){
        foreach($alumnos as $alumno){
            foreach($alumno->getAsignaturas() as $asignaturaAlumno){
                if($asignaturaAlumno == $asignatura){
                    return true;
                }
            }
        }
    });

    foreach($alumnos as $alumno){
        echo "<li>$alumno</li>";
    }
    ?>
</ul>

<h1>Profesores</h1>
<ul>
    <?php
    foreach($profesores as $profesor){
        echo "<li>$profesor</li>";
    }
    ?>
</ul>

<h1>Asignaturas</h1>
<ul>
    <?php
    foreach($asignaturas as $asignatura){
        echo "<li>$asignatura</li>";
    }
    ?>
</ul>

<h2>Alumnos menores de 23 años</h2>
<ul>
<?php foreach($alumnosMenores23 as $alumno){ ?>
    <li><?php echo $alumno; ?></li>
<?php } ?>
</ul>

<h2>Alumnos con al menos dos asignaturas</h2>
<ul>
<?php foreach($alumnosConDosAsignaturas as $alumno){ ?>
    <li><?php echo $alumno; ?></li>
<?php } ?>
</ul>

<h2>Asignaturas con alumnos matriculados</h2>
<ul>
<?php foreach($asignaturasConAlumnos as $asignatura){ ?>
    <li><?php echo $asignatura; ?></li>
<?php } ?>
</ul>

</body>
</html>
