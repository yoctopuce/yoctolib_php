<HTML>
<HEAD>
    <TITLE>Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');
include('../../php8/yocto_genericSensor.php');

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
    $sensor = YGenericSensor::FindGenericSensor("$serial.genericSensor1");
    if (!$sensor->isOnline()) {
        die("Module not connected (check serial and USB cable)");
    }
} else {
    // or use any connected module suitable for the demo
    $sensor = YGenericSensor::FirstGenericSensor();
    if (is_null($sensor)) {
        die("No module connected (check USB cable)");
    } else {
        $serial = $sensor->module()->get_serialnumber();
    }
}
print("Module to use: <input name='serial' value='$serial'><br>");

$sensor1 = YGenericSensor::FindGenericSensor("$serial.genericSensor1");
Printf("GenericSensor channel 1: %.1f %s<br>", $sensor1->get_currentValue(), $sensor1->get_unit());

$sensor2 = YGenericSensor::FindGenericSensor("$serial.genericSensor2");
Printf("GenericSensor channel 2: %.1f %s<br>", $sensor2->get_currentValue(), $sensor2->get_unit());
YAPI::FreeAPI();

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',1000);");
print("</script>\n");
?>
</BODY>
</HTML>
