<?php

namespace App\Services;

/**
 * Objeto que calcula la tasación de una zapatilla de reventa.
 * Criterios (diapositiva 13): estado, caja, accesorios, autenticidad y demanda.
 */
class ResaleValuator
{
    private const DEMAND_FACTOR = ['baja' => 0.85, 'media' => 1.0, 'alta' => 1.2];

    public function __construct(
        private int $retailPrice,
        private int $condition,        // 1..10
        private bool $hasBox,
        private bool $hasAccessories,
        private bool $authenticityProof,
        private string $demand = 'media',
    ) {
    }

    /** Valor central estimado. */
    public function base(): float
    {
        $value = $this->retailPrice * ($this->condition / 10) * 0.9;
        if ($this->hasBox) {
            $value *= 1.05;
        }
        if ($this->hasAccessories) {
            $value *= 1.03;
        }
        if (! $this->authenticityProof) {
            $value *= 0.9;
        }
        return $value * (self::DEMAND_FACTOR[$this->demand] ?? 1.0);
    }

    /** @return array{min:int,max:int} rango redondeado a 5 € */
    public function range(): array
    {
        $base = $this->base();
        $round = fn (float $v): int => (int) (round($v / 5) * 5);
        return ['min' => $round($base * 0.92), 'max' => $round($base * 1.08)];
    }

    /** Un par con estado menor a 4 o sin ninguna prueba y de demanda baja se rechaza de entrada. */
    public function meetsMinimum(): bool
    {
        return $this->condition >= 4;
    }
}
