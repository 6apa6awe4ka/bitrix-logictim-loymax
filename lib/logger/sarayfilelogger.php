<?php

namespace Saray\Loymax\Logger;

use Bitrix\Main\Diag\FileLogger;

class SarayFileLogger extends FileLogger
{
    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $message .= "\n";
        
        parent::log($level, $message, $context);
    }
}
