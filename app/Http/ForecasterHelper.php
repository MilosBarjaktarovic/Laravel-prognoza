<?php

namespace App\Http;

class ForecasterHelper
{
public static function getColorByTemperature($temperature){

            $temp = $temperature;
            if($temp <0){
                $class = 'cold';
            }
            else if($temp <=15){
                $class = 'cool';

            }
            else if($temp <=25){
                $class = 'warm';
            }
            else{
                $class = 'hot';
            }
            return $class;

}
}
