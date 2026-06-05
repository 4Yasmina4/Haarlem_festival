<?php

namespace App\ViewModels\Stories;

use App\Models\SessionDetail;
use App\Models\Session;
use App\Models\Act;

class SessionDetailViewModel
{
    private SessionDetail $sessionDetail;
    private Session $session;
    private Act $act;
    private array $episodes;
    private array $actImages;
    private array $sessions;

    public function __construct($sessionDetail, $session, $act, $episodes, $actImages, array $sessions)
    {
        $this->sessionDetail = $sessionDetail;
        $this->session = $session;
        $this->act = $act;
        $this->episodes = $episodes;
        $this->actImages = $actImages;
        $this->sessions = $sessions;
    }

    public function getActImages(): array { return $this->actImages; }
    public function getSession(): Session { return $this->session; }
    public function getAct(): Act { return $this->act; }
    public function getEpisodes(): array { return $this->episodes; }
    public function getIntroText(): string { return $this->sessionDetail->getIntroText(); }
    public function getDetailImageUrl(): string { return $this->sessionDetail->getDetailImageUrl(); }
    public function getSessions(): array { return $this->sessions; }
}