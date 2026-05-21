<?php
session_start();

include "m/myParam.inc.php";
include "m/model.php";
include "c/controllerConnexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    traiterConnexion();
} else {
    afficherConnexion();
}
