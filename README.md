# Ads Platform — 多平台广告管理系统

> **项目概览**：https://package.erik.xyz/ads-php

（多语言版本文档见历史 tag：`git checkout v4.0.0 -- docs/README.*.md`）

Copyright (c) 2026 erik — erik@erik.xyz — https://erik.xyz

## 项目宠物「阿章」

![项目宠物 阿章](assets/diagrams/pet.svg)

**阿章**（zhāng）是本项目的吉祥物：一只章鱼。它八爪齐下，每条触手各管一摊、同时伸向 29 个平台——正是这套系统在做的事。

| 形象 | 寓意 | 对应实现 |
|------|------|---------|
| 八条触手 | 五个插件各司其职、并行不悖 | ads-account / ads-api / ads-platform / ads-storage / ads-task |
| 触手吸盘 | 数据一路吸附汇总 | 29 家平台 → 统一 `/api/v1` |
| 双目前视 | 单端聚焦 | Vue 3 管理后台统一查看 |
| 眨眼 + 起伏 | 周期性轮询与守护 | 3 个定时任务（3/10/55 分钟）循环采集；22 项防护静默运行 |
| 外环 29 个节点 | 29 个平台常驻在线 | 16 国内 + 13 国际，逐个盯住 |

阿章已整合进代码：管理后台 **登录页** 与 **favicon**。

> SVG 源码 [assets/diagrams/pet.svg](assets/diagrams/pet.svg)（无文字，13 种语言文档共用同一份；含 SMIL 眨眼与呼吸动画）

---


## 项目宠物表情形态 · 阿章

| 笑 | 欢乐 | 哭 | 沮丧 | 惊恐 | 愤怒 |
|---|---|---|---|---|---|
| ![笑](assets/pet-expressions/smile.svg) | ![欢乐](assets/pet-expressions/joy.svg) | ![哭](assets/pet-expressions/cry.svg) | ![沮丧](assets/pet-expressions/depressed.svg) | ![惊恐](assets/pet-expressions/terrified.svg) | ![愤怒](assets/pet-expressions/angry.svg) |
| `:emoji-smile:` | `:emoji-joy:` | `:emoji-cry:` | `:emoji-depressed:` | `:emoji-terrified:` | `:emoji-angry:` |

| 撒娇 | 卖萌 | 讨好 | 敲打 | 捂脸 | 吐舌头 |
|---|---|---|---|---|---|
| ![撒娇](assets/pet-expressions/coquettish.svg) | ![卖萌](assets/pet-expressions/cute.svg) | ![讨好](assets/pet-expressions/pleasing.svg) | ![敲打](assets/pet-expressions/knocking.svg) | ![捂脸](assets/pet-expressions/facepalm.svg) | ![吐舌头](assets/pet-expressions/tongue.svg) |
| `:emoji-coquettish:` | `:emoji-cute:` | `:emoji-pleasing:` | `:emoji-knocking:` | `:emoji-facepalm:` | `:emoji-tongue:` |

> 12 种彩色动态形态：笑 / 欢乐 / 哭 / 沮丧 / 惊恐 / 愤怒 / 撒娇 / 卖萌 / 讨好 / 敲打 / 捂脸 / 吐舌头。每个 SVG 自带表情、情绪特效与整体动效，并遵循 `prefers-reduced-motion`。

## 视觉资产授权 / Visual Assets License

本项目的项目宠物、图片、图标、表情（包括 `assets/pet-expressions/` 等目录下的
SVG / PNG）**不是开源资产**，版权归作者所有。未经书面许可不得复制、修改、再分发或
用于商业用途；商业使用需取得商业授权，联系 **erik@erik.xyz**。详见
[ASSETS-LICENSE.md](ASSETS-LICENSE.md)。

> 代码部分仍遵循仓库原有 `LICENSE`；第三方素材（如明确标注的 Go Gopher 等）仍遵循其原许可证。


## 概述

**Ads Platform** 是一套多平台广告数据管理系统，对接 **29 个广告平台**（国内 16 家 + 国际 13 家），统一管理多平台账户与投放数据概览。

- **账户管理** — OAuth 授权与多平台账户绑定
- **数据概览** — 仪表盘跨平台指标汇总
- **素材库** — 图片/视频素材管理、画廊预览
- **素材存储** — 本地磁盘存储
- **管理后台** — Vue 3 + TypeScript + Element Plus
- **稳定可靠** — 平台调用熔断/降级/超时、三级缓存、高并发优化、22 项安全防护
- **国际化** — 界面中英双语
- **项目宠物** — 章鱼「阿章」，八爪并行，24 小时值守 29 个平台（[pet.svg](assets/diagrams/pet.svg)）

> API 文档：本地 `docs/api.md`（仅本地工作副本，历史 tag 保留完整副本）<br>
> 版本对比：[开源版 vs 商业版](#开源版-vs-商业版)
>
> 商业授权：Standard / Full 版请联系 erik@erik.xyz

### 支持的平台

#### 国内 (16)
| 平台 | 适配器 | 认证 |
|------|--------|------|
| 巨量引擎 | Juliang | OAuth2 Access-Token |
| 百度营销 | Baidu | OAuth2 + 信封签名 |
| 淘宝/阿里妈妈 | Taobao | OAuth2 + MD5 |
| 腾讯广告 | Tencent | OAuth2 + nonce |
| 快手磁力引擎 | Kuaishou | OAuth2 URL参数 |
| 小红书蒲公英 | Xiaohongshu | OAuth2 Bearer |
| 微博粉丝通 | Weibo | OAuth2 Bearer |
| B站花火 | Bilibili | OAuth2 Bearer |
| 优酷广告 | Youku | OAuth2 + MD5 |
| 美团广告 | Meituan | OAuth2 Bearer |
| 知乎广告 | Zhihu | OAuth2 Bearer |
| 360推广 | Qihoo360 | API Key + Sign |
| 搜狗推广 | Sogou | API Key + Sign |
| 友盟 | Umeng | API Key + MD5 |
| 京东京准通 | Jingdong | OAuth2 + MD5 |
| 拼多多广告 | Pinduoduo | OAuth2 + 自定义Sign |

#### 国际 (13)
| 平台 | 适配器 | 认证 |
|------|--------|------|
| Google Ads | Google | OAuth2 + GAQL |
| YouTube Ads | Youtube | OAuth2 + GAQL |
| Meta Ads | Meta | OAuth2 URL参数 |
| TikTok Ads | Tiktok | OAuth2 Access-Token |
| LinkedIn Ads | Linkedin | OAuth2 Bearer |
| Snapchat Ads | Snapchat | OAuth2 Bearer |
| Pinterest Ads | Pinterest | OAuth2 Bearer |
| Twitter/X Ads | Twitter | OAuth2 Bearer |
| Amazon Ads | Amazon | OAuth2 + Profile |
| The Trade Desk | TheTradeDesk | HMAC-SHA256 |
| Spotify Ads | Spotify | OAuth2 Bearer |
| Twitch Ads | Twitch | OAuth2 Bearer + ClientId |
| Netflix Ads | Netflix | OAuth2 client_credentials |

---

## 开源版 vs 商业版

> 商业版授权：**erik@erik.xyz**

本仓库为公开源码的精简版；下表的商业版指完整功能线（Full）。两版共用 29 个平台适配器与核心安全基线，版本号各自独立、不可直接比较。Standard 版功能介于开源版与 Full 之间，具体以授权版本说明为准。

| 维度 | 开源版（本仓库） | 商业版（Full） |
|------|------------------|----------------|
| 产品定位 | 轻量账户 / 仪表盘 / 素材 / 数据同步 | 完整投放管理、报表、告警、归因与多租户运营平台 |
| 授权方式 | 公开源码；个人学习/研究，商业使用需书面授权 | 商业授权（Standard / Full），联系 erik@erik.xyz |
| 工程规模 | 5 插件 · 10 控制器 · 23 路由 + 4 安装路由 · 8 表 · 6 管理页 | 8 插件 · 21 控制器 · 78 路由 · 29 表 · 21 管理页 |
| 平台适配器 | 29（16 国内 + 13 国际） | 29（16 国内 + 13 国际） |
| 账户 OAuth / 数据同步 | ✅ | ✅ |
| 仪表盘 | ✅ 8 KPI | ✅ 8 KPI + 更多报表视图 |
| 广告计划 | 只读列表 | CRUD + 启停 + 批量 |
| 广告组 / 广告创意 | — | CRUD + 启停 / 列表 + 详情 |
| 自定义报表 / 导出 | — | 多维度报表 + CSV/Excel/PDF |
| 跨平台归因 | — | 5 模型 · 30 天回溯 |
| 告警 / 通知 | — | 规则引擎 + 记录 + 通知中心 |
| 自动出价 / 定向模板 | — | ✅ |
| 预算预警 / 投放日历 | — | 三段预警 / Gantt 日历 |
| 转化回传 | — | 转化 API + 数据表 |
| 素材存储 | 本地磁盘 | 本地 + OSS/COS/S3 + 预签名直传 + CDN 服务商 |
| 多租户 / 配额 | 单租户 | 租户隔离 + 套餐配额 |
| 管理端账号 | 单管理员（.env） | RBAC + 用户管理 + 审计日志 |
| 测试 | 175 tests / 507 assertions | 300 个测试方法 / 52 个测试文件 |
| 文档 / 站点 | README | 12 语言文档（639 文件）+ 官网 site |
| 安全 | 22 项核心防护 | 同左 + 多租户隔离、RBAC、审计 |
| 版本线 | v4.1.x（精简线） | v3.4.x（完整线） |

**商业授权与交付**：Standard / Full 版授权、私有化部署与定制开发请联系 **erik@erik.xyz**。

---

## 技术栈

| 层 | 技术 | 说明 |
|----|------|------|
| 服务端 | webman v2 + PHP 8.4+ | 5 个插件，23 API 端点 + 4 安装向导端点 |
| 数据库 | MySQL 8.0 | 8 张表，ads_ 前缀，Snowflake BIGINT 主键 |
| 缓存 | Redis 7 | 三级缓存 (L1内存/L2 APCu/L3 Redis)、限流计数、Pub/Sub |
| 管理后台 | Vue 3 + TypeScript + Element Plus | SPA 由 Nginx 托管，JWT 直连 service API(端口 8788)，6 页面，ECharts 可视化 |
| 部署 | Docker + Nginx + GHCR | Docker Compose 一键启动，GitHub Actions 自动构建推送 |

## 架构图

![系统架构图](assets/diagrams/architecture.svg)

### 请求流程图

![请求流程图](assets/diagrams/request-flow.svg)

### 功能模块图

![功能模块图](assets/diagrams/functional-modules.svg)

### 数据生命周期图

![数据生命周期图](assets/diagrams/data-lifecycle.svg)


## 架构说明

- **`service/`** — 唯一后端：webman v2 业务 API 服务，监听端口 **8788**。处理广告平台对接、OAuth 授权、数据同步、仪表盘指标、管理员认证与 Web 安装向导。
- **`admin/public/web/`** — Vue 3 + TypeScript + Element Plus 管理端 SPA 源码，构建后由 Nginx 托管；不再包含 PHP 后端。
- **管理后台与业务服务的通信** — Vue SPA 通过 axios（baseURL `/api`）直连 service API，JWT 认证；Nginx 将 `/api/`、`/install`、`/uploads/` 代理至 service:8788。
- **开发模式** — service 在 8788 启动；Vite dev server (端口 5173) 将 `/api` 代理至 service:8788。
- **生产模式** — Nginx 将 `/` 路由至构建后的 SPA（静态文件），将 `/api/`、`/install`、`/uploads/` 路由至 service:8788。

## Erik Stack 集成

| 包 | 用途 |
|----|------|
| `erikwang2013/snowflake-php` | 分布式 Snowflake ID 生成 |
| `erikwang2013/hashids` | API ID 参数加解密 |
| `erikwang2013/jwt-webman` | JWT 认证令牌 |
| `erikwang2013/encryption` | API 层敏感数据加解密 |
| `erikwang2013/encryptable` | DB 字段级自动加解密 |
| `erikwang2013/season` | 国家旗帜标识 |
| `erikwang2013/poster-php` | 滑块验证码（登录保护） |

## 国际化

全部界面支持 **中文 (zh-CN)** / **English (en)** 双语切换：

| 端 | 技术 | 切换方式 |
|----|------|---------|
| Admin | vue-i18n v9 | TopBar 语言下拉菜单，localStorage 持久化 |
| Service API | `erik\support\I18n` | Accept-Language 请求头 / `?lang=` 参数 |

## 安全

### Service 端 (12 层全局 + 路由层认证)

CORS → OriginGuard → SecurityHeaders → AttackGuard → ClientPlatform → ReplayGuard → RateLimit → LoginThrottle → SQLGuard → Validation → ResponseTime → Encryption → AuthMiddleware + SessionLimitMiddleware（路由层）

### 防护能力总览 (22 项)

| 分类 | 防护项 | 说明 |
|------|--------|------|
| 输入检测 | XSS (11模式) | script/iframe/event handler/javascript:/data: |
| | 路径遍历 (7模式) | ../ / null byte / /etc/passwd / .env / .git |
| | Header 注入 | CRLF 检测 |
| | Body 大小限制 | 10 MiB |
| | Content-Type 白名单 | JSON/Form/Multipart/Plain |
| | SQL 注入 | UNION/DROP/ALTER 模式检测 |
| 认证 | JWT Token 绑定 | IP + User-Agent hash 验证 |
| | Token 刷新 + 黑名单 | 旧 Token 自动失效 |
| | 登录节流 | 5 次失败 → 15 分钟锁定 (Redis) |
| | 并发会话限制 | 每用户最大 3 个活跃 Token |
| | 验证码 | 滑块验证码 (5分钟有效, 5px 容差) |
| 请求校验 | CORS 白名单 | 生产环境域名白名单 |
| | Origin/Referer 校验 | 跨域来源验证 |
| | 防重放攻击 | Nonce + Timestamp ±5min (非浏览器端) |
| | 接口限流 | 滑动窗口 60次/60s |
| | SSRF 防护 | OAuth redirect_uri 白名单 |
| 响应头 | CSP | Content-Security-Policy (SPA) |
| | X-Frame-Options / HSTS | 防点击劫持 + HTTPS 强制 |
| | X-Content-Type-Options | nosniff |
| 数据保护 | 传输加密 | EncryptionMiddleware (X-Encrypted) |
| | 存储加密 | Encryptable (DB 字段级) |
| | 日志脱敏 | password/token/secret → \*\*\* |

### 安全架构图

![安全架构图](assets/diagrams/security.svg)

**防御纵深**：外层（Nginx）→ 入口守卫（5层中间件）→ 身份认证（7项）→ 输入校验（4项）→ 频率控制 → 数据加密

**认证**：Service 使用 JWT（24h + refresh 轮换）；管理员账号来自 `service/.env`（`API_USERNAME` + `API_PASSWORD_HASH`，bcrypt）

**二次确认**：删除/解绑/批量操作采用"输入确认词"模式（`GlobalConfirm` + `useConfirmStore`）

---

## 高级功能

| 功能 | 说明 | 技术 |
|------|------|------|
| 素材库 | 图片/视频上传管理、画廊预览、复制 URL | AssetController + Vue 画廊 |
| 平台调用弹性 | per-platform 熔断状态机 (5 次失败→OPEN→30s 半开探活)、降级快速失败、29 适配器超时核查 | CircuitBreaker + GuardedAdapter |
| 素材存储 | 本地磁盘存储 | ads-storage 插件 |

---

## 高并发

| 优化 | 方案 | 文件 |
|------|------|------|
| 数据库读写分离 | 主库 `shared` + 只读副本 `read_replica`，SELECT 自动路由到副本 | `config/database.php` |
| DB 连接池 | `PDO::ATTR_PERSISTENT` 持久连接 + 时区初始化预热 | `config/database.php` |
| Redis 连接池 | `persistent` 持久连接 + 读写分离 `readonly` 配置 | `config/redis.php` |
| 三级缓存 | L1 进程内存 → L2 APCu 共享内存 → L3 Redis | `support/CacheService.php` |
| Nginx 分级限流 | 30r/s + burst 20 + 20 并发连接 + keepalive 32 | `docker/nginx/admin.conf` |
| 水平扩展 | upstream 多实例 + 故障转移 + sticky session | `docker/nginx/admin.conf` |
| 静态资源缓存 | 静态资源 `expires 30d` + `immutable` + `gzip_static` | `docker/nginx/admin.conf` |

---

## 快速启动

### 一键 Web 安装（推荐）

启动 service 后浏览器访问 `/install` 进入安装向导：

```bash
# 启动 service (端口 8788)
cd service && composer install && php start.php start

# 打开浏览器访问 http://127.0.0.1:8788/install
```

安装向导将在网页上引导你完成：
1. **安装令牌** — 本地 `cat service/runtime/install-token.txt`，Docker `docker compose exec php cat runtime/install-token.txt`，填入页面防止未授权安装
2. **数据库连接** — 填写 MySQL 主机、端口、数据库名、用户名密码（Docker 用 `ads`，本地可用 `root`），支持连接测试
3. **Redis 配置** — 填写 Redis 连接信息（可选）
4. **管理员账号** — 设置管理后台登录账号、密码（至少 12 位）、显示名称（写入 `service/.env`）
5. **一键安装** — 自动建库、执行 `install.sql` 创建 8 张表、写入 `.env`（含随机 JWT / 加密密钥）

安装完成后按提示重启 service（`php start.php restart`），访问 `/` 进入管理后台并登录。

### Docker (推荐生产环境)

> Compose 仅对外发布 Nginx 的 80 端口（HTTP）；`php`/`mysql`/`redis` 均不对宿主机暴露。生产环境必须由上游反向代理或负载均衡终止 TLS（或自行挂载 443 证书），不要把 3306/6379/8788 暴露到公网。
>
> **上游 TLS 终止**：必须在 `docker/nginx/admin.conf` 的 http 段启用 `set_real_ip_from <代理 CIDR>` 与 `real_ip_header X-Forwarded-For`，让 `$remote_addr` 还原为真实客户端 IP；否则按 IP 限流和 JWT 的 IP 绑定会把所有客户端视为同一个代理 IP。同时把 80 端口限制为仅代理可访问，避免客户端伪造转发头。代理传入的 `X-Forwarded-Proto` 会用于生成 `APP_URL`；直接在 Nginx 挂载 443 证书时无需该配置，直连行为不变。

```bash
# 1. 准备密钥（compose 从仓库根目录 .env 读取；缺失会直接报错退出）
cat > .env <<'EOF'
DB_PASSWORD=<强密码>
REDIS_PASSWORD=<强密码>
EOF

# 2. 准备 service 环境文件（必做；容器会挂载此文件）
cp service/.env.example service/.env
# 编辑 service/.env：.env 会覆盖 compose 中的 environment 值，必须改成容器内服务名
#   DB_HOST=mysql
#   DB_PORT=3306
#   DB_DATABASE=ads
#   DB_USERNAME=ads
#   DB_PASSWORD=<与根目录 .env 的 DB_PASSWORD 一致>
#   REDIS_HOST=redis
#   REDIS_PORT=6379
#   REDIS_PASSWORD=<与根目录 .env 的 REDIS_PASSWORD 一致>
#   APP_URL=<浏览器访问地址，例如 https://ads.example.com>

# 3. 启动全部服务 (MySQL + Redis + service + Nginx)
docker compose up -d

# 4. 打开安装向导
# 管理后台: http://localhost
# 安装向导: http://localhost/install
# API: http://localhost/api/v1（版本号固定于 URL 路径，不在 Header 传递）
```

MySQL 首次启动会通过挂载的 `install.sql` 建表；`/install` 会再次执行幂等建表 SQL，并把管理员账号与随机密钥写入 `service/.env`（会覆盖上一步的编辑，因此安装向导中数据库用户填 `ads`、密码填根目录 `.env` 的 `DB_PASSWORD`，Redis 密码填 `REDIS_PASSWORD`）。

> 多实例部署必须在 `service/.env` 设置 `JWT_STORAGE=redis`（安装向导会自动写入）；否则 JWT 黑名单落在各实例本地文件，登出/吊销不会跨实例生效。每个节点还需配置不同的 `SNOWFLAKE_DATACENTER_ID`（0-31），并共享 `service/public/uploads` 上传目录（Compose 已挂载 `uploads_data` 卷；多机请用 NFS/共享卷或对象存储），否则素材上传到一台节点后从另一台读取会 404。

> **生产环境务必设置 `OAUTH_ALLOWED_REDIRECTS`**（逗号分隔白名单，支持通配符）。安装向导会自动写入 `<APP_URL>/*`；手动部署时留空则仅允许与 `APP_URL` 同主机（host）的 redirect 地址，其他地址一律拒绝。

### 从旧版本升级（加密密钥）

旧版安装器只写 `APP_ENCRYPTION_KEY` 且使用 `ENCRYPTION_CIPHER=aes-128-ecb`，新版字段加密读取 `ENCRYPTION_KEY`。升级时请把原 `APP_ENCRYPTION_KEY` 的值复制为 `ENCRYPTION_KEY`，并保留旧的 `ENCRYPTION_CIPHER=aes-128-ecb`，直到已加密的 token 全部重新加密完成，再切换到 `aes-256-gcm` 与新密钥。

升级重启后请清理 service 所用 Redis DB 的旧键：`ads:cache:*`（旧账户缓存里可能仍有明文 token）和 `ads:sessions:*`（旧版是 SET，新版是 ZSET，类型冲突会暂时跳过会话限制），或直接 `FLUSHDB`。登录验证码默认强制（`CAPTCHA_ENABLED=true`）；纯 API 客户端需要实现滑块验证码，或显式设为 `false`（会降低爆破防护）。

旧库升级请重新执行 `install.sql` 中 `ads_report_metrics` 末尾的 `UPDATE`/`ALTER` 语句（把 NULL 唯一键列归零并改为 `NOT NULL DEFAULT 0`），否则同步写入的幂等 upsert 与旧数据无法匹配。

### 本地开发

```bash
# 服务端 (端口 8788)
cd service && composer install && php start.php start

# 管理后台 (端口 5173)
cd admin/public/web && npm install && npm run dev

# TypeScript 检查
cd admin/public/web && npx vue-tsc --noEmit   # 零错误
```

---

## 项目结构

```
ads-php/
├── service/                           # 用户端业务服务 (webman v2 :8788)
│   ├── plugin/
│   │   ├── ads-api/                   # REST API (23 端点，版本路由 /api/v1) + 安装向导
│   │   │   ├── controller/            # 10 个控制器（v1/* + InstallController）
│   │   │   ├── middleware/            # 14 个中间件
│   │   │   ├── config/route.php       # 路由定义（含 4 条安装路由）
│   │   ├── ads-platform/              # 平台适配器核心
│   │   │   ├── adapter/               # 29 个平台适配器
│   │   │   ├── src/                   # AdapterRegistry, CampaignData
│   │   │   └── model/                 # Campaign
│   │   ├── ads-account/               # OAuth 账户管理
│   │   ├── ads-task/                  # 定时任务调度 (3 cron)
│   │   └── ads-storage/               # 本地素材存储
│   ├── public/                        # 静态资源 (webman 内置静态处理)
│   │   └── img/                       # 公共静态图片
│   ├── support/                       # Erik Stack 工具类
│   │   ├── ControllerTrait.php        # 控制器公共 trait
│   │   ├── JwtService.php             # JWT 包装类
│   │   ├── CacheService.php           # Redis 缓存服务
│   │   ├── ExceptionHandler.php       # API 异常处理器
│   │   └── ApiResponse.php            # 统一响应格式
│   ├── config/                        # 全局配置 (DB/Redis/Log/Middleware)
│   ├── tests/                         # PHPUnit 测试 (175 tests)
│   │   ├── Unit/                      # 单元测试 (Middleware, Task, Engines)
│   │   └── Integration/               # 集成测试 (Auth, Health, API)
│   └── start.php                      # 服务入口
├── admin/public/web/                  # Vue 3 管理端 SPA（无 PHP 后端，Nginx 托管）
│   ├── public/pet.svg                 # 项目宠物「阿章」，favicon + 登录页
│   ├── src/
│   │   ├── views/                     # 6 个 Vue 页面
│   │   │   ├── dashboard/             # 仪表盘 (ECharts)
│   │   │   ├── account/               # 账户列表 + 绑定
│   │   │   ├── asset/                 # 素材库
│   │   │   ├── sync/                  # 同步状态
│   │   │   └── login/                 # 登录页 (阿章)
│   │   ├── api/                       # API 客户端
│   │   ├── stores/                    # Pinia Store
│   │   └── components/                # 共享组件 (ListPageLayout 等)
│   └── dist/                          # 构建产物 (不入库，CI 构建)
├── docker/                            # Docker & Nginx 配置
├── .github/workflows/                 # CI (语法→测试→TS→Docker) + CD (构建推送)
├── assets/                            # 公开视觉资产（版权归属见 ASSETS-LICENSE.md）
│   ├── diagrams/                      # 架构/请求流程/功能模块/数据生命周期/安全架构 + pet.svg
│   ├── pet-expressions/               # 阿章 12 种表情 SVG
│   └── weixinpay.png / alipay.png     # 打赏收款码
├── docker-compose.yml
├── Dockerfile                         # service 镜像
├── Dockerfile.admin                   # SPA 构建 + Nginx 镜像
└── Makefile
```

## API 端点

> 全部 API 端点定义（请求/响应示例、错误码、限流策略）见本地 `docs/api.md`（历史 tag 保留完整副本）；路由清单见 [service/plugin/ads-api/config/route.php](service/plugin/ads-api/config/route.php)。

## 数据库

**命名规范**: 表前缀 `ads_`，主键 `BIGINT UNSIGNED PRIMARY KEY`（无自增，Snowflake ID），引擎 InnoDB，字符集 utf8mb4

| 分类 | 表名 | 用途 |
|------|------|------|
| 账户 | `ads_platform_accounts`, `ads_auth_tokens` | OAuth 平台账户 |
| 投放数据 | `ads_campaigns`, `ads_ad_groups`, `ads_creatives` | 平台同步的只读投放层级 |
| 指标 | `ads_report_metrics` | 仪表盘使用的同步指标 |
| 素材 | `ads_assets` | 创意素材库 |
| 系统 | `ads_sync_errors` | 同步错误 |

---

## 定时任务

| 任务 | 频率 | 功能 |
|------|------|------|
| TokenRefreshTask | 每 55 分钟 | 扫描过期 OAuth Token，自动刷新 |
| DataSyncTask | 每 10 分钟 | 拉取各平台计划+广告组+创意+指标，写入统一表，清除缓存 |
| RetrySyncTask | 每 3 分钟 | 重试失败的同步任务（最多3次，指数退避） |

---

## 测试

```bash
cd service && ./vendor/bin/phpunit
# 175 测试 / 507 断言
```

**覆盖范围**: 14 个中间件 · 5 插件业务层 (账户/平台/任务/存储) · API 集成测试 (23 路由)

**测试报告**: PHP 单元 / API 自动化测试 + Bug 汇总。

```bash
# TypeScript 检查
cd admin/public/web && npx vue-tsc --noEmit   # 零错误
```

## CI/CD

**CI** (`.github/workflows/ci.yml`): 自动管线 — **PHP Syntax → PHPUnit → TypeScript → Docker Build**

**CD** (`.github/workflows/deploy.yml`): 手动触发 — **Docker Buildx → 推送 GHCR (service/admin) → 部署通知**

`.github/dependabot.yml` 每周自动更新 Composer + npm + Docker 依赖。

---

## 开源不易，欢迎支持

| 微信 | 支付宝 |
|:---:|:---:|
| ![微信](assets/weixinpay.png "微信") | ![支付宝](assets/alipay.png "支付宝") |

## 项目授权 / Project License

Copyright (c) 2026 erik — erik@erik.xyz — https://erik.xyz

- 本项目仅供个人学习、研究使用。
- 未经作者书面授权，禁止任何形式的商业使用（包括但不限于商业部署、付费服务、二次销售、SaaS 运营及以本项目为基础提供商业服务）。
- 商业授权请联系 **erik@erik.xyz**。
- 未经授权的商业使用，作者将在全球范围内依法追究法律责任，并保留终身追责的权利。
- 第三方组件仍遵循其各自原有的许可证；视觉资产适用仓库内的 ASSETS-LICENSE.md（如适用）。

**English:** This project is provided for personal study and research only. Commercial use of any kind requires prior written authorization from the author (erik@erik.xyz). Unauthorized commercial use will be pursued for legal liability worldwide, and the author reserves the right to pursue such liability for life. Third-party components remain under their original licenses; visual assets are governed by ASSETS-LICENSE.md where applicable.
