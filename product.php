<?php

class Product{
    public $name;
    public $price;
    public $brand;
    public $image;
    public $description;
    public $tax;

    function getName(){
        return($this->name);
    }
    function priceAfterDiscount($number){
        $this->price -= ($number/100 * $this->price);
        return($this->price) ;
    }
    function getFinalPrice(){
        $finalPrice= $this->price+($this->tax/100 *$this->price);
        return($finalPrice);
    }
}

$product1=new Product();
$product1->name="iPhone 14";
$product1->price=20000 ;
$product1->brand="Apple";
$product1->image= "https://tse3.mm.bing.net/th/id/OIP.QvYUXGw84h8QzlnJ-P3QbwHaEX?pid=Api&h=220&P=0" ;
$product1->description="The latest iPhone with powerful performance and a high-quality camera.";
$product1->tax=15;
// $product1->getName();
echo"<br>";
// $product1->priceAfterDiscount(5);
echo"<br>";
// $product1->getFinalPrice();
// echo"<hr>";
$product2=new Product();
$product2->name="Samsung Galaxy S23";
$product2->price=18000;
$product2->brand="Samsung";
$product2->image="https://tse4.mm.bing.net/th/id/OIP.VllV23vd6qLei9ZRtDPkygHaEo?pid=Api&h=220&P=0" ;
$product2->description="A Samsung smartphone with long-lasting battery and stunning display.";
$product2->tax=12;
echo"<br>";
// $product2->getName();
echo"<br>";
// $product2->priceAfterDiscount(5);
echo"<br>";
// $product2->getFinalPrice();
// echo"<hr>";
$product3=new Product();
$product3->name="Dell XPS 15";
$product3->price=30000 ;
$product3->brand="Dell";
$product3->image= "https://tse4.mm.bing.net/th/id/OIP.f0Q94MTaRcVGqTVeXM1KJQHaEy?pid=Api&h=220&P=0";
$product3->description="A high-performance laptop ideal for programming and design.";
$product3->tax=10;
echo"<br>";
// $product3->getName();
echo"<br>";
// $product3->priceAfterDiscount(5);
echo"<br>";
// $product3->getFinalPrice();
$products=[$product1,$product2,$product3];
