<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/pay_core.php';
require_once __DIR__ . '/src/fee_ledger.php';
require_once __DIR__ . '/src/bill.php';

$orderNo = trim((string)($_GET['order'] ?? ''));
$token = trim((string)($_GET['t'] ?? ''));
if (preg_match('/-R$/', $orderNo)) $orderNo = substr($orderNo, 0, -2);
if (!preg_match('/^[A-Za-z0-9_-]{6,40}$/', $orderNo) || !billVerifyToken($orderNo, $token)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo '账单不存在或链接已失效';
    exit;
}
$restNo = $orderNo . '-R';
$stmt = db()->prepare("SELECT id, order_no, student_id, student_name, round_id, amount, channel, trade_no, tx_id, paid_at, created_at
    FROM fee_payments WHERE order_no=:o OR order_no=:r ORDER BY id");
$stmt->execute([':o' => $orderNo, ':r' => $restNo]);
$rows = $stmt->fetchAll();
if (!$rows) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo '账单不存在';
    exit;
}
$sid = (int)$rows[0]['student_id'];
$name = (string)($rows[0]['student_name'] ?? '');
$total = 0.0;
foreach ($rows as $r) $total += (float)$r['amount'];
$status = feeStudentStatus($sid);
$round = null;
foreach ($rows as $r) {
    if (!empty($r['tx_id'])) {
        $q = db()->prepare("SELECT id, date, description, per_person FROM transactions WHERE id=:id AND deleted_at IS NULL");
        $q->execute([':id' => (int)$r['tx_id']]);
        $round = $q->fetch() ?: null;
        if ($round) break;
    }
}

function billChannelLabel(string $raw): string {
    $raw = trim($raw);
    $low = strtolower($raw);
    if (strpos($low, 'offline:') === 0) {
        $m = trim(substr($raw, 8));
        if ($m === '' || strtolower($m) === 'cash') return '线下 · 现金';
        return '线下 · ' . $m;
    }
    $map = ['wxpay' => '微信支付', 'wechat' => '微信', 'wx' => '微信', 'alipay' => '支付宝', 'qqpay' => 'QQ 钱包'];
    return $map[$low] ?? ($raw !== '' ? $raw : '-');
}
$site = trim((string)(getPayConfig()['sitename'] ?? '')) ?: SITE_NAME;
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
?><!doctype html>
<html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>班费账单 · <?php echo htmlspecialchars($orderNo, ENT_QUOTES, 'UTF-8'); ?></title>
<style>
body{font:14px/1.7 system-ui,"Microsoft YaHei",sans-serif;max-width:760px;margin:32px auto;padding:0 18px;color:#1f2937;background:#f8fafc}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:26px 30px;box-shadow:0 8px 30px rgba(15,23,42,.06)}
h1{font-size:22px;margin:0 0 4px;text-align:center;color:#0f172a}.sub{text-align:center;color:#64748b;font-size:12px;margin-bottom:22px}
.row{display:flex;justify-content:space-between;gap:16px;padding:10px 0;border-bottom:1px dashed #e5e7eb}.row b{color:#0f172a}.muted{color:#64748b}
.amount{font-size:30px;font-weight:800;color:#059669;margin:18px 0 6px}.badge{display:inline-block;background:#dcfce7;color:#166534;border-radius:999px;padding:2px 9px;font-size:12px;margin-left:6px}
table{width:100%;border-collapse:collapse;margin:18px 0}th,td{border-bottom:1px solid #e5e7eb;padding:9px 6px;text-align:left}th{color:#64748b;font-weight:500;font-size:12px}
.note{font-size:12px;color:#64748b;margin-top:16px;line-height:1.8}.actions{text-align:center;margin-top:18px}
button,a.btn{border:0;border-radius:10px;padding:10px 18px;background:#4f46e5;color:#fff;cursor:pointer;text-decoration:none;font-size:13px}
@media print{body{background:#fff;margin:0}.card{box-shadow:none;border:0}.actions{display:none}}
</style></head><body>
<div class="card">
<h1>班费缴费账单</h1>
<div class="sub"><?php echo htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars(date('Y-m-d H:i'), ENT_QUOTES, 'UTF-8'); ?></div>
<div class="row"><span class="muted">学生</span><b><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></b></div>
<div class="row"><span class="muted">订单号</span><span style="font-size:12px"><?php echo htmlspecialchars($orderNo, ENT_QUOTES, 'UTF-8'); ?></span></div>
<div class="row"><span class="muted">状态</span><span><b>已到账</b><span class="badge">已核销</span></span></div>
<?php if ($round): ?>
<div class="row"><span class="muted">班费轮次</span><span><?php echo htmlspecialchars((string)$round['date'] . ' · ' . (string)$round['description'], ENT_QUOTES, 'UTF-8'); ?></span></div>
<?php else: ?>
<div class="row"><span class="muted">班费轮次</span><span>未并入轮次（余额）</span></div>
<?php endif; ?>
<div class="amount">已缴 ¥<?php echo number_format($total, 2, '.', ''); ?></div>
<table><thead><tr><th>缴费记录</th><th>金额</th><th>方式</th><th>时间</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td style="font-size:12px"><?php echo htmlspecialchars((string)$r['order_no'], ENT_QUOTES, 'UTF-8'); ?></td><td>¥<?php echo number_format((float)$r['amount'], 2, '.', ''); ?></td><td><?php echo htmlspecialchars(billChannelLabel((string)($r['channel'] ?? '')), ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars((string)($r['paid_at'] ?: $r['created_at']), ENT_QUOTES, 'UTF-8'); ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<div class="row"><span class="muted">当前累计应缴</span><span>¥<?php echo number_format((float)$status['due'], 2, '.', ''); ?></span></div>
<div class="row"><span class="muted">当前累计已缴</span><span>¥<?php echo number_format((float)$status['paid'], 2, '.', ''); ?></span></div>
<div class="row"><span class="muted">当前待缴</span><b>¥<?php echo number_format((float)$status['outstanding'], 2, '.', ''); ?></b></div>
<p class="note">本账单由班费系统生成，仅用于本次缴费核对；链接含签名，不公开索引。</p>
<div class="actions"><button onclick="window.print()">打印 / 保存 PDF</button></div>
</div>
</body></html>
