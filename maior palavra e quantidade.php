<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

$palavras = preg_split('/\s+/', $livro);

$maiorPalavra = "";

foreach ($palavras as $palavra) {

    $palavra = trim($palavra, ".,;:!?\"'()[]{}<>");

    if (preg_match('/\.com|\.br|\.blogspot/i', $palavra)) {
        continue;
    }

    if (preg_match('/^[\p{L}]+$/u', $palavra)) {

        if (mb_strlen($palavra, "UTF-8") > mb_strlen($maiorPalavra, "UTF-8")) {

            $maiorPalavra = $palavra;

        }

    }

}

echo "A maior palavra do livro é: " . $maiorPalavra . "<br>";

echo "Quantidade de letras: " . mb_strlen($maiorPalavra, "UTF-8");

?>
