<div align="center">

<img src="assets/img/readme-banner.png" width="100%" alt="班级班费管理系统">

<p><b>开源 · 自托管 · 面向班主任与班委的班级财务系统</b><br>
<sub>班费轮次 · 在线 / 线下缴费 · 电子收据 · 催缴群发 · 公告投票 · 数据体检 · 自动备份</sub></p>

[![版本](https://img.shields.io/github/v/release/Momo8715/ClassFundManagementSystem?style=for-the-badge&label=版本&color=6366f1&sort=semver)](https://github.com/Momo8715/ClassFundManagementSystem/releases)
[![CI](https://github.com/Momo8715/ClassFundManagementSystem/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/Momo8715/ClassFundManagementSystem/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Stars](https://img.shields.io/github/stars/Momo8715/ClassFundManagementSystem?style=for-the-badge&logo=github&label=Stars&color=gold)](https://github.com/Momo8715/ClassFundManagementSystem/stargazers)
[![Downloads](https://img.shields.io/github/downloads/Momo8715/ClassFundManagementSystem/total?style=for-the-badge&logo=github&label=Downloads&color=22c55e)](https://github.com/Momo8715/ClassFundManagementSystem/releases)

[**🚀 下载最新版**](https://github.com/Momo8715/ClassFundManagementSystem/releases/latest)　·　[快速开始](#快速开始)　·　[功能特性](#功能特性)　·　[文档](#文档)　·　[问题反馈](https://github.com/Momo8715/ClassFundManagementSystem/issues)

<table>
<tr>
<td align="center" width="25%"><a href="#快速开始">🚀<br><b>快速开始</b></a><br><sub>3 分钟部署</sub></td>
<td align="center" width="25%"><a href="#功能特性">✨<br><b>功能特性</b></a><br><sub>一套账本全流程</sub></td>
<td align="center" width="25%"><a href="#界面预览">🎨<br><b>界面预览</b></a><br><sub>登录与访客入口</sub></td>
<td align="center" width="25%"><a href="#文档">📚<br><b>文档</b></a><br><sub>API / 升级 / 缓存</sub></td>
</tr>
</table>

</div>

<details>
<summary><b>📚 展开完整目录</b></summary>

- [为什么用它](#为什么用它)
- [适合谁](#适合谁)
- [功能特性](#功能特性)
- [系统结构](#系统结构)
- [界面预览](#界面预览)
- [快速开始](#快速开始)
- [核心流程](#核心流程)
- [角色与权限](#角色与权限)
- [安全设计](#安全设计)
- [机器人集成](#机器人集成)
- [项目结构](#项目结构)
- [开发与测试](#开发与测试)
- [常见问题](#常见问题)
- [文档](#文档)
- [版本历史](#版本历史)

</details>

---

## 为什么用它

- **一套账本，三处一致**：班费轮次、缴费追踪、在线支付回执使用同一套「应缴 / 已缴 / 待缴」口径，不再手工对账。
- **学生不用注册也能缴费**：学生打开专属链接即可进入原应用缴费页，系统自动选中本人；支持在线支付、线下缴费和电子收据。
- **班委真正用得起来**：批量导入、按人催缴、公告投票、退款、数据体检、自动备份，都有对应页面。
- **安全是默认项**：CSRF、登录限流、操作审计、TOTP 两步验证、凭证访问控制、升级包校验和恢复前备份全部内置。

---

## 适合谁

<table>
<tr>
<td align="center" width="33%">👩‍🏫<br><b>班主任 / 班委</b><br><sub>建轮次、催缴、公告投票、导出报表</sub></td>
<td align="center" width="33%">🎒<br><b>学生 / 家长</b><br><sub>免登录缴费、查我的班费、下载收据</sub></td>
<td align="center" width="33%">🧾<br><b>财务 / 审计</b><br><sub>统一账本、操作日志、数据体检、备份恢复</sub></td>
</tr>
</table>

> [!TIP]
> 第一次部署建议先完成「备份 → 安装 → Nginx 加固」三步，再导入真实花名册，避免测试数据混入总账。

<img src="assets/img/section-01-features.png" width="100%" alt="">

## 功能特性

| 模块 | 能力 |
|---|---|
| 💰 **收支与总账** | 收入/支出分类、子分类、来源、凭证多图、Excel 导入导出、金额变动审计、回收站 |
| 📋 **花名册与班费轮次** | 名单导入、免缴设置、按轮次记录每人应缴、批量撤销导入、欠费名单导出 |
| 💳 **在线缴费** | 易支付 / V免签、多通道、按支付方式自动选路、支付回调自动核销 |
| 🔗 **免登录缴费** | `?pay=<学生ID>` 深链、访客花名册、登录学生默认本人、支付成功回执 |
| 🧾 **学生个人中心** | 「我的班费」、逐轮明细、我的订单、电子收据、缴费状态查询 |
| 📣 **催缴与通知** | 按人文案/专属链接、全班汇总、微信群发、QQ/企业微信/飞书/钉钉 Webhook |
| 📢 **班级事务** | 班级公告发布/删除、班费投票创建/参与/关闭、每用户一票 |
| 🧑‍🤝‍🧑 **角色权限** | 班主任 / 管理员 / 班长 / 副班长 / 财务委员 / 同学，细粒度权限矩阵 |
| 🩺 **运维与安全** | 数据体检、学期归档、TOTP、登录审计、数据库 + uploads 备份/恢复、远程升级 |
| 🤖 **机器人集成** | 微信/QQ 插件 API、远端绑定、缴费链接、订单查询、通知 poll/ack、管理员指令 |

### 最新版本 v1.19.9

- 到账通知的「查看」改为签名账单页，直接查看本次缴费账单。
- 修复线下缴费未并入余额丢失的问题，未并入部分单独留痕。
- 修复线下缴费并入轮次后 `fee_payments.tx_id` 未回填，导致「已缴」重复计算的问题。
- 缴费提醒支持通过 WeChatBot 插件发到微信群，不再依赖 QQ 官方机器人的主动消息权限。
- 配置页的机器人接口归入「群机器人」分类，通知队列和 QQ 回调监测支持滚动查看。
- 新增「我的班费」「电子收据」「公告投票」「线下缴费 / 退款」等学生与班级事务能力。

完整变化见 [Releases](https://github.com/Momo8715/ClassFundManagementSystem/releases)。

---

## 系统结构

```mermaid
flowchart LR
    U["学生 / 班委 / 班主任"] --> SPA["index.php<br/>单页应用"]
    SPA --> API["api.php<br/>API 路由"]
    API --> CORE["src/*<br/>账本 · 缴费 · 报表 · 安全"]
    CORE --> DB[("MySQL")]
    CORE --> PAY["支付通道<br/>易支付 / V免签"]
    CORE --> BOT["机器人 / WeChatBot<br/>通知队列"]
```

---

<img src="assets/img/section-02-preview.png" width="100%" alt="">

## 界面预览

<p align="center">
<img src="assets/img/login-preview.jpg" width="820" alt="班级班费管理系统登录页">
<br>
<sub>登录页 · 同学可直接以访客身份进入，管理员可切换账号登录</sub>
</p>

---

<img src="assets/img/section-03-quick-start.png" width="100%" alt="">

## 快速开始

> 全程约 3 分钟，不需要 Composer，也不需要 Node.js。

### 环境要求

| 依赖 | 版本 | 说明 |
|---|---|---|
| PHP | **8.0+**，推荐 **8.2** | 需要 `pdo_mysql`、`json`、`mbstring`、`ZipArchive` |
| MySQL | **5.7+**，推荐 8.0 | 字符集使用 `utf8mb4` |
| Web 服务器 | Nginx / Apache | 宝塔面板可直接部署 |
| Node.js | 18+（可选） | 仅 QQ 官方机器人网关和前端构建需要 |

### 宝塔面板部署

1. **创建站点**：宝塔 → 网站 → 添加站点，PHP 选择 **8.2**，创建 MySQL 数据库。
2. **上传文件**：把 Release 的 `update.zip` 解压到站点根目录。
3. **访问域名**：跟随安装向导填写数据库信息，创建管理员账号。
4. **完成加固**：安装完成后删除 `install.php`，开启 SSL，并按下方配置 Nginx 保护规则。

### Nginx 安全规则（建议）

> [!IMPORTANT]
> `.htaccess` 只对 Apache 生效。使用宝塔/Nginx 时，请在 `server {}` 内加入下面的保护规则。

```nginx
# 禁止直接下载数据库配置、建表脚本和升级备份
location ~* (db_config\.json|config\.php|schema\.sql)$ { return 404; }
location ^~ /backup_ { return 404; }

# 凭证图片只允许通过登录态 API 读取
location ^~ /uploads/ { deny all; }
```

> 不配置这几条也能运行，但会暴露数据库配置文件或凭证原图，生产环境务必加上。

---

<img src="assets/img/section-04-workflow.png" width="100%" alt="">

## 核心流程

### 1. 班费轮次：唯一的收费口径

每一轮班费都是一条「班费收缴」账目，包含：

- 日期、说明、每人应缴、应收总额；
- 已缴名单 `payer_ids`、本轮免缴名单 `exempt_ids`；
- 与在线支付、线下缴费、电子收据共用同一套账本。

学生应缴 = 各轮每人应缴相加；已缴 = 轮次名单 + 未并入轮次的支付金额；待缴 = 应缴 − 已缴。
这套口径同时用于缴费页、催缴、机器人查询、报表和数据体检，避免多处各算一套。

### 2. 在线缴费：学生免登录也能用

- 学生打开 `https://你的域名/?pay=<学生ID>`，直接进入原应用缴费页。
- 未登录访客可以选择花名册中的学生；登录学生自动选中本人。
- 管理员可在「配置管理 → 支付通道」配置易支付或 V免签，支持多通道。
- 支付成功后自动核销并写入通知队列；学生可在「我的班费」查看收据和订单状态。

```mermaid
sequenceDiagram
    autonumber
    participant S as 学生
    participant W as 班费系统
    participant P as 支付通道
    S->>W: 打开 ?pay=ID
    W-->>S: 应用内缴费页
    S->>P: 选择支付方式并付款
    P-->>W: 异步回调 + 验签
    W->>W: 自动核销 / 并入轮次
    W-->>S: 我的班费 + 电子收据
```

### 3. 线下缴费与退款

在「缴费管理 → 线下缴费 / 退款」中登记现金、微信、支付宝等线下收款：

- 支持指定轮次或按待缴轮次自动并入；
- 缴费记录会回填 `tx_id`，不会被重复算进「已缴」；
- 退款写入负数流水并记录原因，数据体检会提示异常余额。

### 4. 催缴与班级事务

- **按人催缴**：复制专属文案和 `?pay=<ID>` 链接，直接发给学生或家长。
- **全班汇总**：生成未缴人数、合计金额和名单，可发到班级群。
- **微信群发**：配置 WeChatBot 插件后，网页把催缴/到账消息写入队列，插件轮询后发到目标群。
- **公告投票**：班委发布公告、创建班费投票；学生可查看公告、参与投票，每用户一票。

### 5. 数据安全与运维

- 操作日志只追加，不提供修改/删除接口；
- 数据体检覆盖轮次对账、支付核销、凭证、备份、账号和重复账目；
- 数据库 + `uploads/` 一键备份/恢复，恢复前自动再备份；
- 已归档学期只读，晚交的在线支付会标记快照过期，可重新结账；
- 支持 TOTP 两步验证、登录限流、异常登录检测和 IP 黑名单。

---

<img src="assets/img/section-05-roles-permissions.png" width="100%" alt="">

## 角色与权限

| 角色 | 典型能力 |
|---|---|
| **班主任 / 管理员** | 系统配置、用户管理、全部财务与审计、备份恢复、远程升级 |
| **班长 / 副班长** | 花名册、班费轮次、缴费管理、公告投票、催缴 |
| **财务委员** | 收支记账、缴费追踪、报表、数据体检 |
| **同学** | 查看本人班费、缴费、订单、收据、公告和投票 |

权限按角色取最高优先级，具体矩阵见 `config.php` 中的 `PERMISSIONS`。

---

<img src="assets/img/section-05b-security.png" width="100%" alt="">

## 安全设计

| 防护层 | 实现 |
|---|---|
| 🔐 CSRF | 会话随机 Token，所有写操作校验 |
| 👤 会话 | 登录后重新生成 Session ID，Cookie HttpOnly + SameSite |
| 🚦 限流 | 登录、公开缴费、机器人接口分别限速，文件锁原子计数 |
| 🧹 XSS | 前端统一转义，图片 URL 白名单，后端长度/类型校验 |
| 📜 审计 | 操作日志只追加；登录记录 IP / UA / 指纹 / 失败原因 |
| 🖼️ 凭证 | 上传校验 MIME、去 EXIF、记录 sha256；Nginx 禁止直连 uploads |
| 🚫 权限 | 多角色细粒度权限矩阵，取最高优先级 |
| 🔑 2FA | TOTP + 一次性备用码，支持管理员强制策略 |
| 💾 备份 | 数据库 + uploads 一键备份；恢复前自动再备份 |
| 📦 升级 | Releases 来源白名单 + sha256 + 下载/解压体积上限 |

> [!WARNING]
> 生产环境请启用 HTTPS、删除 `install.php`、给 `/uploads/` 加 Nginx 拒绝规则，并定期下载备份。不要把包含数据库密码的 `db_config.json` 放进公开仓库。

---
<img src="assets/img/section-06-integrations.png" width="100%" alt="">

## 机器人集成

### 微信 / QQ 插件 API

外部机器人可通过 `?bot_api=1` 对接：

- 远端绑定：`bind` / `whoami`，可选身份验证码；
- 学生查询：`my_fee` / `orders`；
- 缴费：`paylink` 返回 `?pay=<ID>`，`pay` 可创建订单；
- 管理员：`reminder_target`、`offline_pay`、`refund`、`ann_create`、`vote_create`、`set_bind_code`；
- 通知：支付成功、金额变动、微信群发写入 `bot_notifications`，插件用 `poll` / `ack` 消费。

> [!NOTE]
> Token 在「配置管理 → 群机器人 → 机器人插件接口」查看或轮换，支持 `token` 参数和 `X-Bot-Token` 请求头。Token 等同于管理员接口凭证，只交给可信插件。

完整端点、字段和示例见 [BOT_PLUGIN_API.md](BOT_PLUGIN_API.md)。

### WeChatBot 微信群发

1. 安装并启用 WeChatBot 的班费插件（v1.5.0+）。
2. 用管理员微信在目标群发送 `推送绑定`，插件会记住当前群并开启推送。
3. 在 WeChatBot 插件面板确认「启用微信群发」和目标（本地模式为 `local`，WCF 模式为群 room ID）。
4. 网页「推送催缴」或支付成功通知会进入队列，插件每 15 秒轮询发送。

### QQ 官方机器人

QQ 官方机器人支持被动回复：学生在群内 @机器人 发送「绑定 姓名」「我的班费」「缴费」等指令。
主动群发需要 QQ 开放平台的主动消息权限；没有权限时建议使用微信群发或企业微信/飞书/钉钉 Webhook。

---

## 项目结构

<details>
<summary>展开查看主要目录</summary>

```text
ClassFundManagementSystem/
├── index.php               # 单页应用入口
├── api.php                 # API 路由
├── config.php              # 配置、迁移、权限矩阵
├── install.php             # 安装向导（安装后可删除）
├── schema.sql              # 数据库结构
├── sw.js / manifest.json   # PWA
├── assets/
│   ├── css/style.css
│   ├── js/app.js           # 核心前端（由 src-js/app.js 构建）
│   ├── js/pay.js           # 缴费 / 催缴 / 群机器人配置
│   ├── js/myfee.js         # 我的班费 / 订单 / 收据
│   ├── js/community.js     # 公告 / 投票
│   └── img/                # 图标
├── src/
│   ├── auth.php            # 登录 / 访客 / 改密
│   ├── transactions.php    # 收支与仪表盘
│   ├── payments.php        # 花名册 / 缴费 / 线下缴费 / 退款
│   ├── pay_core.php        # 在线支付
│   ├── pay_reminder.php    # 催缴与群推送
│   ├── myfee.php           # 学生个人班费 / 收据
│   ├── community.php       # 公告 / 投票
│   ├── bot_api.php         # 机器人插件 API
│   ├── bot_notify.php      # 通知队列
│   ├── fee_ledger.php      # 统一费用账本
│   ├── health.php          # 数据体检
│   ├── backup.php          # 备份 / 恢复
│   ├── upgrade.php         # 远程升级
│   └── ...
├── tools/                  # 冒烟测试 / QQ 网关 / 2FA 应急
├── tests/                  # MySQL 集成测试
└── uploads/                # 凭证图片（自动创建）
```

</details>

---

## 开发与测试

> Node.js 只用于前端构建和测试，线上运行不依赖 Node。

```bash
php tools/smoke.php                 # 纯函数冒烟测试
node tools/check-js.js              # JS 语法检查
npm ci && npm run build:app         # 修改 src-js/app.js 后重新构建
bash tests/run.sh                   # MySQL 集成测试
```

- 不要直接编辑 `assets/js/app.js`，它是 `src-js/app.js` 经 esbuild 压缩的产物。
- CI 会检查 PHP 语法、重建后的 app.js 是否与提交一致，并运行 MySQL 集成测试。
- 发布由 `v*` tag 触发 GitHub Actions：自动更新 `version.json`、打包 `update.zip`、计算 sha256 并创建 Release。

---

## 常见问题

<details>
<summary><b>需要安装 Composer 或 Node.js 吗？</b></summary>

不需要。线上运行只需要 PHP + MySQL；Node.js 仅在 QQ 官方机器人网关和前端构建时使用。

</details>

<details>
<summary><b>学生缴费必须注册账号吗？</b></summary>

不需要。学生打开 `?pay=<学生ID>` 链接即可进入原应用缴费页；也可以先用访客身份进入后选择姓名。登录学生会自动选中本人。

</details>

<details>
<summary><b>微信群发和 QQ 机器人怎么选？</b></summary>

想让班委主动推送催缴/到账消息，优先用 **WeChatBot 微信群发**。QQ 官方机器人适合群内 @ 被动查询；主动群发需要 QQ 平台的主动消息权限。

</details>

<details>
<summary><b>升级会覆盖数据库或凭证图片吗？</b></summary>

不会。远程升级只覆盖程序文件，升级前自动备份；`db_config.json` 和 `uploads/` 会保留。仍建议升级前手动下载一次备份。

</details>

<details>
<summary><b>更新后页面还是旧的？</b></summary>

先 `Ctrl+F5`；如果使用 Cloudflare，清除 `/` 的 HTML 缓存。登录页可临时用 `https://你的域名/?v=45` 绕过旧缓存。

</details>

---

<img src="assets/img/section-07-docs-versions.png" width="100%" alt="">

## 文档

| 文档 | 内容 |
|---|---|
| [FEATURES.md](FEATURES.md) | 功能清单、完成状态与后续路线 |
| [BOT_PLUGIN_API.md](BOT_PLUGIN_API.md) | 机器人插件 API、通知事件、验收清单 |
| [UPGRADE.md](UPGRADE.md) | 远程升级原理、版本注意事项、发布流程 |
| [CACHE.md](CACHE.md) | 宝塔 + Cloudflare 缓存、双域名和 502/525 排错 |
| [Releases](https://github.com/Momo8715/ClassFundManagementSystem/releases) | 版本下载与完整更新日志 |

---

## 版本历史

| 版本 | 主要变化 |
|---|---|
| **v1.19.9** | 到账通知「查看」改为账单页；账单支持在线/线下缴费记录、轮次与当前待缴 |
| **v1.19.8** | 修复线下缴费未并入余额丢失；微信群发首次开启跳过历史队列 |
| **v1.19.7** | 修复线下缴费重复计入已缴；微信群发催缴；机器人接口归类和长列表滚动 |
| **v1.19.x** | 免登录应用内缴费、我的班费、电子收据、订单查询、公告投票、线下缴费/退款、机器人管理员指令、绑定验证码 |
| **v1.18.x** | 机器人插件 API、通知队列 poll/ack、支付成功与金额变动通知、缴费页自动选学生、每日自动催缴 |
| **v1.13.x** | 数据库 + uploads 备份、凭证自愈、数据体检、TOTP 策略、审计 Diff、归档行锁定 |
| **v1.12.x** | 真学期结转、数据体检、TOTP、导入批次、统一费用账本、支付模块拆分 |
| **v1.11.x** | 在线支付、催缴通知、QQ 机器人查询、配置管理、安全加固 |

更早版本见 [Releases](https://github.com/Momo8715/ClassFundManagementSystem/releases)。

---

## 贡献

欢迎提交 [Issue](https://github.com/Momo8715/ClassFundManagementSystem/issues) 和 Pull Request：

1. Fork 仓库；
2. 从 `main` 创建功能分支；
3. 修改后运行 `php tools/smoke.php`、`node tools/check-js.js` 和 `bash tests/run.sh`；
4. 提交 PR，说明动机、改动和验证方式。

## 许可证

个人开源项目，**保留所有权利**。使用或二次分发请保留原作者信息。

---

<div align="center">

📒 班级班费管理系统 · 让每一笔班费都清楚

⭐ 如果这个项目对你有帮助，欢迎点亮 Star。

</div>
