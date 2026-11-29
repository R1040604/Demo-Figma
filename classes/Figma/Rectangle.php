<?php

declare(strict_types=1);

namespace Figma;

use Figma\Traits\HasRotation;

class Rectangle extends Shape
{
    use HasRotation;

    public function __construct(
        string $color,
        int $x,
        int $y,
        private int $width,
        private int $height,
        int $rotation = 0
    ) {
        parent::__construct($color, $x, $y);
        $this->rotation = $rotation;
    }

    public function getWidth(): int
    {
        return $this->width;
    }

    public function setWidth(int $width): void
    {
        $this->width = $width;
    }

    public function getHeight(): int
    {
        return $this->height;
    }

    public function setHeight(int $height): void
    {
        $this->height = $height;
    }

    public function draw(): string
    {
        $color = htmlspecialchars($this->color, ENT_QUOTES, 'UTF-8');

        return sprintf(
            '<div class="shape rectangle" style="left:%dpx;top:%dpx;width:%dpx;height:%dpx;background:%s;transform:rotate(%ddeg);"></div>',
            $this->x,
            $this->y,
            $this->width,
            $this->height,
            $color,
            $this->rotation
        );
    }
}
