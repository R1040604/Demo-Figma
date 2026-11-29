<?php

declare(strict_types=1);

namespace Figma;

class Circle extends Shape
{
    public function __construct(
        string $color,
        int $x,
        int $y,
        private int $diameter
    ) {
        parent::__construct($color, $x, $y);
    }

    public function getDiameter(): int
    {
        return $this->diameter;
    }

    public function setDiameter(int $diameter): void
    {
        $this->diameter = $diameter;
    }

    public function draw(): string
    {
        $color = htmlspecialchars($this->color, ENT_QUOTES, 'UTF-8');

        return sprintf(
            '<div class="shape circle" style="left:%dpx;top:%dpx;width:%dpx;height:%dpx;background:%s;"></div>',
            $this->x,
            $this->y,
            $this->diameter,
            $this->diameter,
            $color
        );
    }
}
