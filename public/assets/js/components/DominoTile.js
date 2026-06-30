const DOT_POSITIONS = {
    0: [],
    1: [5],
    2: [3, 7],
    3: [3, 5, 7],
    4: [1, 3, 7, 9],
    5: [1, 3, 5, 7, 9],
    6: [1, 4, 7, 3, 6, 9],
};

function createHalf(value) {
    const half = document.createElement('div');
    half.classList.add('domino-half');

    for (let i = 1; i <= 9; i++) {
        const dot = document.createElement('div');
        dot.classList.add('domino-dot');
        if (!DOT_POSITIONS[value]?.includes(i)) {
            dot.classList.add('empty');
        }
        half.appendChild(dot);
    }
    return half;
}

function DominoTile(sideA, sideB, orientation = 'horizontal') {
    const tile = document.createElement('div');
    tile.classList.add('domino-tile', orientation);

    tile.appendChild(createHalf(sideA));

    const divider = document.createElement('div');
    divider.classList.add('domino-divider');
    tile.appendChild(divider);

    tile.appendChild(createHalf(sideB));

    return tile;
}

export { DominoTile };
