<?php
$local = "data.json";

$cep = htmlspecialchars(trim($_GET['cep']));

$url = "https://viacep.com.br/ws/$cep/json";

$response = file_get_contents($url);

$data = json_decode($response, true);

if (!$response) {
    die("Erro ao acessar a API!");
}

if (isset($data['erro'])) {
    die("CEP não encontardo");
}

$save = json_decode(file_get_contents($local, true));
$novo = [
    "cep" => $data
];
$save[] = $novo;
file_put_contents($local, json_encode($save));

echo "<pre>";
print_r($data);
echo "</pre>";

