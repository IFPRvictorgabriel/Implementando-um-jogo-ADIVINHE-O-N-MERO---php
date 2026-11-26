

<?php

$chute = (int) readline("Digite um numero: ");

if ($chute == 42) {
    print("Voce venceu!");
} else {
    if ($chute > 42) {
        print("Chute muito alto!");
    } else {
        print("Chute muito baixo!");
    }
}

?>
    