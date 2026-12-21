<HTML>
<HEAD>
    <TITLE> Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');
include('../../php8/yocto_humidity.php');
include('../../php8/yocto_pressure.php');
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
    $press = YPressure::FindPressure("$serial.pressure");
    if (!$press->isOnline()) {
        die("Module not connected (check serial and USB cable)");
    }
} else {
    // or use any connected module suitable for the demo
    $press = YPressure::FirstPressure();
    if (is_null($press)) {
        die("No module connected (check USB cable)");
    } else {
        $serial = $press->module()->get_serialnumber();
    }
}
print("Module to use: <input name='serial' value='$serial'><br>");

// Get humidity and temperature as well
$hum = YHumidity::FindHumidity("$serial.humidity");
$temp = YTemperature::FindTemperature("$serial.temperature");

$hvalue = $hum->get_currentValue();
$pvalue = $press->get_currentValue();
$tvalue = $temp->get_currentValue();
print("Temperature: $tvalue °C<br>");
print("Humidity: $hvalue %RH<br>");
print("Pressure: $pvalue hPa<br>");
YAPI::FreeAPI();

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',1000);");
print("</script>\n");
?>
</BODY>
</HTML>
