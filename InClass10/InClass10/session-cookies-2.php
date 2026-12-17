<?php
session_start();
$processingOK = 'not yet';
$firstLogin = 'no';
if (isset($_SESSION['authorized']) && $_SESSION['authorized'] === 'ok') {
    $processingOK = 'ok';
} else {
    $password = trim($_POST['password'] ?? '');
    if ($password === 'Test') {
        session_regenerate_id(true);
        $processingOK = 'ok';
        $_SESSION['authorized'] = 'ok';
        $firstLogin = 'yes';
    }
}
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
<h1>Examples of Cookies and Session Variables, Part 2</h1>
<?php if ($processingOK !== 'ok'): ?>
<p>Authorization Failure!</p><p>Please log in before accessing this page.</p>
<?php else: ?>
<h2>Authorization Succeeded</h2>
<?php if ($firstLogin === 'yes'): ?>
<p>Your password was correct and you are now logged in.</p>
<?php else: ?>
<p>Welcome back &mdash; You had logged in previously.</p>
<?php endif; ?>
<p>Processing can continue.</p>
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
