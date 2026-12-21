<?php
$numero=rand(1,14);
$dni=["t","r","w","a","g","m","y","f","p","d","x","b","n","j","z","s","q","v","h","l","c","k","e"];
$resto=$numero%23;
echo"$resto";
$dni=$dni[$resto];
var_dump($dni);