<?php
$title="Acceuil";

$connecte=(bool)rand(0,1);
if($connecte):
    require __DIR__.'/includes/header.php';
else:
     require __DIR__.'/includes/404.php';
endif;

if($connecte):?>

<h1>Bienvenue dans notre magazin</h1>
<p class="text-success">nous sommes ravis de vos accueillir dans notre boutique</p>
<?php else:?>
    <p class="alert alert-danger">veuillez vous connecter pour accéder aux produits de notre boutique</p>
    <a href="/index.php" class="btn btn-primary">Retour à l'acceuil</a>

<?php endif; ?>

<?php
require __DIR__.'/includes/footer.php';
?>