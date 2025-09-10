<?php 

// array indice e array assoc
$frutas = ["maça", "banana", "laranja"];

echo $frutas[1];

$pessoa = [
    "nome" => "ana", 
    "idade" => 25
];

echo $pessoa["idade"];
//

// array push
$frutas = ["maçã", "banana"]; 


array_push($frutas, "laranja");

print_r($frutas);



// splice
$numeros = [1, 2, 3, 4, 5];
array_splice($numeros,  1, 2 );
print_r( $numeros); 



// shift
$frutas = ["maçã", "banana", "laranja"];


$primeira = array_shift($frutas);

print_r($frutas);  
echo $primeira;     


// in array
$frutas = ["maçã", "banana", "laranja"];

if (in_array("banana" , $frutas)) {
    echo "Banana está no array!";
} else {
    echo "Banana não está no array!";
}

// array map

$numeros = [1, 2, 3, 4];

$dobrados = array_map(function($n) {
    return $n * 2;
}, $numeros);

print_r($dobrados);


// array walk

$numeros = [1, 2, 3, 4];


array_walk($numeros, function(&$n) {
    $n += 10;
});

print_r($numeros);

// array search
$frutas = ["maçã", "banana", "laranja"];


$indice = array_search("banana", $frutas);

echo $indice;

// array keys
$frutas = [
    "a" => "maçã",
    "b" => "banana",
    "c" => "laranja"
];

$chaves = array_keys($frutas);

print_r($chaves);



// array filter
$numeros = [1, 2, 3, 4, 5, 6];

$pares = array_filter($numeros, function($n) {
    return $n % 2 == 0;
});

print_r($pares);

// arrey keys exists
$frutas = [
    "a" => "maçã",
    "b" => "banana",
    "c" => "laranja"
];


if (array_key_exists("b", $frutas)) {
    echo "A chave 'b' existe!";
} else {
    echo "A chave 'b' não existe!";
}

// isset

$nome = "Leonardo";
$idade = null;


if (isset($nome)) {
    echo "$nome existe!";
} else {
    echo "\$nome não existe ou é nula";
}


if (isset($idade)) {
    echo " \$idade existe!";
} else {
    echo " \$idade não existe ou é nula";
}
?>
