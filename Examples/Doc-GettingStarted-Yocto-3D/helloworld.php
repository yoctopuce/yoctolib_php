<HTML>
<HEAD>
    <TITLE> Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');
include('../../php8/yocto_tilt.php');
include('../../php8/yocto_compass.php');
include('../../php8/yocto_gyro.php');
include('../../php8/yocto_accelerometer.php');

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
    $anytilt = YTilt::FindTilt("$serial.tilt1");
    if (!$anytilt->isOnline()) {
        die("Module not connected (check serial and USB cable)");
    }
} else {
    // or use any connected module suitable for the demo
    $anytilt = YTilt::FirstTilt();
    if (is_null($anytilt)) {
        die("No module connected (check USB cable)");
    } else {
        $serial = $anytilt->module()->get_serialnumber();
    }
}
print("Module to use: <input name='serial' value='$serial'><br>");

// Get all sensor on the device matching the serial
$tilt1 = YTilt::FindTilt("$serial.tilt1");
$tilt2 = YTilt::FindTilt("$serial.tilt2");
$compass = YCompass::FindCompass("$serial.compass");
$gyro = YGyro::FindGyro("$serial.gyro");
$accelerometer = yFindAccelerometer("$serial.accelerometer");

$tilt1value = $tilt1->get_currentValue();
$tilt2value = $tilt2->get_currentValue();
$compassvalue = $compass->get_currentValue();
$gyrovalue = $gyro->get_currentValue();
$accelerometervalue = $accelerometer->get_currentValue();

print("tilt1: $tilt1value &deg;<br>");
print("tilt2: $tilt2value &deg;<br>");
print("compass: $compassvalue &deg;<br>");
print("gyro: $gyrovalue &deg;/s<br>");
print("Accelerometer: $accelerometervalue  g<br>");
YAPI::FreeAPI();

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',500);");
print("</script>\n");
?>
</BODY>
</HTML>
