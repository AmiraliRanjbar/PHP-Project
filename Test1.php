<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // $txt = "PHP";
    // echo "I Love a $txt";

    // var_dump(5);
    // var_dump("John");
    // var_dump(3.14);
    // var_dump(true)

    // $x = "John";
    // echo $x

    
    // $cars = array("Product1" , "Product2" , "Product3");
    // var_dump($cars);

    // class Car {
    //     public $color;
    //     public $model;

    //     public function __construct($color, $model){
    //         $this->color = $color;
    //         $this->model = $model

    //     }
    //     public function message() {
    //         return "My Car is a" . $this->color . " " . $this->model . "!";
    //     }
    // }

    // $myCar = new Car("red" , "volvo");
    // var_dump($myCar)

    // echo (pi());

    define('Product1', 'Product1 Information');
    echo Product1;

    define('Product2', 'Product2 Information');
    echo Product2;

    
    // echo __DIR__;

    // $t = 20;
    // if($t < 20) {
    //     echo "Product Code is True";
    // } else {
    //     echo "Product Code is false";
    // }
    

    $Productinfo = "123456";

    switch($Productinfo) {
        case "123456":
            echo "Product ID is True";
            break;

            case "123568" : 
                echo "Product ID is False";
                break;


                case "1239823":
                    echo "Product ID is : False";
                    break;
                    default:
                    echo "Your Product ID is not";
    }
    
     ?>
    
</body>
</html>