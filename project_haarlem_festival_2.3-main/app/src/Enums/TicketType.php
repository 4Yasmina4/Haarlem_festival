<?php
namespace App\Enums;

enum TicketType: string 
{
    case Jazz = 'JAZZ';
    case Dance = 'DANCE';
    case Yummy = 'YUMMY';
    case History = 'HISTORY';
    case Stories = 'STORIES';
}