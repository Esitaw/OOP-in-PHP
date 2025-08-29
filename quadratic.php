<?php
class QuadraticEquation {
    private $a;
    private $b;
    private $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA() { return $this->a; }
    public function getB() { return $this->b; }
    public function getC() { return $this->c; }

    public function getDiscriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    public function getRoot1() {
        $disc = $this->getDiscriminant();
        if ($disc < 0) {
            return null;
        }
        return (-$this->b + sqrt($disc)) / (2 * $this->a);
    }

    public function getRoot2() {
        $disc = $this->getDiscriminant();
        if ($disc < 0) {
            return null;
        }
        return (-$this->b - sqrt($disc)) / (2 * $this->a);
    }
}

$eq = new QuadraticEquation(1, -3, 2); 
$discriminant = $eq->getDiscriminant();
$root1 = $eq->getRoot1();
$root2 = $eq->getRoot2();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quadratic Equation Solver</title>
</head>
<body>
    <h1>Quadratic Equation Solver</h1>
    <p><strong>Equation:</strong> <?= $eq->getA(); ?>x² + <?= $eq->getB(); ?>x + <?= $eq->getC(); ?> = 0</p>
    <p><strong>Discriminant:</strong> <?= $discriminant; ?></p>
    <p><strong>Root 1:</strong> <?= $root1 !== null ? $root1 : "No real root"; ?></p>
    <p><strong>Root 2:</strong> <?= $root2 !== null ? $root2 : "No real root"; ?></p>
</body>
</html>
