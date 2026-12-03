<?php

/**
 * Funciones globales de ayuda (cargadas desde composer.json -> autoload.files).
 */

if (! function_exists('money')) {
    /** Formatea un importe como moneda española: 1.234,50 € */
    function money(float|int $amount): string
    {
        return number_format($amount, 2, ',', '.') . ' €';
    }
}

if (! function_exists('free_shipping_threshold')) {
    function free_shipping_threshold(): float
    {
        return 100.0;
    }
}

if (! function_exists('shipping_cost')) {
    /** Calcula el envío según el tipo de entrega y el subtotal ya con descuento. */
    function shipping_cost(string $delivery, float $subtotalAfterDiscount): float
    {
        $rates = ['estandar' => 4.95, 'express' => 9.95]; // array asociativo
        if ($subtotalAfterDiscount <= 0) {
            return 0.0;
        }
        if ($delivery === 'estandar' && $subtotalAfterDiscount >= free_shipping_threshold()) {
            return 0.0;
        }
        return $rates[$delivery] ?? $rates['estandar'];
    }
}

if (! function_exists('size_chart')) {
    /** Matriz de equivalencias de tallas [EU, US, UK, cm]. */
    function size_chart(): array
    {
        return [
            [38, 5.5, 5, 24.0],
            [39, 6.5, 6, 24.5],
            [40, 7, 6.5, 25.0],
            [41, 8, 7.5, 26.0],
            [42, 8.5, 8, 26.5],
            [43, 9.5, 9, 27.5],
            [44, 10, 9.5, 28.0],
            [45, 11, 10.5, 29.0],
            [46, 12, 11, 30.0],
        ];
    }
}
