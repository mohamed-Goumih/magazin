<?php
$title="Menu";
$produits=["pc","Camera","Ecran","Souris","Clavier"];

require __DIR__.'/../includes/header.php';

//generer des images aléatoires pour chaque produit en utilisant
//cdn flaticon
$images=[
    'pc'=>'https://cdn-icons-png.flaticon.com/512/1170/1170576.png',
    'Camera'=>'https://cdn-icons-png.flaticon.com/512/1170/1170576.png',
    'Ecran'=>'https://cdn-icons-png.flaticon.com/512/1170/1170576.png',
    'Souris'=>'https://cdn-icons-png.flaticon.com/512/1170/1170576.png',
    'Clavier'=>'https://cdn-icons-png.flaticon.com/512/1170/1170576.png'
   
]
?>

<ul class="list-group" >
    <?php foreach($produits as $produit):?>
        <a class="item list-group-item list-group-item-primary
        list-group-item-action text-center">
            <?=$produit  ?>
            <img src="<?=$images[$produit]?>" alt="<?=$produit?>" style="width:50px;height:50px;">
        </a>
</ul>
<?php endforeach;?>

<?php
require __DIR__.'/../includes/footer.php';
?>