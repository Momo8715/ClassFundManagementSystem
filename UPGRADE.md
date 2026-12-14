# 远程升级发布教程

## 原理

系统内置了远程升级功能，所有部署了「班级班费管理系统」的站点，管理员在后台点"检查更新"→"立即升级"，即可自动从你的 GitHub 仓库下载最新版本并覆盖安装（升级前会自动备份全站文件）。

**升级包来源受白名单限制（仅允许本仓库 Releases 资产），并通过 `version.json` 中的 `sha256` 校验完整性；即使 version.json 被劫持改为第三方地址，也会被拒绝。**

---

## v1.19.9 升级注意

1. **到账通知查看入口**：新产生的 `payment_success` 通知会附带 `bill.php?order=...&t=...` 签名账单链接，点击查看的是本次缴费账单，不再进入缴费页。
2. **账单内容**：显示学生、订单号、金额、缴费方式、缴费时间、并入轮次，以及当前累计应缴/已缴/待缴；链接带 HMAC 签名且不公开索引。
3. **财务修复**：线下缴费未能并入轮次的余额会单独保留；退款原因长度截断，避免写入 `trade_no` 失败。
4. **WeChatBot 插件**：需要 v1.5.1+，首次开启推送会跳过历史通知，不会补发旧队列。
5. **无需数据库迁移**；已发送的旧微信消息不会自动改写，之后的新通知使用账单链接。

---

## v1.19.8 升级注意

1. **线下缴费余额拆分**：已并入轮次的部分和未能并入的余额会分成两条 `fee_payments` 记录；未并入余额保持 `tx_id=NULL`，不会再被静默丢弃。
2. **微信群发游标**：插件首次开启推送会把游标推进到当前最新通知，避免把积压的历史到账/金额变动一次性补发到群里。
3. **退款备注**：退款原因写入 `trade_no` 时截断到 60 字符，避免 MySQL 严格模式报长度错误。
4. **无需数据库迁移**；升级后重载 WeChatBot 插件（v1.5.1+）。

---

## v1.19.7 升级注意

1. **无需数据库迁移**：本次主要新增学生端页面、班级公告/投票、线下缴费/退款和微信群发队列，沿用现有表结构。
2. **新增文件**：`src/myfee.php`、`src/community.php`、`assets/js/myfee.js`、`assets/js/community.js`；升级包会自动覆盖。
3. **学生免登录缴费**：`https://你的域名/?pay=<学生ID>` 直接进入原应用缴费页；独立 `pay.php` 仅做 302 跳转，不再提供单独页面。
4. **微信群发**：配置管理 → 📣 群机器人 → 类型选择「微信群发（通过 WeChatBot 插件）」；插件 v1.5.0+ 在目标群发送「推送绑定」后即可接收催缴/到账队列。
5. **QQ 官方机器人**：主动群发需要 QQ 开放平台的主动消息权限；没有权限时使用群内 @ 被动回复、微信群发或企业微信/飞书/钉钉 Webhook。
6. **线下缴费去重**：v1.19.7 起线下缴费并入轮次后会回填 `fee_payments.tx_id`。如果旧版本已经产生「已缴超过应缴」，请到数据体检核对；必要时把对应线下缴费的 `tx_id` 指向并入的轮次。
7. **前端缓存**：`app.js?v=45`、`pay.js?v=29`、Service Worker v51。升级后 Ctrl+F5；若使用 Cloudflare，建议清一次 HTML 缓存，避免继续加载旧 `app.js`。
8. **登录页缓存**：如果仍卡在登录页，先访问 `https://你的域名/?v=45` 加载新前端，再登录；随后在 Cloudflare 清除 `/` 的缓存。

---

## v1.18.1 升级注意

1. **无需数据库迁移**：本次只更新 QQ 机器人指令、自动催缴和配置页交互。
2. **新增「缴费」指令**：绑定学生后发送「缴费」「交费」「我要缴费」会直接回复本人 `?pay=<id>#page-pay` 链接。
3. **每日自动催缴**：配置管理 → 📣 群机器人 → 勾选「每日自动催缴」；确保 `cron.php?task=all` 每天执行（或单独 `task=remind`）。当天首次发送后写 `reminder_auto_last`，不会重复。
4. **指令开关**：勾选/取消后自动保存，不再依赖底部按钮；保存成功会提示「已自动保存」。如仍不生效，请强制刷新/清 CF 缓存，并查看浏览器控制台错误。
5. **前端缓存**：`pay.js?v=25`、Service Worker v44；升级后 Ctrl+F5。

---

## v1.18 升级注意（先读）

1. **自动迁移**：新增 `bot_bindings`、`bot_notifications`；`SCHEMA_VERSION` 升至 1.21，升级后首次访问自动完成。
2. **机器人绑定迁移**：旧的 `bot_bindings.json` 会在插件首次 `whoami/bind` 时自动导入 `bot_bindings` 表；原文件可保留，建议迁移验证后删除（已加入 .gitignore）。
3. **Token**：后台「配置管理 → 📣 群机器人 → 机器人插件接口」可查看/轮换；轮换后旧 token 立即失效。
4. **插件接口**：`?bot_api=1` 新增 `bind/whoami/paylink/pay/poll/ack/notify`；完整字段与验收清单见 `BOT_PLUGIN_API.md`。
5. **群推送**：支付成功/金额变动会写通知队列；若「群机器人」已配置 QQ/企业微信/飞书/钉钉/自定义 Webhook，站点会在请求结束时直接代推（`push_status=sent`），插件可跳过这些条目。
6. **通知清理**：`cron.php?task=all` 现包含 `bot` 任务（代推 + 清理 30 天前已处理通知），建议保持每日执行。
7. **缴费页**：`?pay=`、`?student=`、`#page-pay` 均可自动选学生；登录学生打开缴费页默认本人。
8. **前端缓存**：Service Worker 升至 v43（新增 `bot-notify.js`），升级后 Ctrl+F5 或清一次 CF 缓存。

---

## v1.13 升级注意（先读）

1. **自动迁移**：新增 `tx_images.sha256 / byte_size / px_width / px_height / web / web_mime`、`health_ack`、`backup_runs`；`SCHEMA_VERSION` 升至 1.20。升级后首次访问自动完成。
2. **先做一次备份**：登录 → 配置管理 → 💾 数据备份 → 立即备份。备份包含数据库全部表 + `uploads/`，恢复前会自动再备份。
3. **配置定时任务**：把页面上复制的 `cron.php?token=...&task=all` 加到宝塔「计划任务 → Shell 脚本」，建议每天一次；会执行备份、清理孤儿凭证、数据体检（有 error 时按群机器人配置推送）。
4. **图片访问收紧**：代码已支持 `api.php?action=tx_image&path=...` 读取旧直连图片；建议在 nginx 站点配置加入 `location ^~ /uploads/ { deny all; }`，避免凭证原图绕过登录直连。Apache 下 `uploads/.htaccess` 已默认拒绝直接访问。
5. **2FA 策略（可选）**：配置管理 → 🛡️ 安全策略 可要求管理员/班主任启用 2FA；宽限期到期后未启用的账号只能访问账号安全/改密/退出。被锁死时可用服务器命令 `php tools/reset_2fa.php --disable-policy`（或 `--user=账号` 清除 2FA）恢复。
6. **恢复风险**：备份恢复会覆盖数据库与同名 `uploads` 文件，需输入 `RESTORE` 确认；恢复前自动备份文件名会在结果中返回。
7. **前端缓存**：`app.js` 已由 `src-js/app.js` 经 esbuild 构建（v44），Service Worker 缓存升至 v41；升级后 Ctrl+F5 或清一次 CF 缓存。

---

## v1.12 升级注意（先读）

1. **自动迁移**：升级后首次访问会自动补列/建表（`users.totp_*` / `must_change_password` / `roster_id`、`transactions.semester_id` / `import_batch`、`semesters` 归档快照列、`import_batches` 表），并回填学期归属与用户绑定；已有归档学期会补一次结账快照。
2. **强刷新一次**：登录页 HTML 可能被 Cloudflare 缓存（约 2 小时）。升级后请 **Ctrl+F5** 或清一次 CF 缓存，确保加载新的 `login-2fa.js` / `account.js` 等前端文件。
3. **两步验证兼容**：老客户端（未加载新脚本）登录已开启 2FA 的账号时，会收到「请刷新页面后重试」的明确提示，不会建立不完整会话；刷新后即可正常走验证码流程。
4. **归档冻结**：v1.12 起已归档学期只读。如果升级后需要修改历史学期数据，先在「学期报表 → 学期管理 → 取消归档」。
5. **回滚**：升级前的全站文件备份仍在 `backup_日期/`；数据库结构变更只增不删，回滚代码后旧版可继续使用（新增列/表会被忽略）。

---

## 发布新版本流程

### 第一步：修改代码

在你的本地项目中完成代码修改，测试无误。

### 第二步：打包 ZIP

将项目文件打包为 `update.zip`：

- **不要包含** `uploads/`、`backup_*`、`.reasonix/` 目录
- **包含** `install.php`（新用户下载后需要安装向导；已安装站点因 `db_config.json` 存在会自动跳过安装流程，不受影响）
- 只需包含 `.php`、`.js`、`.css`、`.sql`、`.htaccess` 等核心文件

打包命令（在项目根目录执行）：

```bash
zip -r update.zip . -x "uploads/*" "backup_*/*" ".reasonix/*" ".git/*" "*.zip" \
  -x ".github/*" ".env*" "deploy.sh" "deploy.bat" "*.md" "_emoji_test.txt"
# 计算 sha256（写入 version.json，供客户端完整性校验）
sha256sum update.zip
```

> 💡 **推荐：使用 GitHub Actions 自动打包发布**
>
> 仓库已内置自动化工作流（`.github/workflows/release.yml`），推送 `v*` 格式的 tag 后会自动完成：更新 `version.json` → 打包 `update.zip` → 创建 Release → 上传附件 → 同步 `version.json` 回 main。**无需手动打包和上传**，只需执行：
>
> ```bash
> git add -A && git commit -m "v1.0.1" && git push
> git tag v1.0.1 && git push origin v1.0.1
> ```
>
> 升级地址仍指向 `releases/latest/download/update.zip`，自动发布后即可直接使用。

### 第三步：在 GitHub 创建 Release

1. 打开 https://github.com/Momo8715/ClassFundManagementSystem/releases
2. 点击 **Draft a new release**
3. 填写版本号，例如 `v1.0.1`（Tag 会自动创建）
4. 填写更新说明
5. 点击 **Attach binaries** 上传 `update.zip`
6. 点击 **Publish release**

### 第四步：更新 version.json

修改仓库根目录的 `version.json`，填写新的版本号、更新说明：

```json
{
    "version": "1.0.1",
    "notes": "修复xxx问题，新增xxx功能",
    "url": "https://github.com/Momo8715/ClassFundManagementSystem/releases/latest/download/update.zip"
}
```

然后提交到 GitHub：

```bash
git add version.json
git commit -m "发布 v1.0.1"
git push
```

### 第五步：通知用户

告诉部署了系统的管理员，在后台「安全分析」页面点击 **🔍 检查更新** → **🚀 立即升级** 即可。

---

## ⚠️ 重要：文件权限要求（避免升级写入失败）

系统升级时需要通过 PHP 进程（通常是 `www` 或 `www-data` 用户）**覆盖写入站点文件**。
如果站点文件属主不是 PHP 运行用户（例如用 root 上传/解压了文件），升级会报「N 个文件写入失败」。

**部署时必须确保：**

```bash
# 宝塔面板环境（PHP 运行用户通常是 www）
chown -R www:www /www/wwwroot/你的站点目录
chmod -R 755 /www/wwwroot/你的站点目录

# 或 Debian/Ubuntu 环境（PHP 运行用户是 www-data）
chown -R www-data:www-data /var/www/你的站点目录
chmod -R 755 /var/www/你的站点目录
```

> 💡 自 v1.7.1 起，升级程序已内置**健壮写入**：即使个别文件属主异常，也会自动尝试修复后写入；
> 并在站点目录整体不可写时，于升级前给出明确的修复命令提示（而不是升级到一半才报错）。

---

## 升级过程（用户视角）

1. 管理员登录后台 → 安全分析页面
2. 点击「🔍 检查更新」
3. 如果发现新版本，显示版本号和更新说明
4. 点击「🚀 立即升级」
5. 系统自动完成：
   - 下载 ZIP 包
   - 备份当前所有文件到 `backup_20250101_120000/`
   - 解压覆盖新文件
   - 提示升级完成

---

## 回滚

如果升级出现问题，将 `backup_日期时间/` 目录下的文件覆盖回项目根目录即可。

---

## 注意事项

- 各站点的数据库配置（`db_config.json`）不受升级影响
- `uploads/` 目录下的凭证图片不会被覆盖
- 升级前自动备份，出问题可随时回滚
- 版本信息地址硬编码为 `https://raw.githubusercontent.com/Momo8715/ClassFundManagementSystem/main/version.json`（国内自动走 ghfast.top 代理，失败回退直连）
- 升级包地址必须落在本仓库 Releases 白名单内；`version.json` 中的 `sha256` 会与下载内容比对，校验失败立即中止
- 下载与解压均有体积上限，防止内存耗尽 / zip 炸弹
