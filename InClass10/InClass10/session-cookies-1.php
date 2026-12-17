<?php
// Cookie processing for last visit and number of visits.
$today = date('l, F j, Y');
$timestamp = date('g:i A');
$lasttime = $_COOKIE['LAST_VISIT'] ?? '';
$visitcount = (int) ($_COOKIE['VISIT_NUMBER'] ?? 0);
$LAST_VISIT = $today . ' at ' . $timestamp;
setcookie('LAST_VISIT', $LAST_VISIT, time() + 3600 * 24 * 14);
setcookie('VISIT_NUMBER', 1 + $visitcount, time() + 3600 * 24 * 14);
// Step 11: Random number cookie, valid for 30 days, available site-wide.
setcookie('random_number', rand(1, 100), time() + (86400 * 30), '/');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>Some Web Information About You</title>
</head>
<body>
<h1>Examples of Cookies and Session Variables</h1>
<h2>History Information</h2>
<?php
if ($lasttime === '' && $visitcount === 0) {
    print('There is no record when you last visited this page previously');
} else {
    if ($visitcount === 1) {
        print('You have visited this Web page once previously,<br>');
    } else {
        print('You have visited this Web page ' . $visitcount . ' times.<br>');
    }
    print('and the last visit was on ' . htmlspecialchars($lasttime, ENT_QUOTES, 'UTF-8'));
}
?>
<h2>Log In Examples</h2>
<p>Example for logging in (with password "Test")</p>
<ul>
<li>Log in option:
<form method="post" action="session-cookies-2.php">
<i>Password: </i><input type="password" name="password">
<input type="submit" value="Log in">
</form></li>
<li><a href="session-cookies-3.php">Try this link</a></li>
</ul>
</body>
</html>
