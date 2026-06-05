<?php
namespace App\Enums;

enum UserRole: string 
{
    case Administrator = 'Administrator';
    case Customer = 'Customer';
    case Visitor = 'Visitor';
    case Employee = 'Employee';
}