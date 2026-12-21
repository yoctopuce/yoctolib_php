<HTML>
<HEAD>
    <TITLE>Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');

// Use explicit error handling rather than exceptions
YAPI::DisableExceptions();

// Access local USB devices through VirtualHub, which must be running on this machine.
// If a password is set in VirtualHub, use "username:password@127.0.0.1" instead.
if (YAPI::RegisterHub('http://127.0.0.1:4444/', $errmsg) != YAPI::SUCCESS) {
    die("Cannot contact VirtualHub on 127.0.0.1");
}

$sensor = YSensor::FirstSensor();
if (is_null($sensor)) {
    die("No sensor connected (check USB cable and firmware version)");
}
while (!is_null($sensor)) {
    print($sensor->get_friendlyName() . ': ' . $sensor->get_currentValue() . ' ' . $sensor->get_unit() . "<br>\n");
    $sensor = $sensor->nextSensor();
}

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',1000);");
print("</script>\n");
?>
</BODY>
</HTML>
