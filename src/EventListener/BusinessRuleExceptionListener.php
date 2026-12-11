<?php

declare(strict_types=1);

// src/Exception/BusinessRuleExceptionListener.php

namespace App\EventListener;

use App\Exception\BusinessRuleException;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;

#[AsEventListener]
class BusinessRuleExceptionListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if (! $exception instanceof BusinessRuleException) {
            return;
        }
        $response = new JsonResponse(
            [
                'error' => $exception->getMessage(),
            ],
            $exception->getStatusCode()
        );
        $event->setResponse($response);
    }
}
