<?php
// Formulaire de contact LFS & CO : envoi par e-mail puis page de remerciement
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($_POST['site-web'])) { header('Location: contact.html'); exit; }
$f = fn($k) => trim(str_replace(["\r", "\n"], ' ', strip_tags($_POST[$k] ?? '')));
$nom = $f('nom'); $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$nom || !$email) { header('Location: contact.html?erreur=1#formulaire'); exit; }
$corps = "Nom : $nom\nE-mail : $email\nTéléphone : " . $f('telephone') . "\nSujet : " . $f('sujet') . "\n\n" . trim(strip_tags($_POST['message'] ?? ''));
$entetes = "From: LFS & CO <contact@leafourelsandco.fr>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
mail('contact@leafourelsandco.fr', '=?UTF-8?B?' . base64_encode('[LFS & CO] ' . ($f('sujet') ?: 'Nouveau message') . ' — ' . $nom) . '?=', $corps, $entetes);
header('Location: merci.html'); exit;
