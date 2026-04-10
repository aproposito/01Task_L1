<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__. '/classes/IMachineHeat.php';
require_once __DIR__. '/classes/IMachineWash.php';
require_once __DIR__. '/classes/IMachinePowerControl.php';
require_once __DIR__.  '/classes/ElectricHeater.php';
require_once __DIR__. '/classes/WashingMachine.php';

$heater = new ElectricHeater();
$washer = new WashingMachine();

echo $heater->turnOn();
echo $heater->heat();
echo $heater->turnOff();
echo $heater->wash();

echo "\n";

echo $washer->turnOn();
//echo $washer->heat();
echo $washer->wash();
echo $washer->turnOff();


?>