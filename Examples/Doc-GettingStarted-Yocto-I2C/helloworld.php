<HTML>
<HEAD>
    <TITLE>Hello World</TITLE>
</HEAD>
<BODY>
<?php
include('../../php8/yocto_api.php');
include('../../php8/yocto_i2cport.php');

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
    $i2cport = YI2cPort::FindI2cPort("$serial.i2cPort");
    if (!$i2cport->isOnline()) {
        die("Module not connected (check serial and USB cable)");
    }
} else {
    // or use any connected module suitable for the demo
    $i2cport = YI2cPort::FirstI2cPort();
    if (is_null($i2cport)) {
        die("No module connected (check USB cable)");
    } else {
        $serial = $i2cport->module()->get_serialnumber();
    }
}
print("Module to use: <input name='serial' value='$serial'><br>\n");

// sample code reading MCP9804 temperature sensor
$i2cport->set_i2cMode("100kbps");
$i2cport->set_i2cVoltageLevel(Y_I2CVOLTAGELEVEL_3V3);
$i2cport->reset();
print("****************************<br>\n");
print("* make sure voltage levels *<br>\n");
print("* are properly configured  *<br>\n");
print("****************************<br>\n");
$toSend = [0x05];
$received = $i2cport->i2cSendAndReceiveArray(0x1f, $toSend, 2);
$tempReg = ($received[0] << 8) + $received[1];
if ($tempReg & 0x1000) {
    $tempReg -= 0x2000;   // perform sign extension
} else {
    $tempReg &= 0x0fff;   // clear status bits
}
Printf("Temperature: %.3f &deg;C<br>\n", ($tempReg / 16.0));
YAPI::FreeAPI();

// trigger auto-refresh after one second
print("<script language='javascript1.5' type='text/JavaScript'>\n");
print("setTimeout('window.location.reload()',1000);");
print("</script>\n");
?>
</BODY>
</HTML>
