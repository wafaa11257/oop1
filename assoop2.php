<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>*product details*<h1>
        <img src="<?php echo $pro1->image; ?>" alt="">
    <h1>*Book details*<h1>
        <?php 
        $book1 = new Book();
        $all_publishers=['AAA','BBB','CCC'];
        $book1->choose_Publisher($all_publishers); ?>
        <h3>publisher is <?php echo $book1->choose_Publisher($all_publishers); ?></h3>
    <table>
    <thead>
    <tr>
        <th>publisher<th>
    <tr>
    </thead>
    <tbody>
        <?php
        $book1 = new Book();
        $book1->set_Publisher(['AAA','BBB','CCC']);
        $publisher_list = $book1->show_Publisher();
        foreach($publisher_list as $publisher){
            echo '<tr>';
            echo '<td>' . $publisher . '</td>';
            echo '<tr>';
        }
        ?>
    </tbody>
    </table>
    <h1>*Baby car details*<h1>
        <table>
    <thead>
    <tr>
        <th>baby car materials<th>
    <tr>
    </thead>
    <tbody>
        <?php
        $car1 = new Babycar();
        $car1->display_Materials();
        $material_list = $car1->display_Materials();
        foreach($material_list as $materials){
            echo '<tr>';
            echo '<td>' . $materials . '</td>';
            echo '<tr>';
        }
        ?>
    </tbody>
    </table>
</body>
</html>

<?php

class Product {
    public $name;
    public $price;
    public $description;
    public $image;

    public function uploud_Img($img){
        $this->image = $img;
    }
    public function calc_Price($newprice){
        $this->price += $newprice ;
    }
    
}
$pro1 = new Product();
$pro1->uploud_Img("mot.jpg");
$pro1->image = "mot.jpg";
$pro1->calc_Price(5000);

class Book extends Product {
    private $publisher =[];
    public $writer;
    public $color;
    public $supplier;

    public function set_Publisher($publisher){
        $this->publisher = $publisher;
    }
    public function choose_Publisher($publishers){
        $random = array_rand($publishers);
        $this->publisher[] = $publishers[$random];
    }
    public function show_Publisher(){
        return $this->publisher;
    }
}
$book1 = new Book();
$book1->set_Publisher(['AAA','BBB','CCC']);
$all_publishers=['AAA','BBB','CCC'];
$book1->choose_Publisher($all_publishers);
$book1->show_Publisher();

class Babycar extends Product {
    public $age;
    public $weight;
    private $materials=['a','b','c'];
    private $specialtax;

    public function display_Materials(){
        return $this->materials;
    }

    public function get_Finalprice($tax){
        echo "final price is" . $this->price + $tax ;
    }
}
$car1 = new Babycar();
$car1->calc_Price(5000);
$car1->get_Finalprice(2000);
$car1->display_Materials();

