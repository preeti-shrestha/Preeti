<?php

    //create Class
    class Person{
        
        //create fields
        private $name,$address;

        //create constructor
        function __construct($na,$add){
            $this->name=$na;
            $this->address=$add;
        }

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

    //create Object1
    $preeti=new Person('Preeti Shrestha','Dhading');
    print_r($preeti);
    $preeti->sayHello();

    //create Object2
    $alisha=new Person('Alisha Waiba','Budanilkantha');
    print_r($alisha);
    $alisha->sayHello();
    $alisha->setAddress('Sarlahi');
    print_r($alisha);

?>