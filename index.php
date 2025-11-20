<?php

$dane_bazowe = [7, 3, 1, 6, 9, 5, 4, 10, 2, 2];


function odczytaj_komorke($tablica, $numer_komorki) {
    return $tablica[$numer_komorki];
}

function zmien_komorke($tablica, $numer_komorki, $nowa_wartosc) {
    $tablica[$numer_komorki] = $nowa_wartosc;
    return $tablica;
}


function skopiuj_tablice($zrodlo) {
    $kopia = [];
    for ($i = 0; $i < count($zrodlo); $i++) {
        $kopia[$i] = $zrodlo[$i];
    }
    return $kopia;
}

function sumuj_indeksy($tablica_a, $tablica_b) {
    $wynik = [];
    for ($i = 0; $i < count($tablica_a); $i++) {
        $wynik[$i] = $tablica_a[$i] + $tablica_b[$i];
    }
    return $wynik;
}

function odwroc_kolejnosc_i_przepisz($zrodlo) {
    $wynik = [];
    $n = count($zrodlo);
    for ($i = 0; $i < $n; $i++) {
        $wynik[$i] = $zrodlo[$n - 1 - $i];
    }
    return $wynik;
}

function oblicz_srednia($tablica) {
    return array_sum($tablica) / count($tablica);
}

function znajdz_maksimum($tablica) {
    return max($tablica);
}

echo "<h2>Zadanie 2.1: Odczyt 5. komórki</h2>";
echo "5. komórka ma wartość: " . odczytaj_komorke($dane_bazowe, 4) . "<br>";

echo "<h2>Zadanie 2.2: Modyfikacja 7. komórki</h2>";
$dane_bazowe = zmien_komorke($dane_bazowe, 6, 12);
echo "Nowa wartość 7. komórki: " . $dane_bazowe[6] . "<br>";

echo "<h2>Zadanie 3.1: Kopiowanie tablicy</h2>";
$tablica_kopia = skopiuj_tablice($dane_bazowe);
echo "Tablica skopiowana.<br>";

echo "<h2>Zadanie 3.2: Sumowanie indeksów</h2>";
$tablica_sum = sumuj_indeksy($dane_bazowe, $tablica_kopia);
echo "Tablica sum utworzona.<br>";

echo "<h2>Zadanie 3.3: Odwrócenie kolejności tablicy</h2>";
$tablica_kopia = odwroc_kolejnosc_i_przepisz($dane_bazowe);
echo "Tablica odwrócona.<br>";

echo "<h2>Zadanie 4.1: Średnia wartości</h2>";
echo "Średnia tablicy dane_bazowe: " . oblicz_srednia($dane_bazowe) . "<br>";

echo "<h2>Zadanie 4.2: Maksymalna wartość</h2>";
echo "Maksymalna wartość w tablica_sum: " . znajdz_maksimum($tablica_sum) . "<br>";


echo "<h2>Podgląd wszystkich tablic:</h2>";

echo "<pre>";
echo "dane_bazowe:\n";
print_r($dane_bazowe);

echo "tablica_kopia (odwrócona):\n";
print_r($tablica_kopia);

echo "tablica_sum:\n";
print_r($tablica_sum);
echo "</pre>";

?>
