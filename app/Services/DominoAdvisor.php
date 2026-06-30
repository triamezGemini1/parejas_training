<?php

declare(strict_types=1);

namespace App\Services;

class DominoAdvisor
{
    /**
     * Evaluates a tile and returns a pedagogical recommendation.
     *
     * @param array  $tile   The tile [a, b]
     * @param string $playOn 'left', 'right', or 'both'
     * @param array  $hand   Full hand for context analysis
     * @return array ['type' => string, 'explanation' => string]
     */
    public function getRecommendation(array $tile, string $playOn, array $hand): array
    {
        [$a, $b] = $tile;

        if ($this->isDouble($a, $b)) {
            return [
                'type'        => 'success',
                'explanation' => 'Doble: suéltalo pronto para no quedarte castigado con él.',
            ];
        }

        if ($this->playsToOwnPalo($a, $b, $hand)) {
            return [
                'type'        => 'success',
                'explanation' => 'Buena jugada: cuadra a un número que tienes en tu mano.',
            ];
        }

        if ($playOn === 'both') {
            return [
                'type'        => 'success',
                'explanation' => 'Jugada flexible: puedes elegir el lado que más te convenga.',
            ];
        }

        if ($this->isHighRisk($a, $b, $hand)) {
            return [
                'type'        => 'danger',
                'explanation' => 'Precaución: esta ficha puede abrir juego para el rival.',
            ];
        }

        return [
            'type'        => 'warning',
            'explanation' => 'Jugada neutral: no genera ventaja ni desventaja evidente.',
        ];
    }

    private function isDouble(int $a, int $b): bool
    {
        return $a === $b;
    }

    private function playsToOwnPalo(int $a, int $b, array $hand): bool
    {
        $countA = 0;
        $countB = 0;

        foreach ($hand as $tile) {
            if (!is_array($tile) || count($tile) !== 2) {
                continue;
            }
            if ($tile[0] === $a || $tile[1] === $a) {
                $countA++;
            }
            if ($tile[0] === $b || $tile[1] === $b) {
                $countB++;
            }
        }

        return $countA >= 3 || $countB >= 3;
    }

    private function isHighRisk(int $a, int $b, array $hand): bool
    {
        $countA = 0;
        $countB = 0;

        foreach ($hand as $tile) {
            if (!is_array($tile) || count($tile) !== 2) {
                continue;
            }
            if ($tile[0] === $a || $tile[1] === $a) {
                $countA++;
            }
            if ($tile[0] === $b || $tile[1] === $b) {
                $countB++;
            }
        }

        return $countA <= 1 && $countB <= 1;
    }
}
