<?php
session_start();

include "m/myParam.inc.php";
include "m/model.php";
include "c/controllerInscription.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    traiterInscription();
} else {
    afficherInscription();
}
