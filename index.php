<?php
require __DIR__ . '/common.php';
header('Cache-Control: no-store');

if (logged_in()) { readfile(__DIR__ . '/app.html'); exit; }

$hash = setting('password');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals(csrf(), $_POST['csrf'] ?? '')) {
    $pw = (string)($_POST['pw'] ?? '');
    if ($hash === null) {
        if (strlen($pw) < 8) $err = 'Le mot de passe doit avoir au moins 8 caractères.';
        elseif ($pw !== ($_POST['pw2'] ?? '')) $err = 'Les deux mots de passe ne sont pas identiques.';
        else { set_setting('password', password_hash($pw, PASSWORD_DEFAULT)); session_regenerate_id(true); $_SESSION['ok'] = 1; header('Location: ./'); exit; }
    } else {
        $fails = (int)($_SESSION['fails'] ?? 0);
        if ($fails >= 5 && time() - ($_SESSION['last_fail'] ?? 0) < 60) $err = 'Trop d\'essais. Réessayez dans une minute.';
        elseif (password_verify($pw, $hash)) { session_regenerate_id(true); $_SESSION['ok'] = 1; unset($_SESSION['fails']); header('Location: ./'); exit; }
        else { $_SESSION['fails'] = $fails + 1; $_SESSION['last_fail'] = time(); $err = 'Mot de passe incorrect.'; }
    }
}
$setup = $hash === null;
?><!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Logistique de l'école · GeoPrisme</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<style>
body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f6f7fb;color:#16202a;font:16px/1.5 Inter,system-ui,sans-serif}
form{background:#fff;width:min(420px,92vw);border:1px solid #e6e5ee;border-radius:12px;overflow:hidden}
h1{margin:0;background:#1f3266;color:#fff;padding:18px 22px;font-size:22px;line-height:1.1}
.b{padding:22px}label{display:block;font-size:14px;color:#5b6670;margin:12px 0 4px}
input{width:100%;box-sizing:border-box;min-height:44px;font:inherit;padding:8px 10px;border:1px solid #e6e5ee;border-radius:8px}
button{margin-top:18px;width:100%;min-height:44px;font:inherit;font-weight:700;background:#c92a80;color:#fff;border:0;border-radius:8px;cursor:pointer}
.err{color:#b3261e;font-weight:700}p{margin:0 0 8px}
</style></head><body>
<form method="post">
<h1>GéoPrisme · Logistique de l'école</h1>
<div class="b">
<?php if ($setup): ?><p>Première connexion : choisissez le mot de passe qui protégera l'application.</p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= htmlspecialchars($err) ?></p><?php endif; ?>
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<label for="pw">Mot de passe</label><input id="pw" name="pw" type="password" required autofocus autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>">
<?php if ($setup): ?><label for="pw2">Confirmer le mot de passe</label><input id="pw2" name="pw2" type="password" required autocomplete="new-password"><?php endif; ?>
<button type="submit"><?= $setup ? 'Créer le mot de passe' : 'Se connecter' ?></button>
</div></form></body></html>
