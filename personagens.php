<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

$livro = mb_strtolower($livro, "UTF-8");

$personagens = ["chapeleiro", "coelho", "gato", "lagarta", "duquesa", "lebre", "grifo", "tartaruga"];

echo "<pre>";

echo str_pad("Personagem", 20) . str_pad("Quantidade", 15) . "\n";

echo str_repeat("-", 35) . "\n";

foreach ($personagens as $personagem) {

    $quantidade = substr_count($livro, $personagem);

    echo str_pad(ucfirst($personagem), 20);
    echo str_pad(number_format($quantidade, 0, ',', '.'), 15);
    echo "\n";

}

echo "</pre>";

?>
