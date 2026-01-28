<?php

    //create Class
    class Person{
        
        //create fields
        private $name,$address;

        //create function to assign values
        function setName($n){
            $this->name=$n;
        }
        function setAddress($a){
            $this->address=$a;
        }

        //create function to display private values
        function getName(){
            echo $this->name;
        }
        function getAddress(){
            echo $this->address;
        }

        //create function to display hello+'name'
        function sayHello(){
            echo 'Hello '.$this->name;
        }

    }

    //create Object
    $preeti=new Person();
    print_r($preeti);
    $preeti->setName('Preeti Shrestha');
    $preeti->setAddress('Dhading');
    print_r($preeti);
    $preeti->sayHello();

?>