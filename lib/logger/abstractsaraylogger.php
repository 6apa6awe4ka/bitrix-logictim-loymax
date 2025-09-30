<?php

namespace Saray\Loymax\Logger;

abstract class AbstractSarayLogger
{
    const DIR = '';
    const NAME = '';
    const ROTATION = 1;

    public static function getLogger(): SarayFileLogger
    {
        $dir = $_SERVER['DOCUMENT_ROOT'] . '/upload/logs/' . static::DIR . '/';
        $logFileName = static::NAME . '-' . (new \DateTimeImmutable())->format('Y-m-d') . '.log';
        $logFilePath = $dir . $logFileName;

        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!file_exists($logFilePath)) {
            touch($logFileName);

            $files = scandir($dir, SORT_DESC);
            $index = 0;

            foreach ($files as $file) {
                if (in_array($file, ['.', '..'])) {
                    continue;
                }

                if (strpos($file, static::NAME) !== 0) {
                    continue;
                }

                $index++;

                if ($index > static::ROTATION) {
                    unlink($dir . $file);
                }
            }
        }

        return new SarayFileLogger($logFilePath, 0);
    }
}
