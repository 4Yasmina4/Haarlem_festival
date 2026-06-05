<?php

namespace App\Services\StoriesDetail;

use App\Services\StoriesDetail\IStoriesDetailService;
use App\Repositories\SessionRepository;
use App\Repositories\Act\ActRepository;
use App\Repositories\ActEpisode\ActEpisodeRepository;
use App\Repositories\ActImage\ActImageRepository;
use App\Repositories\SessionDetail\ISessionDetailRepository;
use App\Models\SessionDetail;

class StoriesDetailService implements IStoriesDetailService
{
    private SessionRepository $sessionRepository;
    private ActRepository $actRepository;
    private ActEpisodeRepository $actEpisodeRepository;
    private ActImageRepository $actImageRepository;
    private ISessionDetailRepository $sessionDetailRepository;

    public function __construct(SessionRepository $sessionRepository, ActRepository $actRepository, ActEpisodeRepository $actEpisodeRepository,
        ActImageRepository $actImageRepository,ISessionDetailRepository $sessionDetailRepository) 
    {
        $this->sessionRepository = $sessionRepository;
        $this->actRepository = $actRepository;
        $this->actEpisodeRepository = $actEpisodeRepository;
        $this->actImageRepository = $actImageRepository;
        $this->sessionDetailRepository = $sessionDetailRepository;
    }

    public function getSessionById(int $sessionId)
    {
        return $this->sessionRepository->getById($sessionId);
    }

    public function getActBySessionId(int $sessionId)
    {
        return $this->actRepository->getBySessionId($sessionId);
    }

    public function getEpisodesByActId(int $actId): array
    {
        return $this->actEpisodeRepository->getByActId($actId);
    }

    public function getActImagesByActId(int $actId): array
    {
        return $this->actImageRepository->getByActId($actId);
    }

    public function getSessionDetailBySessionId(int $sessionId): ?SessionDetail
    {
        return $this->sessionDetailRepository->getBySessionId($sessionId);
    }

      public function getSessionsByEventId(int $eventId): array
    {
        return $this->sessionRepository->GetByEventId($eventId);
    }
    public function getSessionsByName(string $name): array
    {
        return $this->sessionRepository->getSessionsByName($name);
    }
}
