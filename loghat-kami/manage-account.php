<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/User.php';
requireMember();
$accountUser=User::current();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $section='profile';
    try{
        if(!hash_equals($_SESSION['csrf'],$_POST['csrf'] ?? ''))reject('Your session expired. Reload the page and try again.',419);
        $action=$_POST['action'] ?? '';
        if($action==='profile'){
            $db=database();$db->beginTransaction();
            try{
                User::updateProfile($_POST);
                $photo=$_FILES['photo'] ?? null;
                if($photo && $photo['error']!==UPLOAD_ERR_NO_FILE)User::updateAvatar($photo);
                elseif(($_POST['remove_photo'] ?? '')==='1')User::updateAvatar(null,true);
                $db->commit();
            }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
            $message='Your profile has been saved.';
        }
        elseif($action==='password'){$section='security';User::changePassword($_POST);$message='Your password has been changed. Other signed-in sessions will be logged out.';}
        elseif($action==='photo'){$section='photo';User::updateAvatar($_FILES['photo'] ?? null);$message='Your profile picture has been updated.';}
        elseif($action==='remove_photo'){$section='photo';User::updateAvatar(null,true);$message='Your profile picture has been removed.';}
        else reject('Unknown action.',400);
        $_SESSION['account_flash']=['type'=>'success','message'=>$message];
    }catch(Throwable $e){
        if(!$e instanceof RequestError)error_log('Manage account: '.$e->getMessage());
        $_SESSION['account_flash']=['type'=>'error','message'=>$e instanceof RequestError?$e->getMessage():'The change could not be saved. Please try again.'];
        if(($action ?? '')==='profile')$_SESSION['account_old']=array_intersect_key($_POST,array_flip(['full_name','username','email']));
    }
    header('Location: manage-account.php');exit;
}
$accountFlash=$_SESSION['account_flash'] ?? null;unset($_SESSION['account_flash']);
$accountOld=$_SESSION['account_old'] ?? [];unset($_SESSION['account_old']);
function accountCsrf(): void{echo '<input type="hidden" name="csrf" value="'.escape($_SESSION['csrf']).'">';}
?>
<!doctype html><html lang="<?= language() ?>" data-theme="light"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= tr('Manage account') ?> · Loghat Kami</title><link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/heritage.css"><?php require __DIR__.'/includes/site-head.php'; ?><link rel="stylesheet" href="css/manage-account.css?v=4"><script src="js/manage-account.js?v=4" defer></script></head>
<body class="manage-account-page"><a class="skip" href="#main"><?= tr('Skip to content') ?></a><?php require __DIR__.'/includes/site-header.php'; ?>
<main class="page account-management" id="main"><div class="account-management-heading internal-banner"><span class="eyebrow"><?= tr('YOUR LOGHAT KAMI ACCOUNT') ?></span><h1><?= tr('Manage account') ?></h1><p><?= tr('A profile that feels like you. Keep your details, password and picture up to date.') ?></p></div>
<?php if($accountFlash): ?><div class="account-flash flash <?= escape($accountFlash['type']) ?>" role="<?= $accountFlash['type']==='error'?'alert':'status' ?>"><?= siteIcon('shield') ?><?= tr($accountFlash['message']) ?></div><?php endif ?>
<div class="account-management-grid"><aside class="account-summary"><div class="account-summary-photo"><?php if($accountUser['avatar_url']): ?><img src="<?= escape($accountUser['avatar_url']) ?>" alt="<?= tr('Your profile picture') ?>"><?php else: ?><span><?= escape(mb_substr($accountUser['full_name'],0,1)) ?></span><?php endif ?></div><h2><?= escape($accountUser['full_name']) ?></h2><p>@<?= escape($accountUser['username']) ?></p><span class="account-role"><?= tr($accountUser['role']==='expert'?'Language expert':'Community contributor') ?></span><nav aria-label="<?= tr('Account sections') ?>"><a href="#profile"><?= siteIcon('user') ?><?= tr('Profile details') ?></a><a href="#security"><?= siteIcon('shield') ?><?= tr('Password & security') ?></a><a href="<?= $accountUser['role']==='expert'?'expert.php':'contributor.php' ?>"><?= siteIcon('arrow') ?><?= tr('Back to my dashboard') ?></a></nav><form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>"><button type="submit" id="logout"><?= tr('Log out') ?></button></form></aside>
<div class="account-management-sections"><section class="account-settings-card" id="profile"><div class="account-section-heading"><span><?= siteIcon('user') ?></span><div><h2><?= tr('Profile details') ?></h2><p><?= tr('Your picture and personal details, together in one place.') ?></p></div></div><form id="settings-form" method="post" enctype="multipart/form-data"><?php accountCsrf() ?><input type="hidden" name="action" value="profile"><div class="account-profile-photo" id="photo"><div class="account-photo-title"><h3><?= tr('Profile picture') ?></h3><p><?= tr('Choose your picture, update your details, then save everything below.') ?></p></div><div class="account-photo-upload"><div class="account-upload-preview"><img id="avatar-preview" <?= $accountUser['avatar_url']?'src="'.escape($accountUser['avatar_url']).'"':'hidden' ?> alt="<?= tr('Profile picture preview') ?>"><span id="avatar-initial" <?= $accountUser['avatar_url']?'hidden':'' ?>><?= escape(mb_substr($accountUser['full_name'],0,1)) ?></span></div><label><?= tr('Choose a photo') ?><input name="photo" id="account-photo" type="file" accept="image/jpeg,image/png,image/webp"><small><?= tr('JPG, PNG or WebP. 16–4096 pixels per side.') ?></small></label></div><p id="photo-message" role="status" hidden data-selected="<?= tr('Photo selected. Save profile below to apply your changes.') ?>" data-failed="<?= tr('Your picture could not be saved. Please try again.') ?>" data-invalid="<?= tr('Choose a JPG, PNG or WebP image.') ?>"></p><?php if($accountUser['avatar_url']): ?><label class="account-remove-photo"><input type="checkbox" name="remove_photo" value="1" id="remove-photo"><?= tr('Remove my current photo when I save') ?></label><?php endif ?></div><div class="account-fields"><label><?= tr('Full name') ?><input name="full_name" required maxlength="255" autocomplete="name" value="<?= escape($accountOld['full_name'] ?? $accountUser['full_name']) ?>"></label><label><?= tr('Username') ?><input name="username" required minlength="3" maxlength="30" pattern="[A-Za-z0-9][A-Za-z0-9_.\-]{2,29}" autocomplete="username" value="<?= escape($accountOld['username'] ?? $accountUser['username']) ?>"><small><?= tr('3–30 characters. Letters, numbers, dots, underscores or hyphens.') ?></small></label></div><div class="account-fields account-confirm-row"><label><?= tr('Email') ?><input name="email" type="email" required maxlength="255" autocomplete="email" value="<?= escape($accountOld['email'] ?? $accountUser['email']) ?>"><small><?= tr('Use your email address to sign in.') ?></small></label><label><?= tr('Current password') ?><input type="password" name="current_password" required autocomplete="current-password" placeholder="<?= tr('Confirm it is you') ?>"></label></div><div class="account-form-footer"><span><?= siteIcon('shield') ?><?= tr('Save your picture and details together. Enter your current password to confirm.') ?></span><button type="submit" class="account-primary"><?= tr('Save profile') ?></button></div></form></section>
<section class="account-settings-card" id="security"><div class="account-section-heading"><span><?= siteIcon('shield') ?></span><div><h2><?= tr('Password & security') ?></h2><p><?= tr('Keep your account protected with a password only you know.') ?></p></div></div><form id="password-form" method="post"><?php accountCsrf() ?><input type="hidden" name="action" value="password"><label><?= tr('Current password') ?><input name="current_password" type="password" required autocomplete="current-password"></label><div class="account-fields"><label><?= tr('New password') ?><input name="new_password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label><label><?= tr('Confirm new password') ?><input name="password_confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label></div><p class="account-password-hint"><?= tr('12+ characters with letters and numbers') ?></p><div class="account-form-footer"><span><?= tr('Enter your current password and confirm the new one, then save below.') ?></span><button type="submit" class="account-primary"><?= tr('Change password') ?></button></div></form></section>
</div></div></main>
<?php require __DIR__.'/includes/site-footer.php'; ?></body></html>
