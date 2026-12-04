<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

$sufixo = "mente";

$quantidade = substr_count($livro, $sufixo);

echo "O sufixo mente aparece " . $quantidade . " vezes no livro.";

?>
