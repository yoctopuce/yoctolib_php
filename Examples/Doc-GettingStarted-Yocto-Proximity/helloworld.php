<HTML>
<HEAD>
    <TITLE>Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');
include('../../php8/yocto_proximity.php');
include('../../php8/yocto_lightsensor.php');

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
    $p = YProximity::FindProximity("$serial.proximity");
    if (!$p->isOnline()) {
        die("Module not connected (check serial and USB cable)");
    }
} else {
    // or use any connected module suitable for the demo
    $p = YProximity::FirstProximity();
    if (is_null($p)) {
        die("No module connected (check USB cable)");
    } else {
        $serial = $p->module()->get_serialnumber();
    }
}

$al = YLightSensor::FindLightSensor("$serial.lightSensor1");
$ir = YLightSensor::FindLightSensor("$serial.lightSensor2");

print("Module to use: <input name='serial' value='$serial'><br>");
print("Proximity:  {$p->get_currentValue()} <br>");
print("Ambient:    {$al->get_currentValue()} <br>");
print("IR:         {$ir->get_currentValue()} <br>");

YAPI::FreeAPI();

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',1000);");
print("</script>\n");
?>
</BODY>
</HTML>
