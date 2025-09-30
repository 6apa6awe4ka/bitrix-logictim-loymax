<?php

namespace Saray\Loymax\Services;

class LocalStorageService
{
    const LAST_OPERATION_TS = 'lastOperationTs';
    const LAST_STATUS_ID_SYNC_TS = 'lastStatusIdSyncTs';

    private function __construct(
        private $localStorage,
    )
    {
    }

    public static function getInstance()
    {
        return new static(
            \Bitrix\Main\Application::getInstance()->getLocalSession('saray.loymax'),
        );
    }

    public function getLastOperationTs(): int
    {
        return $this->localStorage->get(static::LAST_OPERATION_TS) ?: 0;
    }

    public function setLastOperationTs(): void
    {
        $this->localStorage->set(static::LAST_OPERATION_TS, time());
    }

    public function getLastStatusIdSyncTs(): int
    {
        return $this->localStorage->get(static::LAST_STATUS_ID_SYNC_TS) ?: 0;
    }

    public function setLastStatusIdSyncTs(): void
    {
        $this->localStorage->set(static::LAST_STATUS_ID_SYNC_TS, time());
    }
}