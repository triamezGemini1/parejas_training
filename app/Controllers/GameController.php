<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\JsonResponse;
use App\Services\DominoLogic;
use App\Services\DominoAdvisor;

class GameController
{
    private DominoLogic  $logic;
    private DominoAdvisor $advisor;

    public function __construct()
    {
        $this->logic   = new DominoLogic();
        $this->advisor = new DominoAdvisor();
    }

    /**
     * POST body (JSON):
     * {
     *   "hand": [[1,2], [3,3], [5,0]],
     *   "left_end": 1,
     *   "right_end": 5
     * }
     */
    public function validateMoves(Request $request): JsonResponse
    {
        $data = $request->getBodyParams();

        $hand     = $data['hand'] ?? null;
        $leftEnd  = $data['left_end'] ?? null;
        $rightEnd = $data['right_end'] ?? null;

        if ($hand === null || $leftEnd === null || $rightEnd === null) {
            return JsonResponse::badRequest(
                'Se requieren: hand (array), left_end (int), right_end (int)'
            );
        }

        if (!is_array($hand)) {
            return JsonResponse::badRequest('hand debe ser un array de fichas');
        }

        $legalMoves = $this->logic->getLegalMoves($hand, (int) $leftEnd, (int) $rightEnd);

        $enrichedMoves = [];
        foreach ($legalMoves as $move) {
            $tile   = [$move['side_a'], $move['side_b']];
            $advice = $this->advisor->getRecommendation($tile, $move['play_on'], $hand);

            $enrichedMoves[] = [
                ...$move,
                'recommendation' => $advice['type'],
                'explanation'    => $advice['explanation'],
            ];
        }

        return new JsonResponse([
            'status'      => 'ok',
            'left_end'    => (int) $leftEnd,
            'right_end'   => (int) $rightEnd,
            'total_moves' => count($enrichedMoves),
            'moves'       => $enrichedMoves,
        ], 200);
    }
}
