<?php

require_once __DIR__. '/InstrumentInterface.php';
require_once __DIR__. '/InstrumentPlayer.php';
require_once __DIR__. '/Drums.php';
require_once __DIR__. '/Guitar.php';
require_once __DIR__.'/Piano.php';


$guitar = new Guitar();
$drums = new Drums();
$piano = new Piano();
$instrument1 = new InstrumentPlayer($guitar);
$instrument2 = new InstrumentPlayer($drums);
$instrument3 = new InstrumentPlayer($piano);

echo $instrument1->play(). '<br>';
echo $instrument2->play(). '<br>';
echo $instrument3->play(). '<br>';
echo '<br><br>';
echo $guitar->play(). '<br>';
echo $drums->play(). '<br>';
echo $piano->play(). '<br>';
