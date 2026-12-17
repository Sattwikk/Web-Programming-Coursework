<?php
session_start();
$processingOK = (isset($_SESSION['authorized']) && $_SESSION['authorized'] === 'ok') ? 'ok' : 'not yet';
$today = date('l, F j, Y');
$timestamp = date('g:i A');
$lasttime = $_COOKIE['LAST_VISIT'] ?? '';
$visitcount = (int) ($_COOKIE['VISIT_NUMBER'] ?? 0);
$LAST_VISIT = $today . ' at ' . $timestamp;
setcookie('LAST_VISIT', $LAST_VISIT, time() + 3600 * 24 * 14);
setcookie('VISIT_NUMBER', 1 + $visitcount, time() + 3600 * 24 * 14);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html><head><meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1"><title>Some Web Information About You</title></head>
<body>
<h1>Examples of Cookies and Session Variables, Part 3</h1>
<?php if ($processingOK !== 'ok'): ?>
<p>Authorization Failure!</p><p>Please log in before accessing this page.</p>
<?php else: ?>
<h2>Authorization Succeeded</h2>
<p>You have logged in previously, so processing can continue on this page.</p>
<h2>History Information</h2>
<?php
if ($lasttime === '' && $visitcount === 0) {
    print('There is no record when you last visited this page previously');
} else {
    print($visitcount === 1 ? 'You have visited this Web page once previously,<br>' : 'You have visited this Web page ' . $visitcount . ' times.<br>');
    print('and that visit was on ' . htmlspecialchars($lasttime, ENT_QUOTES, 'UTF-8'));
}
?>
<?php endif; ?>
</body></html>
