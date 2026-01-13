document.getElementById('servicio').addEventListener('change', cargarHorarios);
document.getElementById('fecha').addEventListener('change', cargarHorarios);

function cargarHorarios() {
    const servicio = document.getElementById('servicio').value;
    const fecha = document.getElementById('fecha').value;
    const horarioSelect = document.getElementById('horario');

    horarioSelect.innerHTML = '<option>Cargando...</option>';

    if (!servicio || !fecha) return;

    fetch(`obtener_horarios.php?id_servicio=${servicio}&fecha=${fecha}`)
        .then(res => res.json())
        .then(data => {
            horarioSelect.innerHTML = '';

            if (data.length === 0) {
                horarioSelect.innerHTML = '<option>No hay horarios disponibles</option>';
                return;
            }

            data.forEach(h => {
                const opt = document.createElement('option');
                opt.value = h.id_horario;
                opt.textContent = `${h.hora_inicio} - ${h.hora_fin}`;
                horarioSelect.appendChild(opt);
            });
        });
}