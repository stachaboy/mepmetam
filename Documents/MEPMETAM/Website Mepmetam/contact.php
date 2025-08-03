<?php
if
($_SERVER["REQUEST_METHOD"] == "POST"){
    $nom = htmlspecialchars($_POST["nom"]);
}