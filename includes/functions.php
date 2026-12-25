<?php

function e($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
}

function prikaziStatus($zadatak) {
    return $zadatak['zavrseno'] ? "Završeno ✅" : "U toku ⏳";
}