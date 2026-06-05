<?php

namespace App\Services;

interface IMailService
{
    public function sendMail(string $recipient, string $subject, string $body, bool $isBodyHtml = false): bool;
}