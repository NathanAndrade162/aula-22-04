<?php
echo "Página principal!!";
$nome = "Nathan Peso";
$idade = 17;
$comida = "pizza" ;
$objeto ="cadeira" ;
echo "<br>";
echo "Olá, meu nome é $nome ";
echo "<br>";
echo "tenho 17 anos";
echo "<br>";
echo "moro no Acre";
echo "<br>";
echo "gosto de assistir star wars";
echo "<br>";
function soma($n1,$n2){ ;
    $resultado =  $n1 + $n2;
    return "a soma de $n1 e $n2 e $resultado";
}
echo soma("10","25");
echo "<br>";
function divisão($n1,$n2){ ;
    $resultado =  $n1 / $n2;
    return "a divisão de $n1 e $n2 e $resultado";
}
echo divisão("20","5");
echo "<br>";
function multiplicação($n1,$n2){ ;
    $resultado =  $n1 * $n2;
    return "a mutiplicação de $n1 e $n2 e $resultado";
}
echo multiplicação("20","5");
echo "<br>";
function subtração($n1,$n2){ ;
    $resultado =  $n1 - $n2;
    return "a subtração de $n1 e $n2 e $resultado";
}
echo subtração("30","15");