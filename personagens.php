<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

$livro = mb_strtolower($livro, "UTF-8");

$personagens = ["chapeleiro", "coelho", "gato", "lagarta", "duquesa", "lebre", "grifo", "tartaruga"];

foreach ($personagens as $personagem) {

    $quantidade = substr_count($livro, $personagem);

    echo ucfirst($personagem) . " aparece " . $quantidade . " vezes.<br>";

}

?>
