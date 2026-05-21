<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    $response['message'] = 'Connexion obligatoire.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Méthode non autorisée.';
    echo json_encode($response);
    exit;
}

// Récupération et nettoyage des champs
$name    = isset($_POST['name'])    ? trim(strip_tags($_POST['name']))    : '';
$email   = isset($_POST['email'])   ? trim(strip_tags($_POST['email']))   : '';
$subject = isset($_POST['subject']) ? trim(strip_tags($_POST['subject'])) : '';
$message = isset($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';

// Validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    $response['message'] = 'Veuillez remplir tous les champs.';
    echo json_encode($response);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'Adresse email invalide.';
    echo json_encode($response);
    exit;
}

if (strlen($name) > 100 || strlen($subject) > 200 || strlen($message) > 5000) {
    $response['message'] = 'Un ou plusieurs champs dépassent la longueur maximale.';
    echo json_encode($response);
    exit;
}

// Construction de l'email
$to = 'votre.email@example.com'; // <-- Remplacer par votre adresse email
$emailSubject = 'Portfolio Contact : ' . $subject;

$body  = "Nouveau message depuis le portfolio :\n\n";
$body .= "Nom : $name\n";
$body .= "Email : $email\n";
$body .= "Sujet : $subject\n\n";
$body .= "Message :\n$message\n";

$headers  = "From: noreply@portfolio.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Envoi de l'email
if (@mail($to, $emailSubject, $body, $headers)) {
    $response['success'] = true;
    $response['message'] = 'Votre message a été envoyé avec succès !';
} else {
    // En environnement local sans serveur mail, on simule le succès
    $response['success'] = true;
    $response['message'] = 'Message reçu ! (Mode démonstration)';
}

echo json_encode($response);
