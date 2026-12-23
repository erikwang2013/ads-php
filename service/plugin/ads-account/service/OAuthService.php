<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace plugin\ads_account\service;

use plugin\ads_account\model\PlatformAccount;
use plugin\ads_account\model\AuthToken;
use plugin\ads_platform\src\AdapterRegistry;
use erik\support\CacheService;
use Illuminate\Database\Capsule\Manager as DB;
use Throwable;
use RuntimeException;
use InvalidArgumentException;

class OAuthService
{
    public function getAuthUrl(string $platform, string $redirectUri): array
    {
        $adapter = AdapterRegistry::get($platform);
        if (!$adapter) {
            throw new InvalidArgumentException("Unsupported platform: $platform");
        }

        $state = bin2hex(random_bytes(16));
        AuthToken::create([
            'platform'    => $platform,
            'state'       => $state,
            'redirect_uri'=> $redirectUri,
            'expires_at'  => now()->addMinutes(10),
        ]);

        return [
            'auth_url' => $adapter->buildAuthUrl($redirectUri, $state),
            'state'    => $state,
        ];
    }

    public function handleCallback(string $platform, string $state, string $code): PlatformAccount
    {
        $authToken = AuthToken::where('state', $state)
            ->where('platform', $platform)
            ->first();

        if (!$authToken || $authToken->isExpired()) {
            throw new RuntimeException('Invalid or expired state');
        }

        $adapter = AdapterRegistry::get($platform);
        if (!$adapter) {
            throw new InvalidArgumentException("Unsupported platform: $platform");
        }

        $tokenData = $adapter->exchangeToken($code, $authToken->redirect_uri);

        // 外部账号信息查询放在事务外，避免网络调用期间占用数据库事务
        $infos = [];
        if (!empty($tokenData['advertiser_ids'])) {
            try {
                $infos = $adapter->fetchAccountInfo($tokenData['access_token']);
            } catch (Throwable $e) {
                // account name fetch failure doesn't block binding
            }
        }

        $account = DB::transaction(function () use ($platform, $tokenData, $infos, $authToken) {
            $account = PlatformAccount::create([
                'platform'                => $platform,
                'account_id_on_platform'  => $tokenData['advertiser_ids'][0] ?? '0',
                'access_token'            => $tokenData['access_token'],
                'refresh_token'           => $tokenData['refresh_token'] ?? '',
                'token_expires_at'        => now()->addSeconds($tokenData['expires_in'] ?? 86400),
                'status'                  => 1,
            ]);

            if (is_array($infos)) {
                foreach ($infos as $info) {
                    PlatformAccount::updateOrCreate(
                        [
                            'platform'               => $platform,
                            'account_id_on_platform' => $info['account_id_on_platform'],
                        ],
                        [
                            'account_name'     => $info['account_name'],
                            'access_token'     => $tokenData['access_token'],
                            'refresh_token'    => $tokenData['refresh_token'] ?? '',
                            'token_expires_at' => now()->addSeconds($tokenData['expires_in'] ?? 86400),
                            'status'           => 1,
                        ]
                    );
                }
            }

            $authToken->delete();

            return $account;
        });

        CacheService::flush('cache:accounts:');

        return $account;
    }

    public function refreshAccessToken(PlatformAccount $account): void
    {
        $adapter = AdapterRegistry::get($account->platform);
        if (!$adapter || empty($account->refresh_token)) {
            return;
        }

        $tokenData = $adapter->refreshToken($account->refresh_token);

        $account->update([
            'access_token'     => $tokenData['access_token'],
            'refresh_token'    => $tokenData['refresh_token'] ?? $account->refresh_token,
            'token_expires_at' => now()->addSeconds($tokenData['expires_in'] ?? 86400),
        ]);
        CacheService::flush('cache:accounts:');
    }
}
