<HTML>
<HEAD>
    <TITLE>Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');
include('../../php8/yocto_temperature.php');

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
    $temp = YTemperature::FindTemperature("$serial.temperature1");
    if (!$temp->isOnline()) {
        die("Module not connected (check serial and USB cable)");
    }
} else {
    // or use any connected module suitable for the demo
    $temp = YTemperature::FirstTemperature();
    if (is_null($temp)) {
        die("No module connected (check USB cable)");
    } else {
        $serial = $temp->module()->get_serialnumber();
    }
}
print("Module to use: <input name='serial' value='$serial'><br>");

$temp1 = YTemperature::FindTemperature("$serial.temperature1");
Printf("Ambiant temperature  : %.1f &deg;C<br>", $temp1->get_currentValue());

$temp2 = YTemperature::FindTemperature("$serial.temperature2");
Printf("Infrared temperature : %.1f &deg;C<br>", $temp2->get_currentValue());
YAPI::FreeAPI();

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',1000);");
print("</script>\n");
?>
</BODY>
</HTML>
