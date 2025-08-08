<?php if (App\Core\Session::instance()->flasCount() > 0):
?>

<?php if (App\Core\Session::instance()->showFlash()[0]=='success'):
?>
<div class="alert alert-success" role="alert">
  <?=App\Core\Session::instance()->showFlash()[0]?>. <?=App\Core\Session::instance()->showFlash()[1]?>
</div>
<?php endif?>

<?php if (App\Core\Session::instance()->showFlash()[0]=='error'):
?>
<div class="alert alert-danger" role="alert">
  <?=App\Core\Session::instance()->showFlash()[0]?>. <?=App\Core\Session::instance()->showFlash()[1]?>
</div>
<?php endif?>

<?php endif?>