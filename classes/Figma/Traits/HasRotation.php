<?php

declare(strict_types=1);

namespace Figma\Traits;

trait HasRotation
{
    private int $rotation = 0;

    public function getRotation(): int
    {
        return $this->rotation;
    }

    public function setRotation(int $rotation): void
    {
        $this->rotation = $rotation;
    }
}
