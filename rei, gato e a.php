<?php

// le o livro
$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

// converte para letras minúsculas
$livro = mb_strtolower($livro, "UTF-8");

// palavras pesquisadas
$palavras = ["rei", "gato", "a"];

foreach ($palavras as $palavra) {

    // conta com substr_count()
    $contagem1 = substr_count($livro, $palavra);

    // conta com preg_match_all()
    preg_match_all('/\b' . $palavra . '\b/u', $livro, $resultado);
    $contagem2 = count($resultado[0]);

    echo "$palavra:<br>";
    echo "substr_count(): $contagem1<br>";
    echo "preg_match_all(): $contagem2<br><br>";
}

?>
