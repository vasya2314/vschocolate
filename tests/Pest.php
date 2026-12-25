<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/*
| Feature-тесты работают с отдельной MySQL-базой lara_docker_testing (см. phpunit.xml);
| RefreshDatabase пересоздаёт её схему, а Tests\TestCase не даёт запуститься на другой базе.
*/
pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

pest()->extend(TestCase::class)->in('Unit');

/**
 * Отрисовать блок resources/views/components/blocks/{name} и вернуть данные,
 * которые подготовил его view composer.
 */
function composeBlock(string $name, array $data = []): array
{
    $view = view("components.blocks.{$name}", $data);
    $view->render();

    return $view->getData();
}

/**
 * Сумма в формате приложения: «12 345 ₽» → с неразрывными пробелами, как выводит kopToRubView().
 * Позволяет писать ожидания в тестах привычно, с обычными пробелами.
 */
function rub(string $amount): string
{
    return str_replace(' ', NBSP, $amount);
}

/** Для проверки разметки используем DOMDocument с кодировкой из meta charset страницы. */
function responseXPath(TestResponse $response): DOMXPath
{
    $document = new DOMDocument();
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);

    return new DOMXPath($document);
}
