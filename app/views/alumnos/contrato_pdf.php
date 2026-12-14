<?php
$tituloDocumento = 'Contrato de Prestación de Servicios';
$codigoDocumento = 'CT-' . date('Y') . '-' . str_pad((int) $alumno['id'], 5, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <?php require __DIR__ . '/../pdf/styles.php'; ?>

</head>

<body>

    <?php require __DIR__ . '/../pdf/header.php'; ?>
    <div class="datos">
        <strong>Alumno/a:</strong> <?= e($alumno['nombre']) ?><br>
        <strong>RUT Alumno/a:</strong> <?= e($alumno['rut']) ?><br>
        <strong>Email:</strong> <?= e($alumno['email']) ?><br>
        <strong>Teléfono:</strong> <?= e($alumno['telefono']) ?><br>
        <strong>Dirección:</strong> <?= e($alumno['direccion']) ?><br>
        <strong>Fecha de inicio:</strong> <?= e($alumno['fecha_inicio']) ?><br>

        <?php if (!empty($apoderados)): ?>
            <br>
            <strong>Apoderado/a:</strong> <?= e($apoderados[0]['nombre']) ?><br>
            <strong>RUT Apoderado/a:</strong> <?= e($apoderados[0]['rut']) ?><br>
            <strong>Teléfono Apoderado/a:</strong> <?= e($apoderados[0]['telefono']) ?><br>
            <strong>Email Apoderado/a:</strong> <?= e($apoderados[0]['email']) ?><br>
        <?php endif; ?>
    </div>

    <h2>PRIMERO: OBJETO DEL ACUERDO</h2>
    <p>CAM se dedica a la enseñanza musical privada para niños, niñas, jóvenes y adultos. El servicio educacional comprende clases individuales o grupales, actividades semestrales y galas organizadas en dos semestres dentro del año calendario. El primer semestre comprende los cinco meses siguientes a la firma de este contrato, y el segundo semestre los cinco meses posteriores.</p>

    <h2>SEGUNDO: APODERADOS</h2>
    <p>El Apoderado/a declara tener la capacidad legal para celebrar este contrato y reconoce que las obligaciones económicas recaen sobre él/ella. En caso de estudiantes de entre cuatro y seis años, deberán estar acompañados por un adulto responsable durante la clase, ya sea en sala de clases o en sala de espera.</p>

    <h2>TERCERO: INHABILIDADES DOCENTES</h2>
    <p>CAM declara que sus docentes cuentan con la idoneidad profesional necesaria para impartir clases de música, y que cumple con la Ley N° 20.594 sobre inhabilidades para trabajar con menores de edad. Anualmente se exige y se archiva el certificado respectivo emitido por el Servicio de Registro Civil e Identificación, asegurando que ninguno de los docentes se encuentra inhabilitado.</p>

    <h2>CUARTO: MATRÍCULA Y PAGOS</h2>
    <p>La matrícula tiene un valor de $30.000 (treinta mil pesos), de carácter único y no reembolsable bajo ninguna circunstancia.</p>
    <p>La mensualidad total se fijará en el valor acordado dependiendo si escoge la modalidad individual o grupal, la cual se mantendrá durante el año calendario, salvo lo indicado en la cláusula Sexta.</p>
    <p>En el primer pago, el Apoderado/a deberá cancelar la matrícula más el monto proporcional de la mensualidad correspondiente a las clases programadas en el mes de su inscripción. El pago de las mensualidades siguientes quedará establecido para el mismo día del pago de la inscripción.</p>
    <p>Los pagos se realizarán mediante transferencia, efectivo, tarjeta de débito o crédito a la cuenta bancaria designada por CAM.</p>

    <h2>QUINTO: CLASES, INASISTENCIAS Y RECUPERACIONES</h2>
    <p>Las clases se realizarán en los días y horarios fijados al momento de la inscripción. La inasistencia del estudiante no dará derecho a devolución ni reprogramación, salvo que el Apoderado/a avise con al menos 24 horas de anticipación. En dicho caso, la clase podrá ser recuperada según disponibilidad de agenda del profesor y administración de CAM, siempre que la clase sea de modalidad individual.</p>
    <p>Las clases grupales no serán recuperables, salvo que el/la profesor/a lo estime conveniente, siempre sujeto a disponibilidad. Los días festivos y recesos por vacaciones de la academia no son recuperables bajo ninguna excepción.</p>

    <h2>SEXTO: VIGENCIA Y REAJUSTES</h2>
    <p>El presente contrato tendrá vigencia inicial de cinco meses, renovándose automáticamente por un segundo semestre, salvo que el/la Apoderado/a informe por escrito su decisión de no continuar mediante WhatsApp +569 76833838 o correo electrónico centro.aprendizaje.musical@gmail.com.</p>
    <p>Si el estudiante se retira antes de concluir el semestre, deberá pagar a CAM el 30% del valor de la mensualidad correspondiente al periodo restante, por concepto de reserva de cupo y costos administrativos.</p>
    <p>CAM podrá realizar reajustes anuales en el valor de matrícula y mensualidad, informando previamente a los apoderados.</p>

    <h2>SÉPTIMO: RESPONSABILIDAD</h2>
    <p>CAM mantiene medidas de seguridad adecuadas en sus instalaciones. No obstante, el/la Apoderado/a declara entender que pueden ocurrir accidentes menores propios de la actividad, por lo que CAM no será responsable de estos, salvo dolo o negligencia grave.</p>

    <h2>OCTAVO: INCUMPLIMIENTO DE PAGO</h2>
    <p>El no pago íntegro y oportuno de la mensualidad faculta a CAM para declarar vencido el plazo y exigir el pago total de lo adeudado, incluyendo gastos de cobranza extrajudicial o judicial.</p>

    <h2>NOVENO: DOMICILIO Y COMPETENCIA</h2>
    <p>Para todos los efectos legales derivados del presente contrato, las partes fijan su domicilio en la ciudad de Arica y se someten a la competencia de sus tribunales ordinarios de justicia.</p>

    <p>En prueba de conformidad, se aceptan los términos y condiciones del presente contrato, quedando una copia digital para ambas partes.</p>

    <table class="firma">
        <tr>
            <td>
                <div class="linea"></div>
                <?php if (!empty($apoderados)): ?>
                    <?= e($apoderados[0]['nombre']) ?><br>
                    Apoderado/a
                <?php else: ?>
                    <?= e($alumno['nombre']) ?><br>
                    Estudiante
                <?php endif; ?>
            </td>

            <td>
                <div class="linea"></div>
                MIGUEL CEBALLOS GAJARDO<br>
                Representante<br>
                Centro de Aprendizaje Musical
            </td>
        </tr>
    </table>

</body>

</html>