<?php

namespace App\DataTransferObjects;

class DynamicPriceResult
{
    public function __construct(
        public readonly float $price,
        public readonly float $basePrice,
        public readonly float $minPrice,
        public readonly float $maxPrice,
        public readonly array $components = []
    ) {
    }
}
