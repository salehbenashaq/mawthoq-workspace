<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ApiDocsTest extends TestCase
{
    public function test_interactive_api_docs_page_is_public(): void
    {
        $this->get(route('docs.api'))
            ->assertOk()
            ->assertSee('SwaggerUIBundle')
            ->assertSee(route('docs.openapi'));
    }

    public function test_openapi_document_is_valid_and_lists_all_api_paths(): void
    {
        $response = $this->getJson(route('docs.openapi'))
            ->assertOk()
            ->assertJsonPath('openapi', '3.0.3')
            ->assertJsonPath('servers.0.url', '/api');

        $paths = $response->json('paths');

        $this->assertIsArray($paths);
        $this->assertCount(33, $paths);

        $operations = 0;
        foreach ($paths as $operationsByMethod) {
            $operations += count(array_intersect(
                array_keys($operationsByMethod),
                ['get', 'post', 'put', 'patch', 'delete']
            ));
        }

        $this->assertSame(36, $operations, 'The OpenAPI document must cover all API operations.');

        foreach ([
            '/register',
            '/login',
            '/register/verify',
            '/register/resend',
            '/check-imei',
            '/forgot-password',
            '/reset-password',
            '/logout',
            '/profile',
            '/devices',
            '/devices/{device}',
            '/devices/{device}/history',
            '/transactions',
            '/transactions/{transaction}',
            '/transactions/{transaction}/cancel',
            '/theft-reports',
            '/theft-reports/{theftReport}',
            '/shops/profile',
            '/shops/devices',
            '/notifications',
            '/notifications/read-all',
            '/notifications/{notification}/read',
            '/admin/dashboard',
            '/admin/transactions',
            '/admin/transactions/{transaction}/dispute',
            '/admin/transactions/{transaction}/resolve-dispute',
            '/admin/theft-reports',
            '/admin/theft-reports/{theftReport}/resolve',
            '/admin/users',
            '/admin/users/{user}/verify',
            '/admin/shops',
            '/admin/shops/{shop}/review',
            '/admin/devices/{imei}/history',
        ] as $path) {
            $this->assertArrayHasKey($path, $paths, 'Missing OpenAPI path: '.$path);
        }
    }
}
