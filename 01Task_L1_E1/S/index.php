<?php

require_once __DIR__ . '/Athlete.php';
require_once __DIR__ . '/Event.php';
require_once __DIR__ . '/Result.php';
require_once __DIR__. '/OlympicGame.php';

$athlete1 = new Athlete ("Usain Bolt", "Jamaica");
$athlete2 = new Athlete ("Michael Phelps", "USA");

$event1 = new Event ("100 m sprint", "2024-08-01");
$event2 = new Event ("Swimming", "2024-08-02");

$result1 = new Result ($athlete1, $event1, "gold");
$result2 = new Result ($athlete2, $event2, "gold");

$olympic2024 = new OlympicGame ();

$olympic2024->addAthlete($athlete1);
$olympic2024->addAthlete($athlete2);
$olympic2024->addEvent($event1);
$olympic2024->addEvent($event2);
$olympic2024->addResult($result1);
$olympic2024->addResult($result2);

foreach($olympic2024->getArrayResults() as $temp) {
echo "Athlete: " . $temp->getAthlete()->getAthleteName() . 
     " " . $temp->getAthlete()->getCountry() . ")" .
     " - Event: " . $temp->getEvent()->getNameEvent() .
     " - Medal: " . $temp->getMedal() . "\n";
};





