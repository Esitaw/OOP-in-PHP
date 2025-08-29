<?php
class Rectangle {
    private float $width;
    private float $height;

    public function __construct(float $width = 1.0, float $height = 1.0) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea(): float {
        return $this->width * $this->height;
    }

    public function getPerimeter(): float {
        return 2 * ($this->width + $this->height);
    }

    public function getWidth(): float {
        return $this->width;
    }

    public function getHeight(): float {
        return $this->height;
    }
}

// Example usage
$rect1 = new Rectangle(); // default 1x1
$rect2 = new Rectangle(5, 3); // custom size
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rectangle Example</title>
</head>
<body>
    <h1>Rectangle Calculations</h1>

    <h2>Rectangle 1 (Default: 1 x 1)</h2>
    <p>Area: <?= $rect1->getArea(); ?></p>
    <p>Perimeter: <?= $rect1->getPerimeter(); ?></p>

    <h2>Rectangle 2 (Custom: 5 x 3)</h2>
    <p>Area: <?= $rect2->getArea(); ?></p>
    <p>Perimeter: <?= $rect2->getPerimeter(); ?></p>
</body>
</html>
