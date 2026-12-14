<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_calendar.css">

<div class="calendar-page">

    <div class="calendar-page__header">

        <div>
            <h1>📅 Calendario semanal por sala</h1>

            <p>
                Selecciona una sala para visualizar sus clases de lunes a domingo.
            </p>
        </div>

        <div class="calendar-filter">
            <label for="sala">Sala</label>

            <select id="sala">
                <option value="">Seleccione una sala</option>

                <?php while ($s = $salas->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?= (int) $s['id'] ?>">
                        <?= e($s['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

    </div>

    <div class="calendar">

        <div class="calendar-inner">

            <!-- ENCABEZADO DE LOS DÍAS -->
            <div class="calendar-header">

                <div class="calendar-corner">
                    Hora
                </div>

                <div class="days-header" id="daysHeader"></div>

            </div>

            <!-- CUERPO DEL CALENDARIO -->
            <div class="calendar-body">

                <div class="hours">

                    <?php for ($h = 8; $h <= 21; $h++): ?>
                        <div class="hour">
                            <?= str_pad((string) $h, 2, '0', STR_PAD_LEFT) ?>:00
                        </div>
                    <?php endfor; ?>

                </div>

                <div class="grid" id="grid"></div>

            </div>

        </div>

    </div>

</div>

<script>
    const dias = [{
            valor: 'lunes',
            nombre: 'Lunes'
        },
        {
            valor: 'martes',
            nombre: 'Martes'
        },
        {
            valor: 'miercoles',
            nombre: 'Miércoles'
        },
        {
            valor: 'jueves',
            nombre: 'Jueves'
        },
        {
            valor: 'viernes',
            nombre: 'Viernes'
        },
        {
            valor: 'sabado',
            nombre: 'Sábado'
        },
        {
            valor: 'domingo',
            nombre: 'Domingo'
        }
    ];

    function crearEncabezadoDias() {
        const encabezado = document.getElementById('daysHeader');

        encabezado.innerHTML = '';

        dias.forEach(dia => {
            const celda = document.createElement('div');

            celda.classList.add('day-header');
            celda.textContent = dia.nombre;

            encabezado.appendChild(celda);
        });
    }

    function crearGrid() {
        const grid = document.getElementById('grid');

        grid.innerHTML = '';

        dias.forEach(dia => {
            const columna = document.createElement('div');

            columna.classList.add('day');
            columna.dataset.dia = dia.valor;

            /*
             * Desde las 08:00 hasta las 22:00:
             * 14 bloques de una hora.
             */
            for (let i = 0; i < 14; i++) {
                const slot = document.createElement('div');

                slot.classList.add('slot');
                columna.appendChild(slot);
            }

            grid.appendChild(columna);
        });
    }

    function normalizarDia(dia = '') {
        return String(dia)
            .trim()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function getColor(nombre = '') {
        const colores = [
            '#3b82f6',
            '#22c55e',
            '#f59e0b',
            '#ef4444',
            '#8b5cf6',
            '#06b6d4',
            '#ec4899'
        ];

        const texto = String(nombre);
        let suma = 0;

        for (let i = 0; i < texto.length; i++) {
            suma += texto.charCodeAt(i);
        }

        return colores[suma % colores.length];
    }

    function horaToTop(hora) {
        const partes = String(hora).split(':');

        const horas = Number(partes[0] ?? 0);
        const minutos = Number(partes[1] ?? 0);

        /*
         * Cada minuto equivale a un píxel:
         * una hora = 60 px.
         */
        return ((horas - 8) * 60) + minutos;
    }

    function agregarTexto(parent, texto, negrita = false) {
        const elemento = document.createElement(
            negrita ? 'strong' : 'span'
        );

        elemento.textContent = texto ?? '';
        parent.appendChild(elemento);
    }

    function pintarEventos(data) {
        crearGrid();

        const columnas = document.getElementById('grid').children;

        data.forEach(clase => {
            const diaClase = normalizarDia(clase.dia_semana);

            const diaIndex = dias.findIndex(
                dia => dia.valor === diaClase
            );

            if (diaIndex === -1) {
                return;
            }

            const top = horaToTop(clase.hora_inicio);
            const fin = horaToTop(clase.hora_fin);
            const height = Math.max(fin - top, 30);

            const evento = document.createElement('div');

            evento.classList.add('event');
            evento.style.top = `${top}px`;
            evento.style.height = `${height}px`;
            evento.style.backgroundColor = getColor(clase.profesor);

            evento.title = [
                clase.tipo ?? '',
                clase.profesor ?? '',
                clase.especialidad ?? '',
                `${clase.hora_inicio ?? ''} - ${clase.hora_fin ?? ''}`
            ].filter(Boolean).join(' · ');

            agregarTexto(
                evento,
                clase.tipo ?
                clase.tipo.charAt(0).toUpperCase() + clase.tipo.slice(1) :
                'Clase',
                true
            );

            agregarTexto(evento, clase.profesor);
            agregarTexto(evento, clase.especialidad);

            columnas[diaIndex].appendChild(evento);
        });
    }

    const selectSala = document.getElementById('sala');

    selectSala.addEventListener('change', async function() {
        const salaId = Number.parseInt(this.value, 10);

        if (!salaId) {
            crearGrid();
            return;
        }

        selectSala.disabled = true;

        try {
            const respuesta = await fetch(
                `clases.php?sala_horario=${encodeURIComponent(salaId)}`
            );

            if (!respuesta.ok) {
                throw new Error('No fue posible obtener el calendario.');
            }

            const data = await respuesta.json();

            if (data.error) {
                throw new Error(data.msg || 'Error cargando las clases.');
            }

            pintarEventos(Array.isArray(data) ? data : []);
        } catch (error) {
            console.error(error);
            crearGrid();
            alert(error.message || 'Error cargando los datos.');
        } finally {
            selectSala.disabled = false;
        }
    });

    crearEncabezadoDias();
    crearGrid();
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>