export type Horario = { dia_semana: number; abre: string; fecha: string };

const nomes = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

// "08:00:00" vira "08h" e "07:30:00" vira "07h30"
function formatarHora(hora: string): string {
    const [horas, minutos] = hora.split(':');

    return minutos === '00' ? `${horas}h` : `${horas}h${minutos}`;
}

// Junta os dias seguidos com o mesmo horário: "Seg a Sáb, 08h–18h"
export function resumirHorarios(horarios: Horario[]): string[] {
    const grupos: { inicio: string; fim: string; turnos: string }[] = [];
    let turnosDeOntem = '';

    // A semana começa na segunda (1) e termina no domingo (0)
    for (const dia of [1, 2, 3, 4, 5, 6, 0]) {
        const turnos = horarios
            .filter((horario) => horario.dia_semana === dia)
            .map((h) => `${formatarHora(h.abre)}–${formatarHora(h.fecha)}`)
            .join(' e ');

        if (turnos && turnos === turnosDeOntem) {
            grupos[grupos.length - 1].fim = nomes[dia];
        } else if (turnos) {
            grupos.push({ inicio: nomes[dia], fim: nomes[dia], turnos });
        }

        turnosDeOntem = turnos;
    }

    return grupos.map(({ inicio, fim, turnos }) =>
        inicio === fim
            ? `${inicio}, ${turnos}`
            : `${inicio} a ${fim}, ${turnos}`,
    );
}
