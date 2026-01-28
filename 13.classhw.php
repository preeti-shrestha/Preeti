<?php
    function lineBreak(){
        echo '<br />';
    }

    class Student{

        //create Class
        private $sname,$email,$roll,$sem,$prog;
        
        //setter method
        function setSname($n){
            $this->sname=$n;
        }
        function setEmail($e){
            $this->email=$e;
        }
        function setRoll($r){
            $this->roll=$r;
        }
        function setSem($s){
            $this->sem=$s;
        }
        function setProg($p){
            $this->prog=$p;
        }

        //getter method
        function getSname(){
            echo $this->sname;
        }
        function getEmail(){
            echo $this->email;
        }
        function getRoll(){
            echo $this->roll;
        }
        function getSem(){
            echo $this->sem;
        }
        function getProg(){
            echo $this->prog;
        }

        //display Student Details
        function displayDetails(){
            echo 'Name : '.$this->sname;
            lineBreak();
            echo 'E-mail : '.$this->email;
            lineBreak();
            echo 'Roll No. : '.$this->roll;
            lineBreak();
            echo 'Semester : '.$this->sem;
            lineBreak();
            echo 'Program : '.$this->prog;
            lineBreak();
        }

    }

    //class object1
    $details=new Student();
    $details->setSname('Preeti Shrestha');
    $details->setEmail('preetistha24@gmail.com');
    $details->setRoll(9);
    $details->setSem('Fouth');
    $details->setProg('BCA');
    $details->displayDetails();

    //class object2
    $details=new Student();
    $details->setSname('Julie');
    $details->setEmail('julie@gmail.com');
    $details->setRoll(50);
    $details->setSem('First');
    $details->setProg('BCA');
    $details->displayDetails();

?>