<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace plugin\ads_task\task;

use plugin\ads_account\model\PlatformAccount;
use plugin\ads_platform\src\AdapterRegistry;
use plugin\ads_platform\src\ReportRequest;
use erik\support\CacheService;
use erik\support\Lock;
use erik\support\SnowflakeId;
use Illuminate\Database\Capsule\Manager as DB;
use support\Log;
use Throwable;

class DataSyncTask
{
    public function execute(): void
    {
        $accounts = PlatformAccount::query()
            ->where('status', 1)
            ->where('sync_enabled', 1)
            ->get();

        foreach ($accounts as $account) {
            if (!AdapterRegistry::get($account->platform)) continue;

            try {
                if ($this->executeSingleAccount((int) $account->id)) {
                    echo "  Done.\n";
                } else {
                    echo "  Skipped (sync already running).\n";
                }
            } catch (Throwable $e) {
                $this->recordFailure($account, $e);
                echo "  Failed: {$e->getMessage()}\n";
            }
        }
    }

    /**
     * 单账号同步：账号级分布式锁防止与重试/手动同步并发；
     * 整账号写入包在一个事务内，任一步失败全部回滚，不留下半截数据。
     *
     * @return bool false 表示该账号正在被其它进程同步
     */
    public function executeSingleAccount(int $accountId): bool
    {
        $account = PlatformAccount::query()->find($accountId);
        if (!$account) {
            throw new \RuntimeException("Account {$accountId} not found");
        }

        echo "Syncing account {$account->id} ({$account->platform})...\n";

        $ran = Lock::run("lock:sync:account:{$accountId}", 600, function () use ($account) {
            DB::transaction(function () use ($account) {
                $this->syncAccount($account);
                $account->update(['last_sync_at' => now()]);
            });
            return true;
        });

        if ($ran === null) {
            return false;
        }

        CacheService::flush('cache:dashboard:');
        CacheService::flush('cache:accounts:');
        echo "  Done.\n";
        return true;
    }

    public function recordFailure(PlatformAccount $account, Throwable $e): void
    {
        try {
            DB::table('ads_sync_errors')->insert([
                'id'                  => SnowflakeId::next(),
                'platform_account_id' => $account->id,
                'platform'            => $account->platform,
                'error_message'       => $e->getMessage(),
                'next_retry_at'       => now()->addMinutes(5),
                'created_at'          => now(),
            ]);
        } catch (Throwable $logError) {
            Log::error('record sync failure failed', ['exception' => $logError]);
        }
    }

    private function syncAccount(PlatformAccount $account): void
    {
        $adapter = AdapterRegistry::get($account->platform);
        if (!$adapter) {
            throw new \RuntimeException("No adapter for platform {$account->platform}");
        }

        // Sync campaigns
        $campaignRows = [];
        foreach ($adapter->fetchCampaigns($account->access_token, $account->account_id_on_platform) as $row) {
            $campaignRows[] = [
                'id'                   => SnowflakeId::next(),
                'platform_account_id'  => $account->id,
                'platform'             => $account->platform,
                'platform_campaign_id' => $row['platform_campaign_id'],
                'name'                 => $row['name'] ?? '',
                'daily_budget'         => $row['daily_budget'] ?? 0,
                'status'               => $row['status'] ?? null,
                'extra'                => json_encode($row['extra'] ?? [], JSON_UNESCAPED_UNICODE),
                'synced_at'            => now(),
                'updated_at'           => now(),
            ];
        }
        if ($campaignRows) {
            DB::table('ads_campaigns')->upsert(
                $campaignRows,
                ['platform_account_id', 'platform_campaign_id'],
                ['platform', 'name', 'daily_budget', 'status', 'extra', 'synced_at', 'updated_at']
            );
        }

        // Sync ad groups
        $campaigns = DB::table('ads_campaigns')
            ->where('platform_account_id', $account->id)
            ->get();
        $adGroupRows = [];
        foreach ($campaigns as $campaign) {
            foreach ($adapter->fetchAdGroups($account->access_token, $account->account_id_on_platform, $campaign->platform_campaign_id) as $row) {
                $adGroupRows[] = [
                    'id'                   => SnowflakeId::next(),
                    'campaign_id'          => $campaign->id,
                    'platform_adgroup_id'  => $row['platform_adgroup_id'],
                    'name'                 => $row['name'] ?? '',
                    'status'               => $row['status'] ?? null,
                    'bid_amount'           => $row['bid_amount'] ?? 0,
                    'bid_type'             => $row['bid_type'] ?? null,
                    'targeting'            => json_encode($row['targeting'] ?? [], JSON_UNESCAPED_UNICODE),
                    'extra'                => json_encode($row['extra'] ?? [], JSON_UNESCAPED_UNICODE),
                    'updated_at'           => now(),
                ];
            }
        }
        if ($adGroupRows) {
            DB::table('ads_ad_groups')->upsert(
                $adGroupRows,
                ['campaign_id', 'platform_adgroup_id'],
                ['name', 'status', 'bid_amount', 'bid_type', 'targeting', 'extra', 'updated_at']
            );
        }

        // Sync creatives
        $adGroups = DB::table('ads_ad_groups')
            ->whereIn('campaign_id', $campaigns->pluck('id')->toArray())
            ->get();
        $creativeRows = [];
        foreach ($adGroups as $adGroup) {
            foreach ($adapter->fetchCreatives($account->access_token, $account->account_id_on_platform, $adGroup->platform_adgroup_id) as $row) {
                $creativeRows[] = [
                    'id'                   => SnowflakeId::next(),
                    'ad_group_id'          => $adGroup->id,
                    'platform_creative_id' => $row['platform_creative_id'],
                    'title'                => $row['title'] ?? '',
                    'description'          => $row['description'] ?? null,
                    'media_type'           => $row['media_type'] ?? null,
                    'media_urls'           => json_encode($row['media_urls'] ?? [], JSON_UNESCAPED_UNICODE),
                    'landing_url'          => $row['landing_url'] ?? null,
                    'extra'                => json_encode($row['extra'] ?? [], JSON_UNESCAPED_UNICODE),
                    'updated_at'           => now(),
                ];
            }
        }
        if ($creativeRows) {
            DB::table('ads_creatives')->upsert(
                $creativeRows,
                ['ad_group_id', 'platform_creative_id'],
                ['title', 'description', 'media_type', 'media_urls', 'landing_url', 'extra', 'updated_at']
            );
        }

        // Sync reports (last 2 days)
        $req = new ReportRequest(
            dateStart: date('Y-m-d', strtotime('-2 days')),
            dateEnd:   date('Y-m-d'),
            granularity: 'daily',
            metrics: ['cost', 'impressions', 'clicks', 'conversions', 'ctr', 'cvr', 'cpc', 'cpm', 'roi'],
        );

        $campaignIds = [];
        foreach ($campaigns as $campaign) {
            $campaignIds[(string) $campaign->platform_campaign_id] = (int) $campaign->id;
        }

        $metricRows = [];
        foreach ($adapter->fetchReports($account->access_token, $account->account_id_on_platform, $req) as $row) {
            $platformCampaignId = (string) ($row['platform_campaign_id'] ?? '');
            $metricRows[] = [
                'id'                  => SnowflakeId::next(),
                'platform'            => $account->platform,
                'platform_account_id' => $account->id,
                // 唯一键列不允许 NULL（MySQL 唯一索引允许多个 NULL 会破坏幂等），无关联用 0
                'campaign_id'         => $campaignIds[$platformCampaignId] ?? 0,
                'ad_group_id'         => 0,
                'creative_id'         => 0,
                'date'                => $row['date'] ?? date('Y-m-d'),
                'granularity'         => 'daily',
                'cost'                => $row['cost'] ?? 0,
                'impressions'         => $row['impressions'] ?? 0,
                'clicks'              => $row['clicks'] ?? 0,
                'conversions'         => $row['conversions'] ?? 0,
                'ctr'                 => $row['ctr'] ?? 0,
                'cpm'                 => $row['cpm'] ?? 0,
                'cpc'                 => $row['cpc'] ?? 0,
                'cvr'                 => $row['cvr'] ?? 0,
            ];
        }
        if ($metricRows) {
            DB::table('ads_report_metrics')->upsert(
                $metricRows,
                ['platform', 'platform_account_id', 'campaign_id', 'ad_group_id', 'creative_id', 'date', 'granularity'],
                ['cost', 'impressions', 'clicks', 'conversions', 'ctr', 'cpm', 'cpc', 'cvr']
            );
        }
    }
}
