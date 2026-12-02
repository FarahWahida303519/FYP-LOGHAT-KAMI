<?php
require_once __DIR__.'/site-ui.php';
require_once __DIR__.'/User.php';
$siteUser=User::current();
$sitePage=basename($_SERVER['SCRIPT_NAME']);
$siteIsExpert=isset($views,$view,$me);
$siteIsContributor=isset($memberViews,$memberView,$memberUser);
$siteHasContributorNav=$siteIsContributor || ($siteUser && $siteUser['role']==='contributor' && !$siteIsExpert);
$siteLinks=['index.php'=>'Home','corpus.php'=>'Corpus','contribute.php'=>'Contribute','about.php'=>'About Us'];
?>
<header class="site-header"><div class="site-header-inner">
<?php if($siteHasContributorNav): ?><button class="menu-toggle contributor-nav-toggle" id="contributor-menu-toggle" data-contributor-toggle type="button" aria-label="<?= tr('Hide contributor menu') ?>" aria-expanded="true" aria-controls="workspace-navigation" data-show-label="<?= tr('Show contributor menu') ?>" data-hide-label="<?= tr('Hide contributor menu') ?>"><?= siteIcon('menu') ?></button><?php elseif($siteIsExpert): ?><button class="menu-toggle site-workspace-toggle" type="button" aria-label="Toggle workspace navigation" aria-expanded="false" aria-controls="workspace-navigation"><?= siteIcon('book') ?></button><?php endif ?>
<?= siteBrand() ?>
<button class="site-menu-toggle" type="button" aria-label="<?= tr('Toggle navigation') ?>" aria-controls="site-navigation site-header-actions" aria-expanded="false"><?= siteIcon('menu') ?></button>
<nav id="site-navigation" class="site-navigation" aria-label="<?= tr('Main navigation') ?>"><?php foreach($siteLinks as $href=>$label): ?><a href="<?= $href ?>" <?= $sitePage===$href?'aria-current="page"':'' ?>><?= tr($label) ?></a><?php endforeach ?></nav>
<div class="site-header-actions" id="site-header-actions">
<?php require __DIR__.'/language-switch.php'; ?>
<button class="site-theme" id="site-theme" type="button" aria-label="<?= tr('Toggle colour theme') ?>" data-label-light="<?= tr('Switch to light mode') ?>" data-label-dark="<?= tr('Switch to night mode') ?>"><?= siteIcon('moon') ?></button>
<?php if($siteUser): ?><a class="site-account-link <?= $siteUser['role']==='expert'?'profile-pill':'' ?>" href="manage-account.php"><?php if($siteUser['avatar_url']): ?><img class="site-profile-photo" src="<?= escape($siteUser['avatar_url']) ?>" alt=""><?php else: ?><?= siteIcon('user') ?><?php endif ?><span><?= escape($siteUser['full_name']) ?></span></a><a class="site-outline" href="<?= $siteUser['role']==='expert'?'expert.php':'submissions.php' ?>"><?= tr($siteUser['role']==='expert'?'Expert workspace':'My submissions') ?></a>
<?php else: ?><a class="site-outline" href="account.php#login" <?= $sitePage==='account.php'?'aria-current="page"':'' ?>><?= tr('Community login') ?></a><a class="site-outline" href="expert-login.php" <?= $sitePage==='expert-login.php'?'aria-current="page"':'' ?>><?= tr('Expert login') ?></a><?php endif ?>
<a class="site-contribute" href="contribute.php"><?= tr('+ Contribute') ?></a>
</div></div></header>

<?php if($siteHasContributorNav)require __DIR__.'/contributor-sidebar.php'; ?>
