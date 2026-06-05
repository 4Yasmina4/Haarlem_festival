<?php

namespace App\ViewModels\Jazz;

use App\Models\Session;
use App\Models\JazzActDetail;

class JazzActViewModel{
    private Session $session;
    private ?JazzActDetail $jazzActDetail;
    private array $days;

    public function __construct(Session $session, array $days, ?JazzActDetail $jazzActDetail )
    {
        $this->session = $session;
        $this->jazzActDetail = $jazzActDetail;
        $this->days = $days;
    }

    public function getSession(): Session{
        return $this->session;
    }

    public function getJazzActDetail(): ?JazzActDetail{
        return $this->jazzActDetail;
    }

    public function getDays(): array{
        return $this->days;
    }
}