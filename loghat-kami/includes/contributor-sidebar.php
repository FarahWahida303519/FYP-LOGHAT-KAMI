<?php
$contributorPage=basename($_SERVER['SCRIPT_NAME']);
$contributorActive=match($contributorPage){
    'submissions.php','screening.php'=>'history',
    'saved-words.php'=>'saved', 'favorites.php'=>'favorites',
    'contribute.php'=>'entry', 'corpus.php'=>'corpus', 'account.php','manage-account.php'=>'profile',
    'contributor.php'=>($_GET['view'] ?? 'home'),default=>'',
};
$contributorLinks=[
    'home'=>['leaf','My dashboard','contributor.php'],
    'history'=>['book','My submissions','submissions.php'],
    'entry'=>['plus','Submit new entry','contribute.php'],
    'saved'=>['bookmark','Saved words','saved-words.php'],
    'favorites'=>['star','My favorites','favorites.php'],
    'guide'=>['shield','User guide','contributor.php?view=guide'],
    'corpus'=>['book','Browse corpus','corpus.php'],
    'profile'=>['user','Manage account','manage-account.php'],
];
?>
<aside class="workspace-sidebar contributor-sidebar" id="workspace-navigation" aria-label="<?= tr('Contributor navigation') ?>">
    <div class="contributor-sidebar-heading"><span><?= tr('YOUR LOGHAT KAMI') ?></span><button type="button" class="contributor-nav-close" aria-label="<?= tr('Hide contributor menu') ?>">×</button></div>
    <nav aria-label="<?= tr('Contributor pages') ?>"><?php foreach($contributorLinks as $key=>[$icon,$label,$href]): ?><a class="<?= $contributorActive===$key?'active':'' ?>" href="<?= $href ?>" <?= $contributorActive===$key?'aria-current="page"':'' ?>><?= siteIcon($icon) ?><span><?= tr($label) ?></span></a><?php endforeach ?></nav>
    <div class="contributor-sidebar-bottom"><a href="index.php"><?= siteIcon('arrow') ?><?= tr('Public website') ?></a><form action="logout.php" method="post" data-connected="true"><input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>"><button type="submit"><?= siteIcon('user') ?><?= tr('Log out') ?></button></form><small><?= tr('OUR WORDS. OUR HERITAGE.') ?></small></div>
</aside>
<button type="button" class="contributor-nav-backdrop" tabindex="-1" aria-label="<?= tr('Hide contributor menu') ?>"></button>
