<?php
require __DIR__.'/includes/bootstrap.php';
if(!empty($_SESSION['user_id'])){header('Location: manage-account.php');exit;}
?>
<!DOCTYPE html>
<html lang="<?= language() ?>" data-theme="light">
<head>
    <meta charset="UTF-8"><meta name="csrf-token" content="<?= escape($_SESSION['csrf']) ?>"><script>try{document.documentElement.dataset.theme=JSON.parse(localStorage.getItem('lk-theme'))||'light'}catch{}</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="description" content="<?= tr('Loghat Kami account and profile settings.') ?>">
    <title><?= tr('Account · Loghat Kami') ?></title><link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/heritage.css"><link rel="stylesheet" href="css/account.css?v=20261203-1">
    <script>window.loghatMessages = <?= json_encode(messages(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
    <script src="js/connected.js?v=20261203-2" defer></script>
<?php require __DIR__.'/includes/site-head.php'; ?>
</head>
<body id="account-page"><a class="skip" href="#main"><?= tr('Skip to content') ?></a>
<?php require __DIR__.'/includes/site-header.php'; ?>
<main id="main" class="page account-page auth-page"><div class="auth-shell account-shell">
<?php require __DIR__.'/includes/auth-story.php'; ?>
<section class="account-content auth-form-card"><div class="auth-card-top"><span class="auth-section-label"><?= tr('THE LOGHAT KAMI COMMUNITY') ?></span><span class="auth-flower" aria-hidden="true"><?= siteIcon('leaf') ?></span></div>
<div class="account-tabs" role="tablist" aria-label="<?= tr('Account options') ?>"><button class="account-tab" type="button" role="tab" id="tab-login" aria-controls="account-login" data-tab="login"><?= tr('Log in') ?></button><button class="account-tab" type="button" role="tab" id="tab-register" aria-controls="account-register" data-tab="register"><?= tr('Register') ?></button><button class="account-tab" type="button" role="tab" id="tab-settings" aria-controls="account-settings" <?= !empty($_SESSION['user_id']) ? '' : 'hidden' ?> data-tab="settings"><?= tr('Settings') ?></button></div>
<p id="account-message" class="notice" hidden role="status" tabindex="-1"></p>
<div id="account-login" class="account-panel" role="tabpanel" aria-labelledby="tab-login"><span class="eyebrow"><?= tr('WELCOME BACK') ?></span><h2><?= tr('Log in to your account') ?></h2><form method="post" id="login-form"><label><?= tr('Email') ?><input name="email" type="email" autocomplete="email" required placeholder="<?= tr('you@example.com') ?>"></label><label><?= tr('Password') ?><input name="password" type="password" autocomplete="current-password" required placeholder="<?= tr('Your password') ?>"></label><button class="button gold" type="submit"><?= tr('Log in') ?> <span aria-hidden="true">→</span></button></form><p class="account-helper"><?= tr('New here?') ?> <a href="#register"><?= tr('Create a community account') ?></a></p><p class="account-helper"><?= tr('Professional expert? Use the') ?> <a href="expert-login.php"><?= tr('restricted expert login') ?></a>.</p></div>
<div id="account-register" class="account-panel" role="tabpanel" aria-labelledby="tab-register" hidden><span class="eyebrow"><?= tr('BECOME PART OF THE STORY') ?></span><h2><?= tr('Create your profile') ?></h2><form method="post" id="register-form"><div class="form-two full-name-row"><label><?= tr('Full name') ?><input name="full_name" required maxlength="255" autocomplete="name" placeholder="<?= tr('Your display name') ?>"></label></div><label><?= tr('Email') ?><input name="email" type="email" required autocomplete="email" placeholder="<?= tr('you@example.com') ?>"></label><div class="form-two"><label><?= tr('Password') ?><input name="password" type="password" required minlength="12" autocomplete="new-password" placeholder="<?= tr('Create a password') ?>"></label><label><?= tr('Confirm password') ?><input name="password_confirmation" type="password" required minlength="12" autocomplete="new-password" placeholder="<?= tr('Repeat password') ?>"></label></div><p class="password-guidance"><?= tr('12+ characters with letters and numbers') ?></p><button class="button gold" type="submit"><?= tr('Create account') ?> <span aria-hidden="true">→</span></button></form><p class="account-helper"><?= tr('Already registered?') ?> <a href="#login"><?= tr('Log in') ?></a></p></div>
<div id="account-settings" class="account-panel" role="tabpanel" aria-labelledby="tab-settings" hidden><span class="eyebrow"><?= tr('PROFILE SETTINGS') ?></span><h2><?= tr('Edit your information') ?></h2><div class="settings-heading"><div id="settings-avatar"></div><div><strong id="settings-role"><?= tr('Community contributor') ?></strong><small><?= tr('Your role in Loghat Kami') ?></small></div></div><form method="post" id="settings-form"><div class="form-two full-name-row"><label><?= tr('Full name') ?><input id="settings-username" name="full_name" required></label></div><label><?= tr('Email') ?><input id="settings-email" name="email" type="email" required></label><label><?= tr('Current password') ?><input type="password" name="current_password" required autocomplete="current-password"></label><button class="button gold" type="submit"><?= tr('Save changes') ?></button></form><button id="logout" class="outline logout-button"><?= tr('Log out') ?></button></div>

<div class="auth-trust-note"><?= siteIcon('shield') ?><span><?= tr('Your words matter. Your account stays private.') ?></span></div>
</section></div></main>
<?php require __DIR__.'/includes/site-footer.php'; ?><div id="toast" role="status"></div>
</body></html>
