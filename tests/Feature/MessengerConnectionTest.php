<?php

use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\Http;

function makeOrganizationOwner(): array
{
    $owner = User::factory()->create([
        'role' => 'organization',
    ]);

    $organization = Organization::create([
        'name' => 'Demo Org',
        'email' => 'demo-org-'.uniqid().'@example.com',
        'status' => 'approved',
    ]);

    $organization->users()->attach($owner->id, [
        'organization_role' => 'owner',
        'is_active' => true,
    ]);

    return [$owner, $organization];
}

test('social media page only shows the three connect options', function () {
    [$owner] = makeOrganizationOwner();

    $this->actingAs($owner, 'organization')
        ->get(route('organization.social-media.index'))
        ->assertOk()
        ->assertSee('Connect with Facebook')
        ->assertSee('Connect with Instagram')
        ->assertSee('Connect with WhatsApp')
        ->assertDontSee('Page Access Token')
        ->assertDontSee('Webhook setup');
});

test('facebook connect redirects to facebook oauth', function () {
    [$owner] = makeOrganizationOwner();

    config([
        'services.facebook.client_id' => '1234567890',
        'services.facebook.client_secret' => 'test-secret',
        'services.facebook.redirect' => 'http://localhost:8000/organization/social-media/facebook/callback',
        'services.facebook.graph_version' => 'v27.0',
    ]);

    $response = $this->actingAs($owner, 'organization')
        ->get(route('organization.social-media.facebook.redirect'));

    $response->assertRedirect();
    expect($response->headers->get('Location'))->toContain('facebook.com');
    expect($response->headers->get('Location'))->toContain('dialog/oauth');
});

test('facebook oauth callback connects a single page', function () {
    [$owner, $organization] = makeOrganizationOwner();

    config([
        'services.facebook.client_id' => '1234567890',
        'services.facebook.client_secret' => 'test-secret',
        'services.facebook.redirect' => 'http://localhost:8000/organization/social-media/facebook/callback',
        'services.facebook.graph_version' => 'v27.0',
    ]);

    session([
        'facebook_oauth_state' => 'test-state',
        'facebook_oauth_organization_id' => $organization->id,
    ]);

    Http::fake([
        'graph.facebook.com/*/oauth/access_token*' => Http::response([
            'access_token' => 'user-access-token',
        ], 200),
        'graph.facebook.com/*/me/accounts*' => Http::response([
            'data' => [
                [
                    'id' => '9876543210',
                    'name' => 'Demo Commerce Page',
                    'access_token' => 'page-access-token',
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($owner, 'organization')
        ->get(route('organization.social-media.facebook.callback', [
            'code' => 'auth-code',
            'state' => 'test-state',
        ]))
        ->assertRedirect(route('organization.social-media.index'));

    $this->assertDatabaseHas('messenger_connections', [
        'organization_id' => $organization->id,
        'page_id' => '9876543210',
        'page_name' => 'Demo Commerce Page',
        'is_connected' => 1,
    ]);
});

test('organization can disconnect facebook from social media page', function () {
    [$owner, $organization] = makeOrganizationOwner();

    $organization->messengerConnection()->create([
        'page_id' => '1234567890',
        'page_name' => 'Demo Commerce Page',
        'access_token' => 'test-page-token',
        'is_connected' => true,
        'connected_at' => now(),
    ]);

    $this->actingAs($owner, 'organization')
        ->post(route('organization.social-media.disconnect'), [
            'channel' => 'facebook',
        ])
        ->assertRedirect(route('organization.social-media.index'));

    expect($organization->fresh()->messengerConnection->is_connected)->toBeFalse();
});
