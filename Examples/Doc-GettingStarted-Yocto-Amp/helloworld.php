<HTML>
<HEAD>
    <TITLE>Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');
include('../../php8/yocto_current.php');

// Use explicit error handling rather than exceptions
YAPI::DisableExceptions();

// Access local USB devices through VirtualHub, which must be running on this machine.
// If a password is set in VirtualHub, use "username:password@127.0.0.1" instead.
if (YAPI::RegisterHub('http://127.0.0.1:4444/', $errmsg) != YAPI::SUCCESS) {
    die("Cannot contact VirtualHub on 127.0.0.1");
}

@$serial = $_GET['serial'];
if ($serial != '') {
    // Check if a specified module is available online
    $sensor = YCurrent::FindCurrent("$serial.current1");
    if (!$sensor->isOnline()) {
        die("Module not connected (check serial and USB cable)");
    }
} else {
    // or use any connected module suitable for the demo
    $sensor = YCurrent::FirstCurrent();
    if (is_null($sensor)) {
        die("No module connected (check USB cable)");
    } else {
        $serial = $sensor->module()->get_serialnumber();
    }
}
print("Module to use: <input name='serial' value='$serial'><br>");

if ($sensor->isOnline()) {
    $sensorDC = YCurrent::FindCurrent($serial . ".current1");
    $sensorAC = YCurrent::FindCurrent($serial . ".current2");
    $DC = $sensorDC->get_currentValue();
    $AC = $sensorAC->get_currentValue();
    print("Current, DC : $DC mA    AC : $AC mA  <br>");
}
YAPI::FreeAPI();

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',1000);");
print("</script>\n");
?>
</BODY>
</HTML>
