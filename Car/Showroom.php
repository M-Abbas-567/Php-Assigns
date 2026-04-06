<?php

class Car {
    public $make;
    public $model;
    public $price;

    public function __construct($make, $model, $price) {
        $this->make = $make;
        $this->model = $model;
        $this->price = $price;
    }

    public function getDetails() {
        return "This is a {$this->make} {$this->model} priced at Rs. {$this->price}";
    }
}

$car1 = new Car("Honda", "Civic", "50,00,000");
$car2 = new Car("Toyota", "Corolla", "45,00,000");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PakWheels Showroom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row">

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Honda Civic</h5>
                    <p class="card-text">
                        <?php echo $car1->getDetails(); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Toyota Corolla</h5>
                    <p class="card-text">
                        <?php echo $car2->getDetails(); ?>
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>