<?php

declare(strict_types=1);

namespace App\Services;

class DominoLogic
{
    /**
     * Returns which tiles from the hand can be legally played
     * and on which end(s) of the board.
     *
     * @param array $hand     Array of tiles, e.g. [[1,2], [3,3], [5,0]]
     * @param int   $leftEnd  Value at the left end of the board
     * @param int   $rightEnd Value at the right end of the board
     * @return array Each entry: [hand_index, side_a, side_b, play_on]
     */
    public function getLegalMoves(array $hand, int $leftEnd, int $rightEnd): array
    {
        $moves = [];

        foreach ($hand as $index => $tile) {
            if (!is_array($tile) || count($tile) !== 2) {
                continue;
            }

            [$a, $b] = $tile;
            $playOn = $this->determineSide($a, $b, $leftEnd, $rightEnd);

            if ($playOn !== null) {
                $moves[] = [
                    'hand_index' => $index,
                    'side_a'     => (int) $a,
                    'side_b'     => (int) $b,
                    'play_on'    => $playOn,
                ];
            }
        }

        return $moves;
    }

    /**
     * Determines on which end(s) a tile can be placed.
     * Returns 'left', 'right', 'both', or null if no valid play.
     */
    public function determineSide(int $a, int $b, int $leftEnd, int $rightEnd): ?string
    {
        $canLeft  = ($a === $leftEnd || $b === $leftEnd);
        $canRight = ($a === $rightEnd || $b === $rightEnd);

        if ($canLeft && $canRight) {
            return 'both';
        }
        if ($canLeft) {
            return 'left';
        }
        if ($canRight) {
            return 'right';
        }

        return null;
    }

    /**
     * Checks if a specific move is legal.
     */
    public function isMoveLegal(array $tile, int $leftEnd, int $rightEnd): bool
    {
        return $this->determineSide($tile[0], $tile[1], $leftEnd, $rightEnd) !== null;
    }

    /**
     * Counts how many tiles in the hand match a given end value.
     */
    public function countMatches(array $hand, int $endValue): int
    {
        $count = 0;
        foreach ($hand as $tile) {
            if (is_array($tile) && count($tile) === 2) {
                if ($tile[0] === $endValue || $tile[1] === $endValue) {
                    $count++;
                }
            }
        }
        return $count;
    }
}
