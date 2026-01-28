<?php

    //create Class
    class Person{
        
        //create fields
        protected $name,$address;
        //protected is used for inheritance

        //create common function to assign values
        function setProperty($prop,$value){
            $this->$prop=$value;
        }

        //create common function to display private values
        function getProperty($prop){
            return $this->$prop;
        }

        //create function to display hello+'name'
        function sayHello(){
            echo 'Hello '.$this->name;
        }

    }

    //create Object
    $preeti=new Person($name,$address);
    print_r($preeti);
    $preeti->setProperty('name','Preeti');
    $preeti->setProperty('address','Dhading');
    print_r($preeti);
    $preeti->sayHello();

?>