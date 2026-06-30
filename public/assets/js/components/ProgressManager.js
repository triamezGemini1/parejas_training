const STORAGE_KEY = 'domino_maestro_progress';

const DEFAULT_STATS = {
    aciertos: 0,
    neutrales: 0,
    riesgos: 0,
    total_jugadas: 0,
};

function initStorage() {
    if (!localStorage.getItem(STORAGE_KEY)) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({ ...DEFAULT_STATS }));
    }
}

function readStats() {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return { ...DEFAULT_STATS };
    try {
        return JSON.parse(raw);
    } catch {
        return { ...DEFAULT_STATS };
    }
}

function writeStats(stats) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(stats));
}

function logDecision(type) {
    const stats = readStats();

    if (type === 'success') {
        stats.aciertos++;
    } else if (type === 'warning') {
        stats.neutrales++;
    } else if (type === 'danger') {
        stats.riesgos++;
    }

    stats.total_jugadas++;
    writeStats(stats);
}

function getStats() {
    const stats = readStats();
    const eficiencia = stats.total_jugadas > 0
        ? Math.round((stats.aciertos / stats.total_jugadas) * 100)
        : 0;

    return {
        ...stats,
        eficiencia_tactica: eficiencia,
    };
}

function resetStats() {
    writeStats({ ...DEFAULT_STATS });
}

export { initStorage, logDecision, getStats, resetStats };
