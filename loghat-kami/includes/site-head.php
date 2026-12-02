<?php
require_once __DIR__.'/site-ui.php';
require_once __DIR__.'/User.php';
$navigationUser=User::current();
$hasContributorNavigation=isset($memberViews,$memberView,$memberUser) || ($navigationUser && $navigationUser['role']==='contributor' && !isset($views,$view,$me));
?>
<link rel="stylesheet" href="css/site-design.css?v=20261203-5">
<script>try{document.documentElement.dataset.theme=JSON.parse(localStorage.getItem('lk-theme'))||'light'}catch{document.documentElement.dataset.theme='light'}</script>
<script src="js/site-shell.js?v=20261203-1" defer></script>

<?php if($hasContributorNavigation): ?>
<link rel="stylesheet" href="css/contributor-navigation.css?v=2">
<script>document.documentElement.classList.add('contributor-nav-context');try{if(localStorage.getItem('lk-contributor-sidebar')==='hidden')document.documentElement.classList.add('contributor-nav-collapsed')}catch{}</script>
<script src="js/contributor-navigation.js?v=2" defer></script>
<?php endif ?>

<link rel="stylesheet" href="css/internal-banners.css?v=1">
