<?php

class ElectricHeater implements IMachinePowerControl, IMachineHeat {


    public function turnOn(): string
    {
        return "Heater on\n";
    }

    public function turnOff(): string
    {
        return "Heater off\n";
    }

    public function heat(): string
    {
        return "Heating the room\n";
    }
}
