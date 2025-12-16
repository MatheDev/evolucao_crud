<?php 

// scrip com functions gerais em todo o sistema

function sanitizar($value) {
    return trim(strip_tags($value) ?? "");
}