<?php

declare(strict_types=1);

namespace Wearesho\Yii\Http\Tests;

use PHPUnit\Framework\TestCase;
use Wearesho\Yii\Http\ErrorHandler;
use Wearesho\Yii\Http\Exceptions\HttpValidationException;
use Wearesho\Yii\Http\Response;
use yii\base\DynamicModel;
use yii\base\UserException;

final class ErrorHandlerTest extends TestCase
{
    public function testValidationResponse(): void
    {
        $model = new DynamicModel(['title' => '']);
        $model->addError('title', 'Title is required.');
        $exception = new HttpValidationException($model, 7);
        $message = $exception->getMessage();

        $response = new Response(['charset' => 'UTF-8']);
        $response->setStatusCodeByException($exception);
        self::assertSame(400, $response->getStatusCode());

        $body = $this->serializeException($exception);
        self::assertSame($message, $exception->getMessage());
        self::assertSame(7, $body['code']);
        self::assertSame([
            ['attribute' => 'title', 'details' => 'Title is required.'],
        ], $body['errors']);

        if (YII_DEBUG) {
            self::assertSame($message, $body['message']);
            self::assertSame(HttpValidationException::class, $body['type']);
            self::assertSame(['title' => ''], $body['values']);
        } else {
            self::assertSame('Validation Error', $body['name']);
            self::assertSame('Validation failed.', $body['message']);
            self::assertArrayNotHasKey('type', $body);
            self::assertArrayNotHasKey('values', $body);
        }
    }

    public function testOtherUserExceptionsKeepTheirMessage(): void
    {
        $body = $this->serializeException(new UserException('Please try again.'));
        self::assertSame('Please try again.', $body['message']);
        self::assertArrayNotHasKey('errors', $body);
    }

    private function serializeException(UserException $exception): array
    {
        $handler = new class extends ErrorHandler {
            public function convertExceptionToArray($exception): array
            {
                return parent::convertExceptionToArray($exception);
            }
        };

        return $handler->convertExceptionToArray($exception);
    }
}
