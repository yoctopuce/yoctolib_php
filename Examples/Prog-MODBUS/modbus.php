<HTML>
<HEAD>
    <TITLE>Hello World</TITLE>
</HEAD>
<BODY>
<FORM method='get'>
    <?php

    function readModBus($serialPort, $slave, $reg)
    {
        if ($reg >= 40001) {
            $res = $serialPort->modbusReadRegisters($slave, $reg - 40001, 1);
        } elseif ($reg >= 30001) {
            $res = $serialPort->modbusReadInputRegisters($slave, $reg - 30001, 1);
        } elseif ($reg >= 10001) {
            $res = $serialPort->modbusReadInputBits($slave, $reg - 10001, 1);
        } else {
            $res = $serialPort->modbusReadBits($slave, $reg - 1, 1);
        }
        return $res[0];
    }

    include('../../../../../../yoctolib/v1.0/Public/php/Sources/yocto_api.php');
    include('../../../../../../yoctolib/v1.0/Public/php/Sources/yocto_serialport.php');

    // Use explicit error handling rather than exceptions
    YAPI::DisableExceptions();

    $address = '127.0.0.1';

    // Access local USB devices through VirtualHub, which must be running on this machine.
    // If a password is set in VirtualHub, use "username:password@127.0.0.1" instead.,
    if (YAPI::RegisterHub($address, $errmsg) != YAPI::SUCCESS) {
        die("Cannot contact $address");
    }

    $serialPort = YSerialPort::FirstSerialPort();
    if ($serialPort == null) {
        die("No module found on $address (check USB cable)");
    }

    $slave = "";
    if (isset($_GET["slave"])) {
        $slave = $_GET["slave"];
    }
    print('Please enter the MODBUS slave address (1...255)<br>');
    print("slave:");
    if ($slave == '') {
        Printf("<input name='slave'>");
    } else {
        print("<b>$slave</b><input name='slave' value='$slave' type='hidden'><br>");
        $reg = "";
        if (isset($_GET["reg"])) {
            $reg = $_GET["reg"];
        }
        print("Please select a Coil No (>=1), Input Bit No (>=10001),<br>");
        print("Input Register No (>=30001) or Holding Register No (>=40001)<br>");
        print("No:");
        if ($reg == '') {
            Printf("<input name='reg'>");
        } else {
            print("<b>$reg</b><input name='reg' value='$reg' type='hidden'><br>");
            $reg = intVal($reg);
            $v = readModBus($serialPort, $slave, $reg);
            print("Current value: <b><span id='value'>$v</span></b><br>");

            if (($reg % 40000) < 10000) {
                printf(" Enter a new value: <input name='value'><br>");
                $value = '';
                if (isset($_GET["value"])) {
                    $value = $_GET["value"];
                }
                if ($value != '') {
                    if ($reg >= 40001) {
                        $serialPort->modbusWriteRegister($slave, $reg - 40001, intval($value));
                    } else {
                        $serialPort->modbusWriteBit($slave, $reg - 1, intval($value));
                    }
                    $v = readModBus($serialPort, $slave, $reg);
                    print("<script>document.getElementById('value').innerHTML='$v'</SCRIPT>");

                }
            }

        }

    }

    ?>

    <input type='submit'>

</FORM>
</BODY>
</HTML>
