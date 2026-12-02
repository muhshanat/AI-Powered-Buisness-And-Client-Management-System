<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\MessengerConnection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MessengerConnectionController extends Controller
{
    private function currentOrganization()
    {
        return Auth::guard('organization')->user()
            ->organizations()
            ->where('organizations.status', 'approved')
            ->wherePivot('is_active', true)
            ->firstOrFail();
    }

    private function facebookRedirectUri(): string
    {
        return config('services.facebook.redirect')
            ?: route('organization.social-media.facebook.callback');
    }

    private function graphVersion(): string
    {
        return config('services.facebook.graph_version', 'v27.0');
    }

    public function index(): View
    {
        $organization = $this->currentOrganization();

        return view('organization.social-media.index', [
            'organization' => $organization,
            'facebookConnected' => (bool) $organization->messengerConnection?->is_connected,
            'instagramConnected' => (bool) $organization->instagramConnection?->is_connected,
            'whatsappConnected' => (bool) $organization->whatsappConnection?->is_connected,
            'facebookPages' => session('facebook_pages', []),
        ]);
    }

    public function redirectToFacebook(): RedirectResponse
    {
        $clientId = config('services.facebook.client_id');

        if (! filled($clientId) || ! filled(config('services.facebook.client_secret'))) {
            return redirect()
                ->route('organization.social-media.index')
                ->withErrors([
                    'channel' => 'Facebook App ID and App Secret are not configured. Add FACEBOOK_CLIENT_ID and FACEBOOK_CLIENT_SECRET to your .env file.',
                ]);
        }

        $state = Str::random(40);
        session([
            'facebook_oauth_state' => $state,
            'facebook_oauth_organization_id' => $this->currentOrganization()->id,
        ]);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->facebookRedirectUri(),
            'state' => $state,
            'response_type' => 'code',
            'scope' => implode(',', [
                'public_profile',
                'email',
                'pages_show_list',
                'pages_messaging',
                'pages_manage_metadata',
            ]),
        ]);

        return redirect(
            'https://www.facebook.com/'.$this->graphVersion().'/dialog/oauth?'.$query
        );
    }

    public function handleFacebookCallback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()
                ->route('organization.social-media.index')
                ->withErrors([
                    'channel' => 'Facebook login was cancelled or denied.',
                ]);
        }

        $expectedState = session('facebook_oauth_state');
        $organizationId = session('facebook_oauth_organization_id');

        if (
            ! $expectedState
            || $request->string('state')->toString() !== $expectedState
            || ! $organizationId
        ) {
            return redirect()
                ->route('organization.social-media.index')
                ->withErrors([
                    'channel' => 'Invalid Facebook login session. Please try again.',
                ]);
        }

        $organization = $this->currentOrganization();

        if ($organization->id !== (int) $organizationId) {
            return redirect()
                ->route('organization.social-media.index')
                ->withErrors([
                    'channel' => 'Facebook login does not match the current organization.',
                ]);
        }

        $code = $request->string('code')->toString();

        if ($code === '') {
            return redirect()
                ->route('organization.social-media.index')
                ->withErrors([
                    'channel' => 'Facebook did not return an authorization code.',
                ]);
        }

        try {
            $tokenResponse = Http::asForm()->timeout(20)->get(
                'https://graph.facebook.com/'.$this->graphVersion().'/oauth/access_token',
                [
                    'client_id' => config('services.facebook.client_id'),
                    'client_secret' => config('services.facebook.client_secret'),
                    'redirect_uri' => $this->facebookRedirectUri(),
                    'code' => $code,
                ]
            );

            if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
                Log::warning('Facebook OAuth token exchange failed', [
                    'response' => $tokenResponse->json(),
                ]);

                return redirect()
                    ->route('organization.social-media.index')
                    ->withErrors([
                        'channel' => 'Could not complete Facebook login. Check your App ID and Secret.',
                    ]);
            }

            $userToken = $tokenResponse->json('access_token');

            $pagesResponse = Http::timeout(20)->get(
                'https://graph.facebook.com/'.$this->graphVersion().'/me/accounts',
                [
                    'fields' => 'id,name,access_token,tasks',
                    'access_token' => $userToken,
                ]
            );

            if (! $pagesResponse->successful()) {
                return redirect()
                    ->route('organization.social-media.index')
                    ->withErrors([
                        'channel' => 'Could not load your Facebook Pages.',
                    ]);
            }

            $pages = collect($pagesResponse->json('data') ?? [])
                ->map(fn (array $page) => [
                    'id' => (string) ($page['id'] ?? ''),
                    'name' => (string) ($page['name'] ?? 'Facebook Page'),
                    'access_token' => (string) ($page['access_token'] ?? ''),
                ])
                ->filter(fn (array $page) => $page['id'] !== '' && $page['access_token'] !== '')
                ->values()
                ->all();

            session()->forget(['facebook_oauth_state', 'facebook_oauth_organization_id']);

            if ($pages === []) {
                return redirect()
                    ->route('organization.social-media.index')
                    ->withErrors([
                        'channel' => 'No Facebook Pages were found for this account.',
                    ]);
            }

            if (count($pages) === 1) {
                if ($error = $this->storeFacebookPage($organization, $pages[0])) {
                    return redirect()
                        ->route('organization.social-media.index')
                        ->withErrors(['channel' => $error]);
                }

                return redirect()
                    ->route('organization.social-media.index')
                    ->with('success', 'Connected with Facebook.');
            }

            session(['facebook_pages' => $pages]);

            return redirect()
                ->route('organization.social-media.index')
                ->with('success', 'Choose which Facebook Page to connect.');
        } catch (ConnectionException $e) {
            Log::warning('Facebook OAuth connection failed', [
                'organization_id' => $organization->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('organization.social-media.index')
                ->withErrors([
                    'channel' => 'Could not reach Facebook. Please try again.',
                ]);
        }
    }

    public function selectFacebookPage(Request $request): RedirectResponse
    {
        $organization = $this->currentOrganization();
        $pages = collect(session('facebook_pages', []));

        $validated = $request->validate([
            'page_id' => ['required', 'string'],
        ]);

        $page = $pages->firstWhere('id', $validated['page_id']);

        if (! $page) {
            return back()->withErrors([
                'channel' => 'Selected Facebook Page is no longer available. Please connect again.',
            ]);
        }

        if ($error = $this->storeFacebookPage($organization, $page)) {
            return redirect()
                ->route('organization.social-media.index')
                ->withErrors(['channel' => $error]);
        }

        session()->forget('facebook_pages');

        return redirect()
            ->route('organization.social-media.index')
            ->with('success', 'Connected with Facebook.');
    }

    /**
     * @param  array{id: string, name: string, access_token: string}  $page
     */
    private function storeFacebookPage($organization, array $page): ?string
    {
        $taken = MessengerConnection::query()
            ->where('page_id', $page['id'])
            ->where('organization_id', '!=', $organization->id)
            ->exists();

        if ($taken) {
            return 'This Facebook Page is already connected to another organization.';
        }

        $organization->messengerConnection()->updateOrCreate(
            ['organization_id' => $organization->id],
            [
                'page_id' => $page['id'],
                'page_name' => $page['name'],
                'access_token' => $page['access_token'],
                'is_connected' => true,
                'connected_at' => now(),
            ]
        );

        return null;
    }

    public function connectInstagram(): RedirectResponse
    {
        $organization = $this->currentOrganization();
        $facebook = $organization->messengerConnection;

        if (! $facebook?->is_connected || ! $facebook->access_token) {
            return back()->withErrors([
                'channel' => 'Connect Facebook first, then connect Instagram.',
            ]);
        }

        $accountId = null;
        $username = null;

        try {
            $response = Http::timeout(20)->get(
                'https://graph.facebook.com/'.$this->graphVersion().'/'.$facebook->page_id,
                [
                    'fields' => 'instagram_business_account{id,username}',
                    'access_token' => $facebook->access_token,
                ]
            );

            if ($response->successful()) {
                $ig = $response->json('instagram_business_account') ?? [];
                $accountId = $ig['id'] ?? null;
                $username = $ig['username'] ?? null;
            }
        } catch (ConnectionException $e) {
            Log::warning('Instagram page lookup failed', [
                'organization_id' => $organization->id,
                'error' => $e->getMessage(),
            ]);
        }

        $organization->instagramConnection()->updateOrCreate(
            ['organization_id' => $organization->id],
            [
                'account_id' => $accountId,
                'username' => $username ?: ($facebook->page_name.' Instagram'),
                'access_token' => $facebook->access_token,
                'is_connected' => true,
                'connected_at' => now(),
            ]
        );

        return redirect()
            ->route('organization.social-media.index')
            ->with('success', 'Connected with Instagram.');
    }

    public function connectWhatsApp(): RedirectResponse
    {
        $organization = $this->currentOrganization();

        $organization->whatsappConnection()->updateOrCreate(
            ['organization_id' => $organization->id],
            [
                'business_account_id' => null,
                'phone_number_id' => 'wa-org-'.$organization->id,
                'display_phone_number' => $organization->phone,
                'access_token' => config('services.messenger.page_access_token'),
                'is_connected' => true,
                'connected_at' => now(),
            ]
        );

        return redirect()
            ->route('organization.social-media.index')
            ->with('success', 'Connected with WhatsApp.');
    }

    public function disconnect(Request $request): RedirectResponse
    {
        $organization = $this->currentOrganization();

        $validated = $request->validate([
            'channel' => ['required', Rule::in(['facebook', 'instagram', 'whatsapp'])],
        ]);

        match ($validated['channel']) {
            'facebook' => $organization->messengerConnection?->update([
                'is_connected' => false,
                'access_token' => null,
                'connected_at' => null,
            ]),
            'instagram' => $organization->instagramConnection?->update([
                'is_connected' => false,
                'access_token' => null,
                'connected_at' => null,
            ]),
            'whatsapp' => $organization->whatsappConnection?->update([
                'is_connected' => false,
                'access_token' => null,
                'connected_at' => null,
            ]),
        };

        $label = ucfirst($validated['channel']);

        return redirect()
            ->route('organization.social-media.index')
            ->with('success', $label.' disconnected.');
    }
}
