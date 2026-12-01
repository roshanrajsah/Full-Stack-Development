
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
<?php


$name = "Roshan";
echo "<h1>Hello, World!</h1>";
echo "<p>Welcome, $name. This is my first PHP program.</p>";
 $categories = ["Laptops", "Phones", "Accessories", "Audio"];

 foreach ($categories as $value) {
    echo $value . "<br>";
}

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];
echo $product["name"];
foreach($product as $productKey => $productVal){
	echo "{$productKey}:{$productVal} <br>";
}

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25]
 
];

print_r($products[1]["name"]);
foreach( $products as $prod){
	echo "product:".$prod["name"]."<br>";
}

/* Array Filter */

$filteredproduct = array_filter($products, fn($value)=>$value["price"] >500);
print_r($filteredproduct);

$filteredproduct = array_filter($products, fn($value)=>$value["stock"] < 10);
print_r($filteredproduct);

/* Array map */

$mappedProduct = array_map(fn($value) => $value ["name"] , $products);
print_r($mappedProduct);

$mappedProduct = array_map(fn($value) => $value ["name"]. $value ["price"] , $products);
print_r($mappedProduct);

/* Array reduce (use 2 parameter)*/

$reduceProduct = array_reduce($products, fn($sum, $value)=> $sum +($value['price']* $value['stock']),0) ;
	print_r( $reduceProduct);

$countProduct = array_reduce($products, fn($carry, $product) => $carry + $product["stock"], 0);
print_r($countProduct);

$reversedProducts = array_reverse($products);
echo "Original:\n";
print_r($products);
echo "Reversed:\n";
print_r($reversedProducts);

function formatPrice($price) {
    return "Rs. " . number_format($price);
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}

require_once "functions.php";

$products = [
    ["name" => "Laptop", "price" => 85000, "stock" => 5],
    ["name" => "Phone", "price" => 45000, "stock" => 10],
    ["name" => "Mouse", "price" => 850, "stock" => 25],
    ["name" => "Keyboard", "price" => 950, "stock" => 15],
];

echo "<pre>";

echo "All products:\n";
foreach ($products as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "\n";
}

echo "\nProducts under Rs. 1,000:\n";
$affordableProducts = getProductsUnderPrice($products, 1000);

foreach ($affordableProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "\n";
}

echo "</pre>";


?>
</body>
</html>

