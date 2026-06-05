<?php

namespace App\Models;

class SessionDetail
{
    private int $sessionDetailId;
    private int $sessionId;
    private ?string $introText;
    private ?string $detailImageUrl;

    public function __construct(
        int $sessionDetailId,
        int $sessionId,
        ?string $introText,
        ?string $detailImageUrl
    ) {
        $this->sessionDetailId = $sessionDetailId;
        $this->sessionId = $sessionId;
        $this->introText = $introText;
        $this->detailImageUrl = $detailImageUrl;
    }

    public function getSessionDetailId(): int { return $this->sessionDetailId; }
    public function getSessionId(): int { return $this->sessionId; }
    public function getIntroText(): ?string { return $this->introText; }
    public function getDetailImageUrl(): ?string { return $this->detailImageUrl; }
}
