<?php
namespace App\Enums;

enum PaymentMethod: string 
{
    case card = 'card';
    case ideal = 'ideal';
    case paypal = 'paypal';

    public function value(): string{
        return $this->value;
    }
}