<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GraphQLEndpointTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_endpoint(): void
    {
        $response = $this->get('/graphql');

        $response->assertStatus(200);
    }
}
