# 🤖 机器人插件 API

> 适用版本：**v1.19.7+**
> 站点入口：`https://你的域名/?bot_api=1`
> 鉴权：`token` 参数或 `X-Bot-Token` 请求头

Token 在「配置管理 → 群机器人 → 机器人插件接口」查看或轮换。轮换后旧 Token 立即失效。

---

## 1. 通用约定

| 项目 | 说明 |
|---|---|
| 成功 | `{"ok":true,"data":{...}}` |
| 失败 | `{"ok":false,"error":"..."}`，HTTP 4xx/5xx |
| 请求方式 | GET 参数、表单、POST JSON 都支持；GET 优先 |
| 编码 | UTF-8 |
| 缓存 | 所有 API 响应 `Cache-Control: no-store` |
| 绑定存储 | `bot_bindings` 表 |
| 通知存储 | `bot_notifications` 表 |

---

## 2. 动作一览

### 查询

| action | 参数 | 说明 |
|---|---|---|
| `ping` | — | 探活，返回当前版本和 `api=bot_v1` |
| `roster` | — | 花名册姓名列表 |
| `status` | `name` | 某学生应缴/已缴/待缴及未缴轮次 |
| `unpaid` | `limit`（默认 100，最大 300） | 未缴名单，按待缴金额降序 |
| `summary` | — | 全班汇总：人数、应缴、已缴、待缴、未缴人数、轮次数 |
| `my_fee` | `user`, `channel` | 当前绑定学生的逐轮明细和专属缴费链接 |
| `orders` | `user`, `channel`, 可选 `name` | 学生本人订单；管理员可按姓名查 |
| `help` / `actions` | — | 返回可用动作和版本 |

### 绑定与缴费

| action | 参数 | 说明 |
|---|---|---|
| `bind` | `user`, `name`, `channel`（默认 wechat）, 可选 `code` | 绑定远端账号到花名册学生 |
| `whoami` | `user`, `channel` | 查询当前绑定 |
| `set_bind_code` | `name`, `code` | 设置该学生的绑定验证码；不设置则无需验证码 |
| `paylink` / `pay_link` / `link` | `user`, `channel` | 返回 `?pay=<学生ID>` 专属链接（含备用域名） |
| `pay` / `pay_create` | `user`, 可选 `round_id`, `channel_type`, `channel_id` | 为已绑定学生创建支付订单 |

### 管理员

以下动作由全局 Token 保护；任何持有 Token 的插件都能调用，请只把 Token 交给可信插件。

| action | 参数 | 说明 |
|---|---|---|
| `reminder_target` | `name` | 获取学生待缴金额、绑定账号和催缴文案 |
| `offline_pay` | `name`, `amount`, 可选 `round_id`, `method`, `note` | 登记线下缴费并并入轮次 |
| `refund` | `name`, `amount`, 可选 `reason` | 登记退款（负数流水） |
| `ann_list` | — | 最近 5 条有效公告 |
| `ann_create` | `title`, `content` | 发布班级公告 |
| `vote_list` | — | 最近 5 个投票及结果 |
| `vote_create` | `title`, `options`（\n、逗号或 \| 分隔） | 创建投票 |

### 通知队列

| action | 参数 | 说明 |
|---|---|---|
| `poll` / `notifications` | `after_id`, `limit`, `status` | 拉取通知，默认 `status=pending`，按 id 升序 |
| `ack` / `ack_notifications` | `ids`（逗号或 JSON）, `ack_status=sent\|failed`, 可选 `error` | 确认已处理，幂等 |
| `notify` | `title`, `content` | 插件写入一条通知，供 poll 消费 |

---

## 3. 示例

### 绑定

```bash
curl 'https://域名/?bot_api=1&action=bind&token=TOKEN&channel=wechat&user=wx_openid_123&name=张三'
curl 'https://域名/?bot_api=1&action=whoami&token=TOKEN&channel=wechat&user=wx_openid_123'
```

如果该学生设置了绑定验证码：

```bash
curl 'https://域名/?bot_api=1&action=bind&token=TOKEN&user=wx_openid_123&name=张三&code=1234'
```

### 查询与缴费

```bash
curl 'https://域名/?bot_api=1&action=my_fee&token=TOKEN&user=wx_openid_123&channel=wechat'
curl 'https://域名/?bot_api=1&action=paylink&token=TOKEN&user=wx_openid_123&channel=wechat'
```

### 通知轮询

```bash
curl 'https://域名/?bot_api=1&action=poll&token=TOKEN&after_id=0&limit=20'

# data.items[] = {id,event,title,content,payload,status,push_status,created_at,...}

curl 'https://域名/?bot_api=1&action=ack&token=TOKEN&ids=12,13&ack_status=sent'
```

---

## 4. 通知事件

| event | 触发 | 关键 payload |
|---|---|---|
| `payment_success` | 支付回调/手动核销/线下缴费 | order_no, student_id, student_name, amount, channel, bill_url, pay_url（查看入口指向账单页） |
| `amount_change` | 新增/修改/删除收支 | action, tx_id, type, before_amount, after_amount, description, actor |
| `wechat_broadcast` | 网页催缴 / 每日催缴 / 自定义群消息 | 完整群发文案 |
| `plugin_notify` | 插件 `notify` | source |
| `refund` | 管理员登记退款 | order_no, student_id, amount, reason |

- `status`：插件处理状态（pending/sent/failed）。
- `push_status`：站点是否已代推群（pending/sent/failed）。
- 插件发送成功后应调用 `ack`，避免重复发送。
- 微信插件轮询到 `wechat_broadcast` 后，发送到已绑定的微信群目标。

---

## 5. 缴费页深链

以下形式都会打开原应用缴费页并自动选中学生：

```text
https://你的域名/?pay=<student_id>
https://你的域名/?student=<student_id>
https://你的域名/?pay=<student_id>#page-pay
```

- 未登录访客可选择花名册学生；登录学生默认选中本人。
- 机器人 `paylink` 默认返回主域名；如果配置了备用域名，会同时返回 `backup_url`。

---

## 6. 验收清单

- [x] 新库自动迁移 `bot_bindings` / `bot_notifications`
- [x] `bind/whoami` 持久化到 DB，未知姓名 404，错误 Token 401
- [x] 绑定验证码使用 `hash_equals` 校验
- [x] `paylink` 返回 `?pay=<id>`
- [x] `my_fee` / `orders` 可查询本人数据
- [x] 管理员可按姓名登记线下缴费/退款、发布公告/投票
- [x] 支付成功各只写 1 条 `payment_success`
- [x] 金额变动写 `amount_change`，重复保存不重复入队
- [x] `poll/ack` 游标、幂等、状态正确
- [x] `wechat_broadcast` 可被 WeChatBot 插件消费
- [x] 全量 PHP/JS lint、MySQL 集成测试与发布 CI 通过

---

## 7. 对接提示

- 插件应保存 `after_id` 游标，避免每次从 0 拉取。
- 发送失败不要 ack；下一轮会重试。
- 群发目标由插件侧配置：本地微信模式为 `local`，WCF 模式为群 room ID；推荐在目标群发送「推送绑定」自动记录。
- QQ 官方机器人主动消息需要平台权限；没有权限时使用被动回复或微信群发。
