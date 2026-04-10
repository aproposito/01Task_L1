<?php

class WashingMachine implements IMachinePowerControl, IMachineWash
{
    public function turnOn(): string
    {
        return "Washing machine on\n";
    }

    public function turnOff(): string
    {
        return "Washing machine off\n";
    }

    public function wash(): string
    {
        return "Washing clothes\n";
    }
}
