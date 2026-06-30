import { api } from './api/apiClient.js';
import { DominoTile } from './components/DominoTile.js';
import { initStorage, logDecision, getStats, resetStats } from './components/ProgressManager.js';

const app = document.getElementById('app');
const tabsContainer = document.getElementById('tabs');
let activeTab = 'lessons';

const TITLES = { success: 'Recomendada', warning: 'Neutral', danger: 'Riesgosa' };
const ICONS  = { success: '\u2705', warning: '\u26a0\ufe0f', danger: '\u26a0\ufe0f' };
const COLORS = { success: 'success', warning: 'warning', danger: 'danger' };

function renderLoading() {
    app.innerHTML = `<div class="card" style="text-align:center"><div class="spinner" style="margin:0 auto"></div><p style="margin-top:0.75rem;color:var(--color-text-light);font-size:0.9rem">Cargando...</p></div>`;
}

function renderError(message) {
    app.innerHTML = `<div class="message message--error"><strong>Error:</strong> ${message}</div><button class="btn btn--secondary" id="btn-retry">Reintentar</button>`;
    document.getElementById('btn-retry')?.addEventListener('click', () => loadTab(activeTab));
}

function renderDashboard(container) {
    const s = getStats();
    const max = Math.max(s.total_jugadas, 1);
    const pctA = Math.round((s.aciertos / max) * 100);
    const pctN = Math.round((s.neutrales / max) * 100);
    const pctR = Math.round((s.riesgos / max) * 100);

    const panel = document.createElement('div');
    panel.className = 'dashboard';
    panel.innerHTML = `
        <div class="dashboard__title">Tu Progreso</div>
        <div class="dashboard__main">
            <div class="dashboard__efficiency">${s.eficiencia_tactica}%<small>Eficiencia</small></div>
            <div class="dashboard__bars">
                <div class="stat-bar"><span class="stat-bar__label">Aciertos</span><div class="stat-bar__track"><div class="stat-bar__fill stat-bar__fill--success" style="width:${pctA}%"></div></div><span class="stat-bar__value">${s.aciertos}</span></div>
                <div class="stat-bar"><span class="stat-bar__label">Neutrales</span><div class="stat-bar__track"><div class="stat-bar__fill stat-bar__fill--warning" style="width:${pctN}%"></div></div><span class="stat-bar__value">${s.neutrales}</span></div>
                <div class="stat-bar"><span class="stat-bar__label">Riesgos</span><div class="stat-bar__track"><div class="stat-bar__fill stat-bar__fill--danger" style="width:${pctR}%"></div></div><span class="stat-bar__value">${s.riesgos}</span></div>
            </div>
        </div>
        <div class="dashboard__footer"><button class="btn btn--danger btn--sm" id="btn-reset-stats">Reiniciar</button></div>
    `;
    container.appendChild(panel);

    panel.querySelector('#btn-reset-stats').addEventListener('click', () => {
        resetStats();
        renderDashboard(container);
    });
}

function renderLessons(lessons) {
    if (!lessons.length) { app.innerHTML = '<div class="message message--success">No hay lecciones disponibles.</div>'; return; }
    app.innerHTML = '';
    renderDashboard(app);
    const list = document.createElement('div');
    list.className = 'lesson-list';
    list.innerHTML = lessons.map(l => `<article class="lesson-card"><div class="lesson-card__header"><h3 class="lesson-card__title">${l.titulo}</h3><span class="lesson-card__level lesson-card__level--${l.nivel.toLowerCase()}">${l.nivel}</span></div><div class="lesson-card__meta"><span class="lesson-card__category">${l.categoria}</span><span class="lesson-card__duration">${l.duracion_estimada}</span></div><p class="lesson-card__content">${l.contenido}</p></article>`).join('');
    app.appendChild(list);
}

function renderGlossary(terms) {
    if (!terms.length) { app.innerHTML = '<div class="message message--success">No hay términos disponibles.</div>'; return; }
    app.innerHTML = `<ul class="glossary-list">${terms.map(t => `<li class="glossary-item"><h4 class="glossary-item__term">${t.termino}</h4><p class="glossary-item__def">${t.definicion}</p></li>`).join('')}</ul>`;
}

function showFeedback(panel, move) {
    const cls = `feedback-${move.recommendation}`;
    panel.className = `feedback-panel ${cls}`;
    panel.innerHTML = `<div class="feedback-panel__title">${ICONS[move.recommendation]} ${TITLES[move.recommendation]}</div><p class="feedback-panel__text">${move.explanation}</p>`;
    panel.style.display = 'block';
}

async function renderPractice() {
    const boardTiles = [
        { a: 6, b: 6, o: 'horizontal' },
        { a: 6, b: 4, o: 'horizontal' },
        { a: 4, b: 1, o: 'horizontal' },
    ];
    const handTiles = [
        { a: 1, b: 2, o: 'horizontal' },
        { a: 3, b: 3, o: 'horizontal' },
        { a: 4, b: 5, o: 'horizontal' },
        { a: 0, b: 2, o: 'horizontal' },
        { a: 6, b: 1, o: 'horizontal' },
        { a: 5, b: 5, o: 'horizontal' },
        { a: 2, b: 3, o: 'horizontal' },
    ];

    const leftEnd = 6, rightEnd = 1;
    let movesData = [];
    try {
        const hand = handTiles.map(t => [t.a, t.b]);
        const result = await api.validateMoves(hand, leftEnd, rightEnd);
        movesData = result.data?.moves || [];
    } catch (e) { console.warn('Validación no disponible:', e.message); }

    const playableMap = new Map();
    movesData.forEach(m => playableMap.set(m.hand_index, m));

    app.innerHTML = '';

    const boardSection = document.createElement('div');
    boardSection.innerHTML = `<div class="board-label">Mesa de Juego</div>`;
    const board = document.createElement('div');
    board.className = 'game-board';
    boardTiles.forEach(t => board.appendChild(DominoTile(t.a, t.b, t.o)));
    boardSection.appendChild(board);

    const handSection = document.createElement('div');
    handSection.innerHTML = `<div class="hand-label">Tu Mano</div>`;
    const hand = document.createElement('div');
    hand.className = 'player-hand';

    const feedbackPanel = document.createElement('div');
    feedbackPanel.className = 'feedback-panel';
    feedbackPanel.style.display = 'none';

    handTiles.forEach((t, i) => {
        const tile = DominoTile(t.a, t.b, t.o);
        if (playableMap.has(i)) {
            tile.classList.add('tile-playable');
            tile.addEventListener('click', () => {
                hand.querySelectorAll('.tile-playable').forEach(el => el.classList.remove('tile-selected'));
                tile.classList.add('tile-selected');
                const move = playableMap.get(i);
                showFeedback(feedbackPanel, move);
                logDecision(move.recommendation);
            });
        } else {
            tile.classList.add('tile-disabled');
        }
        hand.appendChild(tile);
    });

    handSection.appendChild(hand);
    app.appendChild(boardSection);
    app.appendChild(handSection);
    app.appendChild(feedbackPanel);
}

async function loadTab(tab) {
    activeTab = tab;
    updateTabButtons();
    if (tab === 'practice') { await renderPractice(); return; }
    renderLoading();
    try {
        const result = tab === 'lessons' ? await api.getLessons() : await api.getGlossary();
        tab === 'lessons' ? renderLessons(result.data?.data || []) : renderGlossary(result.data?.data || []);
    } catch (error) { renderError(error.message); }
}

function updateTabButtons() {
    tabsContainer.querySelectorAll('.tabs__btn').forEach(btn => btn.classList.toggle('tabs__btn--active', btn.dataset.tab === activeTab));
}

tabsContainer.addEventListener('click', e => {
    const btn = e.target.closest('.tabs__btn');
    if (btn?.dataset.tab) loadTab(btn.dataset.tab);
});

document.addEventListener('DOMContentLoaded', () => {
    initStorage();
    loadTab('lessons');
});
