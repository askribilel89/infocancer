<?php

namespace App\Services;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class CustomFileLogger
{
    private $logger;
    private $channel;
    private $requestStack;


    public function __construct(LoggerInterface $logger, string $channel, RequestStack $requestStack)
    {
        $this->logger = $logger;
        $this->channel = $channel;
        $this->requestStack = $requestStack;

    }
    
    public function info(string $message, array $context = []): void
    {
        $this->log('info', $message, $context);
    }
    public function error(string $message, array $context = []): void
    {
        $this->log('error', $message, $context);
    }

    public function log(string $level, string $message, array $context = []): void
    {
        $logContext = [
            'route_name' => $this->getRouteName(),
            'function' => $this->getFunctionName(),
            'line' => $this->getLine(),
            'error_code' => $context['error_code'] ?? null,
            'custom_data' => $context['custom_data'] ?? null, // Add the custom_data to the log context
        ];


        $this->logger->log($level, $message, array_merge($context, [
            'level' => $level,
            'message' => $message,
            'line' => $this->getLine(),
            'function' => $this->getFunctionName(),
        ]));
    }

    private function getLine(): int
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);

        return $trace[1]['line'] ?? 0;
    }

    private function getFunctionName(): string
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);

        return $trace[1]['function'] ?? '';
    }

    private function getRouteName(): ?string
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request) {
            return $request->attributes->get('_route');
        }
        return 'N/A';
    }

    public function logCustomMessage(string $message)
    {
        $this->logger->log($this->channel, $message);
  
    }
}
