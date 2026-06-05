<?php
namespace App\Enums;

enum AlphabeticalSortDirection: string 
{
    // A-Z
    case ASC = 'ASC';
    // Z-A
    case DESC = 'DESC';
}