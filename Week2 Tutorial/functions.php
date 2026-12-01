<?php
function formatPrice($price) {
    return "Rs. " . number_format($price);
}
foreach ($products as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "\n";
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}
$affordableProducts = getProductsUnderPrice($products, 1000);
foreach ($affordableProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "\n";
}

function formatPrice($price) {
    return "Rs. " . number_format($price);
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}
function formatPrice($price) {
    return "Rs. " . number_format($price);
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}

$affordableProducts = getProductsUnderPrice($products, 1000);

foreach ($affordableProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "\n";
}
?>