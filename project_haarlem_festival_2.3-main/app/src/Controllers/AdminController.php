<?php

namespace App\Controllers;

use App\Enums\UserRole;

class AdminController{

    public function showPanel(){
        if ($_SESSION['user_role'] === UserRole::Administrator->value){
            require __DIR__ . '/../Views/admin/dashboard.php';
        }
        else{
            header('Location: /');
            exit;
        }
    }

    
}