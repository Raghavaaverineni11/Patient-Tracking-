<?php

namespace App\Controller;
use App\Controller\AppController;

class HomeController extends AppController{
             


             public function sayHello(){
                
                echo "hi This Averineni";


                $this->set('name', 'Averineni');
        $this->set('email', 'averineni@example.com');
                


             }

             public function say(){
                
            
                echo "Another way";
             }


             public function sayWelcome(){
                  $this->viewBuilder()->setLayout("lay");
             }

             public function sayHi(){
                $this->Flash->error("This is error flash implementation");
             }
             
}
?>

