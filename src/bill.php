<?php
/**
 * 公开账单页的签名链接工具。
 * 订单号本身可被猜测，查看账单必须携带 HMAC token。
 */
function billSecret(): string {
    $s = (string)getMeta('bill_link_secret', '');
    if ($s === '') {
        $s = bin2hex(random_bytes(16));
        setMeta('bill_link_secret', $s);
    }
    return $s;
}

function billToken(string $orderNo): string {
    return substr(hash_hmac('sha256', $orderNo, billSecret()), 0, 24);
}

function billUrl(string $orderNo): string {
    $base = function_exists('payBaseUrl') ? payBaseUrl() : '';
    return rtrim($base, '/') . '/bill.php?order=' . rawurlencode($orderNo) . '&t=' . billToken($orderNo);
}

function billVerifyToken(string $orderNo, string $token): bool {
    return $orderNo !== '' && $token !== '' && hash_equals(billToken($orderNo), $token);
}
