<?php

// src/Logging/CustomLogFormatter.php

namespace App\Logging;

use Monolog\Formatter\LineFormatter;
use Monolog\LogRecord;

class CustomLogFormatter extends LineFormatter
{
/*      public function format(array $record): string
    {
        $extraData = [
            'route' => $_SERVER['REQUEST_URI'] ?? 'N/A',
            'code' => $record['level_name'],
            'function' => $record['context']['function'] ?? 'N/A',
        ];
        $record['message'] = $this->interpolate($record['message'], $record['context'] + $extraData);

        return parent::format($record);
    }

    private function interpolate(string $message, array $context = []): string
    {
        // Replace placeholders in the log message with actual values from the context
        $replace = [];
        foreach ($context as $key => $val) {
            $replace['{' . $key . '}'] = $val;
        }

        return strtr($message, $replace);
    } 
 */

 public function format(LogRecord $record): string
 {
     $data = [
         'datetime' => $record->datetime->format('Y-m-d H:i:s'),
         'route' => $_SERVER['REQUEST_URI'] ?? 'N/A',
         'code' => $record->level->name,
         'function' => $record->context['function'] ?? 'N/A',
 /*         'route_name' => $record->extra['route_name'],
         'function' => $record->extra['function'],
         'line' => $record->extra['line'],
         'error_code' => $record->extra['error_code'], */
         'message' => $record->message,
     ];

     return $this->toJson($data) . "\n";
 }

}
