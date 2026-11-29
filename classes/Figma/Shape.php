<?php

declare(strict_types=1);

namespace Figma;

abstract class Shape implements iShape
{
    public function __construct(
        protected string $color,
        protected int $x,
        protected int $y
    ) {
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }

    public function getX(): int
    {
        return $this->x;
    }

    public function setX(int $x): void
    {
        $this->x = $x;
    }

    public function getY(): int
    {
        return $this->y;
    }

    public function setY(int $y): void
    {
        $this->y = $y;
    }

    abstract public function draw(): string;
}
